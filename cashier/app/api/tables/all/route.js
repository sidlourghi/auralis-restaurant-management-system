
import { NextResponse } from "next/server"
import { getTablesFromDatabase } from "@/lib/db"

export async function GET() {
  try {
    const tables = await getTablesFromDatabase()

    return NextResponse.json({
      success: true,
      tables,
    })
  } catch (error) {
    console.error("Error fetching all tables:", error)
    return NextResponse.json(
      {
        success: false,
        message: "Failed to fetch tables",
        error: error instanceof Error ? error.message : String(error),
      },
      { status: 500 },
    )
  }
}
