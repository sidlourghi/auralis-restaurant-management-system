import mysql from "mysql2/promise"

const dbConfig = {
  host: process.env.DB_HOST || "localhost",
  user: process.env.DB_USER || "root",
  password: process.env.DB_PASSWORD || "",
  database: process.env.DB_NAME || "resturant",
}


let pool
export async function getConnection() {
  try {
    if (!pool) {
      console.log("Creating new database connection pool")
      pool = mysql.createPool({
        ...dbConfig,
        waitForConnections: true,
        connectionLimit: 10,
        queueLimit: 0,
      })
    }
    return pool
  } catch (error) {
    console.error("Error creating database connection:", error)
    throw error
  }
}

export async function query(sql, params = []) {
  try {
    const connection = await getConnection()
    console.log(`Executing query: ${sql}`)
    const [results] = await connection.execute(sql, params)
    return results
  } catch (error) {
    console.error("Database query error:", error)
    throw error
  }
}

export async function getTableStatus() {
  try {
    const tables = await query(
      `
      SELECT table_name 
      FROM information_schema.tables 
      WHERE table_schema = ? AND table_name = 'restaurant_table'
    `,
      [dbConfig.database],
    )

    if (tables.length === 0) {
      console.log("restaurant_table doesn't exist, creating it")
      await query(`
        CREATE TABLE IF NOT EXISTS restaurant_table (
          Number INT PRIMARY KEY,
          capacity INT NOT NULL,
          status VARCHAR(20) NOT NULL DEFAULT 'available'
        )
      `)


      const sampleTables = [
        [1, 2, "available"],
        [2, 4, "reserved"],
        [3, 2, "available"],
        [4, 4, "reserved"],
        [5, 2, "reserved"],
        [6, 6, "available"],
        [7, 6, "reserved"],
        [8, 8, "available"],
        [9, 4, "available"],
        [10, 4, "available"],
        [11, 2, "available"],
        [12, 6, "available"],
        [13, 4, "available"],
        [14, 4, "reserved"],
        [15, 4, "reserved"],
        [16, 2, "available"],
        [17, 8, "reserved"],
        [18, 4, "available"],
        [19, 2, "available"],
        [20, 6, "available"],
        [21, 4, "available"],
        [22, 2, "reserved"],
        [23, 4, "reserved"],
        [24, 6, "available"],
        [25, 4, "available"],
        [26, 6, "reserved"],
      ]

      for (const [number, capacity, status] of sampleTables) {
        await query(
          `
          INSERT INTO restaurant_table (Number, capacity, status) 
          VALUES (?, ?, ?)
        `,
          [number, capacity, status],
        )
      }
    }
    const tableData = await query(`
      SELECT Number, capacity, status 
      FROM restaurant_table 
      ORDER BY Number
    `)
    const tableStatusMap = {}
    tableData.forEach((table) => {
      tableStatusMap[table.Number] = table.status.toLowerCase()
    })

    return tableStatusMap
  } catch (error) {
    console.error("Error fetching table status:", error)
    return {
      1: "available",
      2: "reserved",
      3: "available",
      4: "reserved",
      5: "reserved",
      6: "available",
      7: "reserved",
      8: "available",
      9: "available",
      10: "available",
      11: "available",
      12: "available",
      13: "available",
      14: "reserved",
      15: "reserved",
      16: "available",
      17: "reserved",
      18: "available",
      19: "available",
      20: "available",
      21: "available",
      22: "reserved",
      23: "reserved",
      24: "available",
      25: "available",
      26: "reserved",
    }
  }
}

export async function getTablesFromDatabase() {
  try {
    const tables = await query(
      `
      SELECT table_name 
      FROM information_schema.tables 
      WHERE table_schema = ? AND table_name = 'restaurant_table'
    `,
      [dbConfig.database],
    )

    if (tables.length === 0) {
      throw new Error("restaurant_table doesn't exist")
    }
    const tableData = await query(`
      SELECT Number, capacity, status
      FROM restaurant_table 
      ORDER BY Number
    `)

    return tableData.map(table => ({
      number: table.Number,
      capacity: table.capacity,
      status: table.status.toLowerCase(),
    }))
  } catch (error) {
    console.error("Error fetching tables from database:", error)
    return [
      { number: 1, capacity: 2, status: "available" },
      { number: 2, capacity: 4, status: "reserved" },
      { number: 3, capacity: 2, status: "available" },
      { number: 4, capacity: 4, status: "reserved" },
      { number: 5, capacity: 2, status: "reserved" },
      { number: 6, capacity: 6, status: "available" },
     
    ]
  }
}

export async function createReservation(reservationData) {
  const pool = await getConnection()
  const connection = await pool.getConnection()

  try {
    await connection.beginTransaction()
    console.log("Creating reservation with data:", reservationData)
    const tables = await query(
      `
      SELECT table_name 
      FROM information_schema.tables 
      WHERE table_schema = ? AND table_name = 'reservation'
    `,
      [dbConfig.database],
    )

    if (tables.length === 0) {
      console.log("reservation table doesn't exist, creating it")

      await connection.execute(`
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
    }

    const tableResult = await connection.execute("SELECT capacity, status FROM restaurant_table WHERE Number = ?", [
      reservationData.tableNumber,
    ])

    if (tableResult[0].length === 0) {
      throw new Error("Table not found")
    }

    const table = tableResult[0][0]
    if (table.status.toLowerCase() !== "available") {
      throw new Error("Table is not available")
    }

    if (Number.parseInt(reservationData.guests) > table.capacity) {
      throw new Error("Table capacity exceeded")
    }


    const [result] = await connection.execute(
      "INSERT INTO reservation (name, email, date, time, number, request, tableNumber) VALUES (?, ?, ?, ?, ?, ?, ?)",
      [
        reservationData.name,
        reservationData.email,
        reservationData.date,
        reservationData.time,
        reservationData.guests,
        reservationData.specialRequests || "",
        reservationData.tableNumber,
      ],
    )

 
    await connection.execute('UPDATE restaurant_table SET status = "reserved" WHERE Number = ?', [reservationData.tableNumber])

    await connection.commit()
    console.log("Reservation transaction committed successfully")

    return {
      id: result.insertId,
      ...reservationData,
    }
  } catch (error) {
    if (connection) {
      try {
        await connection.rollback()
        console.log("Transaction rolled back due to error")
      } catch (rollbackError) {
        console.error("Error rolling back transaction:", rollbackError)
      }
    }
    console.error("Error creating reservation:", error)
    throw error
  } finally {
    if (connection) {
      connection.release()
      console.log("Database connection released")
    }
  }
}

export async function getUpcomingReservations(fetchAll = false) {
  try {

    const tables = await query(
      `
      SELECT table_name 
      FROM information_schema.tables 
      WHERE table_schema = ? AND table_name = 'reservation'
    `,
      [dbConfig.database],
    )

    if (tables.length === 0) {
    
      return [
        { id: "RES-1001", name: "John Smith", date: "2025-04-20", time: "19:00", guests: 4, tableNumber: 5 },
        { id: "RES-1002", name: "Sarah Johnson", date: "2025-04-20", time: "20:30", guests: 2, tableNumber: 11 },
        { id: "RES-1003", name: "Michael Brown", date: "2025-04-21", time: "18:00", guests: 6, tableNumber: 12 },
      ]
    }

    const reservations = await query(`
      SELECT 
        reservationID as id, 
        name, 
        email, 
        date, 
        time, 
        number as guests, 
        tableNumber 
      FROM reservation 
      ORDER BY date, time 
      ${fetchAll ? '' : 'LIMIT 10'}
    `)

    return reservations.map((res) => ({
      ...res,
      id: `RES-${res.id}`, 
    }))
  } catch (error) {
    console.error("Error fetching reservations:", error)
    return [
      { id: "RES-1001", name: "John Smith", date: "2025-04-20", time: "19:00", guests: 4, tableNumber: 5 },
      { id: "RES-1002", name: "Sarah Johnson", date: "2025-04-20", time: "20:30", guests: 2, tableNumber: 11 },
      { id: "RES-1003", name: "Michael Brown", date: "2025-04-21", time: "18:00", guests: 6, tableNumber: 12 },
    ]
  }
}

export async function saveOrder(orderData) {
  const pool = await getConnection()
  const connection = await pool.getConnection()

  try {
    await connection.beginTransaction()
    console.log("Starting transaction to save order")
    let paymentMethodDb = orderData.paymentMethod
    if (orderData.paymentMethod === "cash" || orderData.paymentMethod === "Cash on delivery") {
      paymentMethodDb = "Cash"
    } else if (orderData.paymentMethod === "card" || orderData.paymentMethod === "credit") {
      paymentMethodDb = "Credit_Card"
    } else if (orderData.paymentMethod === "wallet") {
      paymentMethodDb = "Wallet"
    }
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
        orderData.state || 'pending'
      ],
    )

    const orderId = orderResult.insertId
    console.log(`Order inserted with ID: ${orderId}`)
    for (const item of orderData.items) {
      console.log(`Inserting item: ${item.name} x${item.quantity}`)
      await connection.execute(
        `INSERT INTO \`order-items\` (order_id, item_name, quantity, item_image) 
         VALUES (?, ?, ?, ?)`,
        [orderId, item.name, item.quantity, item.image || null],
      )
    }

    await connection.commit()
    console.log("Transaction committed successfully")
    return { success: true, orderId }
  } catch (error) {
    if (connection) {
      try {
        await connection.rollback()
        console.log("Transaction rolled back due to error")
      } catch (rollbackError) {
        console.error("Error rolling back transaction:", rollbackError)
      }
    }
    console.error("Error saving order:", error)
    throw error
  } finally {
    if (connection) {
      connection.release()
      console.log("Database connection released")
    }
  }
}
