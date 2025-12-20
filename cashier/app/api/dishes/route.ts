import { NextResponse } from "next/server"
import { getAllDishes, getDishesByCategory } from "@/lib/db"

export async function GET(request: Request) {
  try {
    const { searchParams } = new URL(request.url)
    const category = searchParams.get("category")

    let dishes
    if (category) {
      dishes = await getDishesByCategory(category)
    } else {
      dishes = await getAllDishes()
    }

    return NextResponse.json({
      success: true,
      dishes,
    })
  } catch (error: any) {
    console.error("Error fetching dishes:", error)
    return NextResponse.json(
      {
        success: false,
        message: "Failed to fetch dishes",
        error: error.message,
      },
      { status: 500 },
    )
  }
}
