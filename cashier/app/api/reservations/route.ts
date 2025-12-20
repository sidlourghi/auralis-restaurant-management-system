import { NextResponse } from "next/server"
import { createReservation, getUpcomingReservations } from "../../../lib/db"

interface ReservationData {
  customerName: string
  customerPhone: string
  date: string
  time: string
  partySize: number
  tableId?: number
  specialRequests?: string
  status?: string
}

interface Reservation extends ReservationData {
  id: number
  createdAt: string
  updatedAt: string
}

export async function POST(request: Request) {
  try {
    const data: ReservationData = await request.json()
    console.log("Creating reservation with data:", data)

    try {
      const reservation = await createReservation(data)
      return NextResponse.json({
        success: true,
        message: "Reservation created successfully",
        reservation,
      })
    } catch (error) {
      console.error("Error in reservation creation:", error)
      return NextResponse.json(
        {
          success: false,
          error: error instanceof Error ? error.message : "Failed to create reservation",
        },
        { status: 400 }
      )
    }
  } catch (error) {
    console.error("Error processing reservation request:", error)
    return NextResponse.json(
      {
        success: false,
        error: "Invalid request data",
      },
      { status: 400 }
    )
  }
}

export async function GET(request: Request) {
  try {
    const { searchParams } = new URL(request.url)
    const fetchAll = searchParams.get("all") === "true"

    console.log(`Fetching reservations (fetchAll=${fetchAll})`)
    const reservations = await getUpcomingReservations(fetchAll)
    console.log(`Retrieved ${reservations.length} reservations`)

    return NextResponse.json({
      success: true,
      reservations,
    })
  } catch (error) {
    console.error("Error fetching reservations:", error)
    return NextResponse.json(
      { 
        success: false, 
        message: "Server error", 
        details: error instanceof Error ? error.message : String(error) 
      }, 
      { status: 500 }
    )
  }
} 