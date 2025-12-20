// app/api/tables/route.js
import { NextResponse } from "next/server"
import { getTableStatus } from "../../../lib/db"

export async function GET() {
  try {
    const tableStatus = await getTableStatus()
    return NextResponse.json({
      success: true,
      tableStatus,
    })
  } catch (error) {
    console.error("Error fetching table status:", error)
    return NextResponse.json(
      {
        success: false,
        message: "Failed to fetch table status",
        error: error.message,
      },
      { status: 500 },
    )
  }
}
