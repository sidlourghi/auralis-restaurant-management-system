// Create this new file to handle reservation deletion by ID
import { NextResponse } from "next/server"
import { cancelReservation } from "../../../../lib/db"

export async function DELETE(
  request: Request,
  { params }: { params: { id: string } }
) {
  try {
    const reservationId = params.id
    console.log(`Received request to delete reservation with ID: ${reservationId}`)

    if (!reservationId) {
      console.log('No reservation ID provided');
      return NextResponse.json(
        {
          success: false,
          error: "Reservation ID is required",
        },
        { status: 400 }
      )
    }

    try {
      console.log('Attempting to cancel reservation...');
      const result = await cancelReservation(reservationId)
      console.log('Reservation cancelled successfully:', result);
      return NextResponse.json({
        success: true,
        message: "Reservation cancelled successfully",
        tableNumber: result.tableNumber,
      })
    } catch (error) {
      console.error("Error cancelling reservation:", error);
      if (error instanceof Error) {
        console.error("Error details:", {
          message: error.message,
          stack: error.stack,
          name: error.name
        });
      }
      return NextResponse.json(
        {
          success: false,
          error: error instanceof Error ? error.message : "Failed to cancel reservation",
          details: error instanceof Error ? error.stack : undefined,
        },
        { status: 500 }
      )
    }
  } catch (error) {
    console.error("Error processing cancel reservation request:", error);
    if (error instanceof Error) {
      console.error("Error details:", {
        message: error.message,
        stack: error.stack,
        name: error.name
      });
    }
    return NextResponse.json(
      {
        success: false,
        error: "Invalid request data",
        details: error instanceof Error ? error.stack : undefined,
      },
      { status: 400 }
    )
  }
}
