import { NextResponse } from "next/server"
import { query } from "@/lib/db"

export async function GET() {
  try {
    console.log("Fetching menu data from database...")
    try {
      await query("SELECT 1")
      console.log("Database connection successful")
    } catch (error) {
      console.error("Database connection failed:", error)
      return NextResponse.json(
        {
          error: "Database connection failed",
          details: error instanceof Error ? error.message : String(error),
        },
        { status: 500 },
      )
    }

    const dishes = await query("SELECT * FROM dish ORDER BY category, name")
    console.log(`Retrieved ${dishes.length} dishes from database`)
    const categoriesResult = await query("SELECT DISTINCT category FROM dish ORDER BY category")
    const categories = categoriesResult.map((row: any) => row.category)
    console.log(`Retrieved ${categories.length} categories from database`)

    return NextResponse.json({
      success: true,
      categories,
      dishes,
    })
  } catch (error) {
    console.error("Error fetching menu data:", error)
    return NextResponse.json(
      {
        success: false,
        error: "Failed to fetch menu data",
        details: error instanceof Error ? error.message : String(error),
      },
      { status: 500 },
    )
  }
}
