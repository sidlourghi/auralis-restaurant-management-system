import { NextResponse } from "next/server"
import mysql from "mysql2/promise"
const dbConfig = {
  host: "localhost",
  user: "root",
  password: "",
  database: "resturant",
}

const pool = mysql.createPool(dbConfig)


export async function GET(request: Request, { params }: { params: { category: string } }) {
  try {
    const category = params.category
    if (category.toLowerCase() === "all") {
      return getAllDishes()
    }

    const connection = await pool.getConnection()

    try {
      const [dishes] = await connection.execute("SELECT * FROM dish WHERE category = ? ORDER BY name", [category])

      return NextResponse.json({ dishes })
    } finally {
      connection.release()
    }
  } catch (error) {
    console.error(`Error fetching dishes for category ${params.category}:`, error)
    return NextResponse.json({ error: "Failed to fetch dishes" }, { status: 500 })
  }
}
async function getAllDishes() {
  try {
    const connection = await pool.getConnection()

    try {
      const [dishes] = await connection.execute("SELECT * FROM dish ORDER BY category, name")

      return NextResponse.json({ dishes })
    } finally {
      connection.release()
    }
  } catch (error) {
    console.error("Error fetching all dishes:", error)
    return NextResponse.json({ error: "Failed to fetch dishes" }, { status: 500 })
  }
}
