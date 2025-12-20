import { NextResponse } from "next/server"
import { saveOrder, query } from "@/lib/db"

interface OrderItem {
  id: number
  order_id: number
  item_name: string
  quantity: number
  image?: string
}

interface Order {
  id: number
  userID: number
  name: string
  phone: string
  price: number
  paymentMethod: string
  address: string
  orderType: string
  state: string
  timestamp: string
  items?: OrderItem[]
}

export async function POST(request: Request) {
  try {
    const data = await request.json()
    console.log("Received order data:", data)

    // Validate required fields
    if (!data.userId || !data.price || !data.paymentMethod || !data.items) {
      return NextResponse.json(
        {
          success: false,
          message: "Missing required fields",
          receivedData: data,
        },
        { status: 400 },
      )
    }

    // Prepare order data with exact field names matching the database
    const orderData = {
      userId: data.userId,
      name: data.name || "Walk-in Customer",
      phone: data.phone || "",
      price: Number.parseFloat(data.price),
      paymentMethod: data.paymentMethod,
      address: data.address || "",
      orderType: data.orderType || "a-table",
      items: data.items.map((item: any) => ({
        name: item.name,
        quantity: item.quantity,
        image: item.image || null,
      })),
      state: data.state || "delivered",
    }

    console.log("Prepared order data:", orderData)

    try {
      const result = await saveOrder(orderData)

      return NextResponse.json({
        success: true,
        message: "Order created successfully",
        orderId: result.orderId,
      })
    } catch (dbError: any) {
      console.error("Database error:", dbError)
      return NextResponse.json(
        {
          success: false,
          message: "Database error",
          error: dbError.message || "Unknown database error",
          stack: dbError.stack,
        },
        { status: 500 },
      )
    }
  } catch (error: any) {
    console.error("Error creating order:", error)
    return NextResponse.json(
      {
        success: false,
        message: "Failed to create order",
        error: error.message,
        stack: error.stack,
      },
      { status: 500 },
    )
  }
}

export async function GET(request: Request) {
  try {
    const { searchParams } = new URL(request.url)
    const userId = searchParams.get("userId")
    console.log(`Fetching orders${userId ? ` for user ID: ${userId}` : " for all users"}`)

    try {
      let orders: Order[]

      if (userId) {
        console.log(`Getting order history for user ${userId}...`)
        orders = await query("SELECT * FROM orders WHERE userID = ? ORDER BY timestamp DESC", [Number.parseInt(userId)])
      } else {
        console.log("Getting order history for all users...")
        orders = await query("SELECT * FROM orders ORDER BY timestamp DESC")
      }

      console.log(`Retrieved ${orders.length} orders`)

      const ordersWithItems: Order[] = []
      for (const order of orders) {
        try {
          const items = await query("SELECT * FROM `order-items` WHERE order_id = ?", [order.id]) as OrderItem[]
          console.log(`Retrieved ${items.length} items for order ${order.id}`)
          ordersWithItems.push({
            ...order,
            items,
          })
        } catch (itemsError) {
          console.error(`Error fetching items for order ${order.id}:`, itemsError)

          ordersWithItems.push({
            ...order,
            items: [],
          })
        }
      }

      return NextResponse.json({
        success: true,
        orders: ordersWithItems,
      })
    } catch (orderError) {
      console.error("Error fetching order history:", orderError)
      return NextResponse.json(
        {
          success: false,
          message: "Failed to fetch order history",
          error: orderError instanceof Error ? orderError.message : String(orderError),
          details: "Check database connection settings and table structure",
        },
        { status: 500 },
      )
    }
  } catch (error: any) {
    console.error("Error in orders API route:", error)
    return NextResponse.json(
      {
        success: false,
        message: "Failed to process request",
        error: error.message,
        stack: error.stack,
      },
      { status: 500 },
    )
  }
}
