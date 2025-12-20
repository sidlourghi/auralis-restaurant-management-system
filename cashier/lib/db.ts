import mysql from "mysql2/promise"
import { dbConfig } from "./db-config"

const fallbackImage = "/images/default-dish.png"

let pool: mysql.Pool
export async function getPool() {
  if (!pool) {
    try {
      if (!process.env.DB_HOST || !process.env.DB_USER || !process.env.DB_NAME) {
        throw new Error("Missing database configuration. Please set required environment variables.")
      }

      pool = mysql.createPool({
        ...dbConfig,
        connectTimeout: 10000,
        waitForConnections: true,
      })

      const connection = await pool.getConnection()
      connection.release()
    } catch (error) {
      if (error instanceof Error) {
        if (error.message.includes("ECONNREFUSED")) {
          console.error(`Connection refused to ${dbConfig.host}. Make sure your database server is running.`)
        } else if (error.message.includes("ER_ACCESS_DENIED_ERROR")) {
          console.error("Access denied. Check your database username and password.")
        } else if (error.message.includes("ER_BAD_DB_ERROR")) {
          console.error(`Database '${dbConfig.database}' doesn't exist.`)
        }
      }
      throw error
    }
  }
  return pool
}

export async function query<T>(sql: string, params: any[] = []): Promise<T[]> {
  try {
    const pool = await getPool()
    const [results] = await pool.execute(sql, params)
    return results as T[]
  } catch (error) {
    if (error instanceof Error && error.message.includes("ECONNREFUSED")) {
      console.error("Database connection refused. Check your database server is running and accessible.")
    }
    throw error
  }
}

export async function queryOne<T>(sql: string, params?: any[]): Promise<T | null> {
  try {
    const results = await query<T>(sql, params)
    return results.length > 0 ? results[0] : null
  } catch (error) {
    throw error
  }
}

export async function getTableStatus() {
  try {
    const tables = await query<{ TABLE_NAME: string }>(
      `SELECT TABLE_NAME FROM information_schema.tables 
       WHERE table_schema = ? AND table_name = 'restaurant_table'`,
      [dbConfig.database],
    )

    if (tables.length === 0) {
      await query(`
        CREATE TABLE IF NOT EXISTS restaurant_table (
          Number INT PRIMARY KEY,
          capacity INT NOT NULL,
          status VARCHAR(20) NOT NULL DEFAULT 'available',
          theorder INT NOT NULL DEFAULT 0
        )
      `)

      const sampleTables = [
        [1, 2, "available", 0],
        [2, 4, "reserved", 0],
        [3, 2, "available", 0],
      ]

      for (const [number, capacity, status, theorder] of sampleTables) {
        await query(
          `INSERT INTO restaurant_table (Number, capacity, status, theorder) 
           VALUES (?, ?, ?, ?)`,
          [number, capacity, status, theorder],
        )
      }
    }

    const tableData = await query<{ Number: number; status: string }>(
      `SELECT Number, status FROM restaurant_table ORDER BY Number`,
    )

    const tableStatusMap: Record<number, string> = {}
    tableData.forEach((table) => {
      const normalizedStatus = table.status.toLowerCase()

      if (normalizedStatus === "reserved" || normalizedStatus === "available" || normalizedStatus === "occupied") {
        tableStatusMap[table.Number] = normalizedStatus
      } else {
        tableStatusMap[table.Number] = "available"
      }
    })

    return tableStatusMap
  } catch (error) {
    throw error
  }
}

export async function ensureReservationTableExists() {
  try {
    await query(`
      CREATE TABLE IF NOT EXISTS reservation (
        reservationID INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        date VARCHAR(50) NOT NULL,
        time VARCHAR(20) NOT NULL,
        number INT NOT NULL,
        request TEXT,
        tableNumber INT NOT NULL,
        status VARCHAR(20) DEFAULT 'confirmed',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      )
    `)
    return true
  } catch (error) {
    throw error
  }
}

export async function getUpcomingReservations(fetchAll = false) {
  try {
    await ensureReservationTableExists()

    const queryStr = `SELECT 
      reservationID as id, 
      name, 
      email, 
      date, 
      time, 
      number as guests, 
      tableNumber 
    FROM reservation 
    ORDER BY date, time
    ${fetchAll ? "" : "LIMIT 10"}`

    const reservations = await query(queryStr)

    return reservations.map((res: any) => ({
      ...res,
      id: `RES-${res.id}`,
    }))
  } catch (error) {
    return []
  }
}

export async function getTablesFromDatabase() {
  try {
    await query(`
      CREATE TABLE IF NOT EXISTS restaurant_table (
        Number INT PRIMARY KEY,
        capacity INT NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'available',
        theorder INT NOT NULL DEFAULT '0',
        x INT DEFAULT NULL,
        y INT DEFAULT NULL,
        width INT DEFAULT 100,
        height INT DEFAULT 80,
        floor VARCHAR(20) DEFAULT 'Ground Floor'
      )
    `)

    const tables = await query<{
      Number: number
      capacity: number
      status: string
      theorder: number
      x: number | null
      y: number | null
      width: number | null
      height: number | null
      floor: string | null
    }>("SELECT * FROM restaurant_table ORDER BY Number")

    return tables
  } catch (error) {
    throw error
  }
}

export async function createReservation(data: any) {
  try {
    const pool = await getPool()
    const connection = await pool.getConnection()

    try {
      await connection.beginTransaction()

      await ensureReservationTableExists()

      const [tableResults] = await connection.execute("SELECT * FROM restaurant_table WHERE Number = ?", [
        data.tableNumber,
      ])

      const tables = tableResults as any[]

      if (tables.length === 0) {
        await connection.execute(
          `INSERT INTO restaurant_table (Number, capacity, status, theorder) 
           VALUES (?, ?, 'available', 0)`,
          [data.tableNumber, Number.parseInt(data.guests) + 2],
        )
      }

      const [result] = await connection.execute(
        `INSERT INTO reservation 
         (name, email, date, time, number, request, tableNumber) 
         VALUES (?, ?, ?, ?, ?, ?, ?)`,
        [
          data.name,
          data.email,
          data.date,
          data.time,
          Number.parseInt(data.guests),
          data.specialRequests || "",
          Number.parseInt(data.tableNumber),
        ],
      )

      await connection.execute('UPDATE restaurant_table SET status = "Reserved" WHERE Number = ?', [data.tableNumber])

      await connection.commit()

      return {
        id: (result as any).insertId,
        ...data,
      }
    } catch (error) {
      await connection.rollback()
      throw error
    } finally {
      connection.release()
    }
  } catch (error) {
    throw error
  }
}

export async function cancelReservation(reservationId: string) {
  try {
    console.log('Original reservation ID:', reservationId);
    const numericId = reservationId.replace("RES-", "");
    console.log('Numeric ID after removing RES-:', numericId);

    const pool = await getPool()
    const connection = await pool.getConnection()

    try {
      await connection.beginTransaction()

      // First get the table number from the reservation
      console.log('Querying reservation with ID:', numericId);
      const [reservationResults] = await connection.execute(
        "SELECT tableNumber FROM reservation WHERE reservationID = ?",
        [numericId]
      )

      console.log('Reservation results:', reservationResults);
      const reservations = reservationResults as any[]
      if (reservations.length === 0) {
        throw new Error(`Reservation with ID ${reservationId} not found`)
      }

      const tableNumber = reservations[0].tableNumber
      console.log('Found table number:', tableNumber);

      // Delete the reservation
      console.log('Deleting reservation with ID:', numericId);
      await connection.execute(
        "DELETE FROM reservation WHERE reservationID = ?",
        [numericId]
      )

      // Update the table status to available
      console.log('Updating table status for table:', tableNumber);
      await connection.execute(
        "UPDATE restaurant_table SET status = 'available' WHERE Number = ?",
        [tableNumber]
      )

      await connection.commit()
      console.log('Transaction committed successfully');

      return { success: true, tableNumber }
    } catch (error) {
      console.error('Error in transaction:', error);
      await connection.rollback()
      throw error
    } finally {
      connection.release()
    }
  } catch (error) {
    console.error("Error in cancelReservation:", error)
    throw error
  }
}

export async function saveOrder(orderData: {
  userId: number
  name: string
  phone: string
  price: number
  paymentMethod: string
  address: string
  orderType: string
  items: Array<{
    name: string
    quantity: number
    image?: string
  }>
  state?: string
}) {
  const pool = await getPool()
  const connection = await pool.getConnection()

  try {
    await connection.beginTransaction()

    let paymentMethodDb: string
    if (orderData.paymentMethod.toLowerCase() === "cash") {
      paymentMethodDb = "Cash"
    } else if (
      orderData.paymentMethod.toLowerCase() === "card" ||
      orderData.paymentMethod.toLowerCase() === "credit" ||
      orderData.paymentMethod.toLowerCase() === "credit card"
    ) {
      paymentMethodDb = "Credit_Card"
    } else if (
      orderData.paymentMethod.toLowerCase() === "cash on delivery" ||
      orderData.paymentMethod.toLowerCase() === "cod"
    ) {
      paymentMethodDb = "Cash on delivery"
    } else {
      paymentMethodDb = "Credit_Card"
    }

    const validStates = ["pending", "preparing", "ready", "delivered", "cancelled"]
    const orderState =
      orderData.state && validStates.includes(orderData.state.toLowerCase()) ? orderData.state.toLowerCase() : "pending"

    const [orderResult] = await connection.execute(
      `INSERT INTO orders (userID, name, phone, price, paymethode, adress, order_type, state) 
       VALUES (?, ?, ?, ?, ?, ?, ?, ?)`,
      [
        orderData.userId,
        orderData.name,
        orderData.phone,
        orderData.price,
        paymentMethodDb,
        orderData.address,
        orderData.orderType,
        orderState,
      ],
    )

    const orderId = (orderResult as any).insertId

    for (const item of orderData.items) {
      let imagePath = item.image || null
      if (imagePath && imagePath.includes("//images/")) {
        imagePath = imagePath.replace("//images/", "/images/")
      }

      await connection.execute(
        `INSERT INTO \`order-items\` (order_id, item_name, quantity, item_image) 
         VALUES (?, ?, ?, ?)`,
        [orderId, item.name, item.quantity, imagePath],
      )
    }

    await connection.commit()
    return { success: true, orderId }
  } catch (error) {
    await connection.rollback()
    throw error
  } finally {
    connection.release()
  }
}

export async function getOrderHistory(userId: number) {
  try {
    const orders = await query<any>(`SELECT * FROM orders WHERE userID = ? ORDER BY timestamp DESC`, [userId])

    const ordersWithItems = await Promise.all(
      orders.map(async (order) => {
        const items = await query<any>(`SELECT * FROM \`order-items\` WHERE order_id = ?`, [order.id])
        return {
          ...order,
          items,
        }
      }),
    )

    return ordersWithItems
  } catch (error) {
    throw error
  }
}

export async function getAllDishes() {
  try {
    const dishes = await query<any>(`SELECT * FROM dish ORDER BY category, name`)

    return dishes.map((dish: any) => {
      if (dish.image_url) {
        dish.image = dish.image_url
      } else {
        dish.image = fallbackImage
      }

      if (dish.price) {
        dish.price = Number.parseFloat(dish.price)
      }

      return dish
    })
  } catch (error) {
    throw error
  }
}

export async function getDishesByCategory(category: string) {
  try {
    const dishes = await query<any>(`SELECT * FROM dish WHERE category = ? ORDER BY name`, [category])
    return dishes
  } catch (error) {
    throw error
  }
}
