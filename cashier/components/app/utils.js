// showNotif
const NOTIFICATION_COLORS = {
  info: "bg-yellow-500",
  success: "bg-green-500",
  error: "bg-red-500",
}

export const showNotification = (message, type = "info") => {
  const notification = document.createElement("div")
  notification.className = `fixed top-4 right-4 ${NOTIFICATION_COLORS[type] || NOTIFICATION_COLORS.info} text-white px-4 py-2 rounded-lg shadow-lg z-50`
  notification.textContent = message
  document.body.appendChild(notification)

  setTimeout(() => {
    document.body.removeChild(notification)
  }, 3000)
}

//  order id
export const generateOrderId = () => {
  return (
    "ORD-" +
    Math.floor(Math.random() * 10000)
      .toString()
      .padStart(4, "0")
  )
}

export const formatDate = (dateString) => {
  const date = new Date(dateString)
  return `${date.toLocaleDateString()} ${date.toLocaleTimeString(undefined, { hour: "2-digit", minute: "2-digit" })}`
}

// disc
export const calculateDiscountAmount = (subtotal, discountType, discountValue) => {
  let discountAmount = 0

  if (discountType === "percent") {
    discountAmount = subtotal * (discountValue / 100)
  } else if (discountType === "amount") {
    discountAmount = discountValue
  } else if (discountType === "employee") {
    discountAmount = subtotal * 0.15
  }

  return Math.min(discountAmount, subtotal)
}

export const calculateTotal = (cartItems, discountType, discountValue) => {
  const subtotal = cartItems.reduce((total, item) => total + item.price * item.quantity, 0)

  const discountAmount = discountType ? calculateDiscountAmount(subtotal, discountType, discountValue) : 0

  const subtotalAfterDiscount = subtotal - discountAmount
  const tax = subtotalAfterDiscount * 0.02
  const finalTotal = subtotalAfterDiscount + tax

  return {
    subtotal: subtotal.toFixed(2),
    discountAmount: discountAmount.toFixed(2),
    subtotalAfterDiscount: subtotalAfterDiscount.toFixed(2),
    tax: tax.toFixed(2),
    total: finalTotal.toFixed(2),
  }
}

// print bill
export const printBills = (order = null, cartItems = [], totals = null) => {
  const items = order ? order.items : cartItems
  const orderTotals = order ? order : totals
  const orderId = order ? order.id : generateOrderId()

  const printContent = `
Ziza Food Receipt
----------------
Order ID: ${orderId}
Date: ${new Date().toLocaleDateString()} ${new Date().toLocaleTimeString()}
${order && order.isServed ? "** PAYMENT FOR SERVED ORDER **\n" : ""}
${order && order.directPayment ? "DIRECT PAYMENT\n" : "ITEMS:\n"}
${items.map((item) => `${item.name} x${item.quantity} - ${(item.price * item.quantity).toFixed(2)}`).join("\n")}

${
  order && order.directPayment
    ? ""
    : `Subtotal: ${orderTotals.subtotal}
Tax (5%): ${orderTotals.tax}
`
}
----------------
TOTAL: ${order && order.directPayment ? orderTotals.subtotal : orderTotals.total}

Thank you for your order!
`

  const printFrame = document.createElement("iframe")
  printFrame.style.position = "absolute"
  printFrame.style.top = "-1000px"
  printFrame.style.left = "-1000px"
  document.body.appendChild(printFrame)

  printFrame.contentDocument.open()
  printFrame.contentDocument.write(`
<html>
<head>
  <title>Print Receipt</title>
  <style>
    body { font-family: monospace; line-height: 1.5; }
  </style>
</head>
<body>
  <pre>${printContent}</pre>
</body>
</html>
`)
  printFrame.contentDocument.close()

  setTimeout(() => {
    printFrame.contentWindow.print()
    document.body.removeChild(printFrame)
  }, 500)
}

export const calculateCategorySales = (orderHistory, categories) => {
  if (!orderHistory || orderHistory.length === 0) {
    return []
  }

  const categorySalesData = {}

  categories.forEach((category) => {
    if (category.id !== "all") {
      categorySalesData[category.id] = {
        id: category.id,
        name: category.name,
        icon: category.icon,
        sales: 0,
        orderCount: 0,
      }
    }
  })

  categorySalesData["other"] = {
    id: "other",
    name: "Other",
    icon: "🍽️",
    sales: 0,
    orderCount: 0,
  }

  orderHistory.forEach((order) => {
    if (!order.items || !Array.isArray(order.items)) return

    order.items.forEach((item) => {
      if (!item) return

      const itemName = item.name ? item.name.toLowerCase() : ""
      const itemPrice = item.price || 0
      const itemQuantity = item.quantity || 1
      const totalItemPrice = itemPrice * itemQuantity

      let categoryId = "other"

      if (itemName.includes("burger") || itemName.includes("sandwich")) {
        categoryId = "burger"
      } else if (itemName.includes("pizza")) {
        categoryId = "pizza"
      } else if (itemName.includes("sushi") || itemName.includes("roll")) {
        categoryId = "sushi"
      } else if (itemName.includes("chicken") || itemName.includes("steak") || itemName.includes("beef")) {
        categoryId = "chicken"
      } else if (itemName.includes("salad")) {
        categoryId = "salad"
      } else if (
        itemName.includes("dessert") ||
        itemName.includes("cake") ||
        itemName.includes("ice cream") ||
        itemName.includes("sweet")
      ) {
        categoryId = "dessert"
      } else if (
        itemName.includes("coffee") ||
        itemName.includes("tea") ||
        itemName.includes("juice") ||
        itemName.includes("soda") ||
        itemName.includes("drink")
      ) {
        categoryId = "drinks"
      } else if (
        itemName.includes("breakfast") ||
        itemName.includes("pancake") ||
        itemName.includes("egg") ||
        itemName.includes("toast")
      ) {
        categoryId = "breakfast"
      }

      if (categorySalesData[categoryId]) {
        categorySalesData[categoryId].sales += totalItemPrice
        categorySalesData[categoryId].orderCount += 1
      } else {
        categorySalesData[categoryId] = {
          id: categoryId,
          name: categoryId.charAt(0).toUpperCase() + categoryId.slice(1),
          icon: categories.find((c) => c.id === categoryId)?.icon || "🍽️",
          sales: totalItemPrice,
          orderCount: 1,
        }
      }
    })
  })

  const totalSales = Object.values(categorySalesData).reduce((sum, category) => sum + category.sales, 0)

  const result = Object.values(categorySalesData)
    .filter((category) => category.sales > 0)
    .map((category) => ({
      ...category,
      percentage: totalSales > 0 ? Math.round((category.sales / totalSales) * 100) : 0,
    }))

  return result.sort((a, b) => b.sales - a.sales)
}

export const fallbackImage = "/images/default-dish.png"
