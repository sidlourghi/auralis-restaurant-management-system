import { NextResponse } from "next/server"
import { saveOrder } from "@/lib/db"

export async function POST(request: Request) {
  try {
    const orderData = await request.json()
    if (!orderData.userId || !orderData.name || !orderData.price || !orderData.items) {
      return NextResponse.json({ success: false, error: "Missing required order data" }, { status: 400 })
    }

 
    if (!orderData.paymentMethod) {
      orderData.paymentMethod = "Cash" 
    }

  
    if (orderData.paymentMethod.toLowerCase() === "cash") {
      orderData.paymentMethod = "Cash"
    } else if (orderData.paymentMethod.toLowerCase() === "card" || orderData.paymentMethod.toLowerCase() === "credit") {
      orderData.paymentMethod = "Credit_Card"
    } else if (orderData.paymentMethod.toLowerCase() === "wallet") {
      orderData.paymentMethod = "Wallet"
    }
    const result = await saveOrder(orderData)

    return NextResponse.json({ success: true, orderId: result.orderId })
  } catch (error) {
    console.error("Error saving order:", error)
    return NextResponse.json({ success: false, error: "Failed to save order" }, { status: 500 })
  }
}
