import { NextResponse } from "next/server"
import { query } from "@/lib/db"

interface Order {
  id: number
  price: number
  timestamp: string
  state: string
}

interface CategorySales {
  id: string
  name: string
  sales: number
  percentage: number
}

export async function GET() {
  try {
    // Get today's date in YYYY-MM-DD format
    const today = new Date()
    const todayStr = today.toISOString().split("T")[0]
    console.log(`Fetching orders for date: ${todayStr}`)

    // Query for today's orders with delivered state
    const orders = await query(
      `SELECT * FROM orders 
       WHERE DATE(timestamp) = ? 
       AND state = 'delivered' 
       ORDER BY timestamp DESC`,
      [todayStr],
    ) as Order[]

    console.log(`Found ${orders.length} delivered orders for today`)

    // Calculate total sales
    let totalSales = 0
    orders.forEach((order) => {
      totalSales += Number(order.price) || 0
    })

    // Create sample category sales data based on total sales
    const categorySales: CategorySales[] = [
      { id: "burger", name: "Burgers", sales: totalSales * 0.45, percentage: 45 },
      { id: "pizza", name: "Pizza", sales: totalSales * 0.3, percentage: 30 },
      { id: "drinks", name: "Drinks", sales: totalSales * 0.15, percentage: 15 },
      { id: "dessert", name: "Desserts", sales: totalSales * 0.1, percentage: 10 },
    ]

    return NextResponse.json({
      success: true,
      orders,
      categorySales,
      totalSales,
    })
  } catch (error) {
    console.error("Error fetching today's orders:", error)
    return NextResponse.json({
      success: false,
      error: "Failed to fetch today's orders",
      details: error instanceof Error ? error.message : String(error),
      orders: [],
      categorySales: [],
      totalSales: 0,
    })
  }
}
