"use client"

import { useState, useEffect } from "react"
import {
  ArrowLeft,
  Clock,
  Printer,
  RefreshCw,
  AlertCircle,
  Filter,
  Calendar,
  ChevronDown,
  Check,
  X,
} from "lucide-react"
import { formatDate, printBills } from "./utils"

const OrderHistory = ({ darkMode, onBack, userData }) => {
  const [orderHistory, setOrderHistory] = useState([])
  const [isLoading, setIsLoading] = useState(true)
  const [error, setError] = useState(null)
  const [showFilterMenu, setShowFilterMenu] = useState(false)
  const [filterDate, setFilterDate] = useState("all")
  const [customDateRange, setCustomDateRange] = useState({
    startDate: "",
    endDate: "",
  })
  const [showCustomDatePicker, setShowCustomDatePicker] = useState(false)
  const [searchTerm, setSearchTerm] = useState("")

  const fetchOrderHistory = async () => {
    setIsLoading(true)
    setError(null)

    try {
      console.log("Fetching order history for all users")

      const response = await fetch(`/api/orders`, {
        method: "GET",
        headers: {
          "Cache-Control": "no-cache, no-store, must-revalidate",
          Pragma: "no-cache",
          Expires: "0",
        },
      })

      if (!response.ok) {
        const errorText = await response.text()
        console.error(`Error response from server: ${errorText}`)
        throw new Error(`Server responded with status: ${response.status}`)
      }

      const data = await response.json()
      console.log("Order history data:", data)

      if (data.success) {
        const formattedOrders = data.orders.map((order) => ({
          id: `ORD-${order.id}`,
          date: order.timestamp,
          items: order.items
            ? order.items.map((item) => {
                const totalQuantity = order.items.reduce((sum, i) => sum + i.quantity, 0)
                const itemPrice = totalQuantity > 0 ? (order.price / totalQuantity) * item.quantity : 0

                return {
                  id: item.id,
                  name: item.item_name,
                  quantity: item.quantity,
                  price: itemPrice / item.quantity, // Price per unit
                  totalPrice: itemPrice, // Total price for this item
                }
              })
            : [],
          subtotal: order.price ? order.price.toFixed(2) : "0.00",
          discountAmount: "0.00",
          tax: "0.00",
          total: order.price ? order.price.toFixed(2) : "0.00",
          paymentMethod: order.paymethode || "Unknown",
          state: order.state || "pending",
          userName: order.name || "Unknown",
          userId: order.userID || "N/A",
          customerName: order.customerName || "Walk-in Customer",
        }))

        setOrderHistory(formattedOrders)
      } else {
        throw new Error(data.message || "Failed to fetch order history")
      }
    } catch (error) {
      console.error("Error fetching order history:", error)
      setError("Failed to load orders. Please try again later.")
      setOrderHistory([])
    } finally {
      setIsLoading(false)
    }
  }

  useEffect(() => {
    fetchOrderHistory()
  }, [userData])

  const getFilteredOrders = () => {
    // First filter by search term if present
    let filtered = orderHistory

    if (searchTerm.trim()) {
      filtered = filtered.filter((order) => order.id.toLowerCase().includes(searchTerm.toLowerCase()))
    }

    // Then apply date filters
    if (filterDate === "all") {
      return filtered
    }

    const today = new Date()
    today.setHours(0, 0, 0, 0)

    const yesterday = new Date(today)
    yesterday.setDate(yesterday.getDate() - 1)

    const lastWeekStart = new Date(today)
    lastWeekStart.setDate(lastWeekStart.getDate() - 7)

    const lastMonthStart = new Date(today)
    lastMonthStart.setMonth(lastMonthStart.getMonth() - 1)

    return filtered.filter((order) => {
      const orderDate = new Date(order.date)

      switch (filterDate) {
        case "today":
          return orderDate >= today
        case "yesterday":
          return orderDate >= yesterday && orderDate < today
        case "last7days":
          return orderDate >= lastWeekStart
        case "last30days":
          return orderDate >= lastMonthStart
        case "custom":
          const startDate = customDateRange.startDate ? new Date(customDateRange.startDate) : null
          const endDate = customDateRange.endDate ? new Date(customDateRange.endDate) : null

          if (startDate && endDate) {
            // Set end date to end of day
            endDate.setHours(23, 59, 59, 999)
            return orderDate >= startDate && orderDate <= endDate
          } else if (startDate) {
            return orderDate >= startDate
          } else if (endDate) {
            endDate.setHours(23, 59, 59, 999)
            return orderDate <= endDate
          }
          return true
        default:
          return true
      }
    })
  }

  const filteredOrders = getFilteredOrders()

  const applyCustomDateFilter = () => {
    setFilterDate("custom")
    setShowCustomDatePicker(false)
  }

  const getStatusColor = (state) => {
    switch (state) {
      case "delivered":
        return "text-green-500"
      case "pending":
        return "text-yellow-500"
      case "preparing":
        return "text-blue-500"
      case "ready":
        return "text-purple-500"
      case "cancelled":
        return "text-red-500"
      default:
        return "text-gray-500"
    }
  }

  return (
    <div className="p-6">
      <div className="flex items-center mb-6">
        <button
          onClick={onBack}
          className={`mr-4 flex items-center ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-600 hover:text-black"}`}
        >
          <ArrowLeft size={24} />
          <span className="ml-1">Back</span>
        </button>
        <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>Order History</h1>

        <div className="ml-auto flex items-center space-x-2">
          <div className={`relative ${darkMode ? "text-white" : "text-gray-800"}`}>
            <input
              type="text"
              placeholder="Search Order ID..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className={`px-3 py-2 rounded-md border ${
                darkMode
                  ? "bg-gray-700 border-gray-600 text-white placeholder-gray-400"
                  : "bg-white border-gray-300 text-gray-900 placeholder-gray-500"
              } focus:outline-none focus:ring-2 focus:ring-red-500`}
            />
          </div>
          <div className="relative">
            <button
              onClick={() => setShowFilterMenu(!showFilterMenu)}
              className={`flex items-center px-3 py-2 rounded ${
                darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-100 hover:bg-gray-200"
              } transition-colors`}
            >
              <Filter size={16} className="mr-2" />
              <span>
                {filterDate === "all"
                  ? "All Time"
                  : filterDate === "today"
                    ? "Today"
                    : filterDate === "yesterday"
                      ? "Yesterday"
                      : filterDate === "last7days"
                        ? "Last 7 Days"
                        : filterDate === "last30days"
                          ? "Last 30 Days"
                          : "Custom Range"}
              </span>
              <ChevronDown size={14} className="ml-2" />
            </button>

            {showFilterMenu && (
              <div
                className={`absolute right-0 mt-1 w-48 rounded-md shadow-lg z-10 ${
                  darkMode ? "bg-gray-800 border border-gray-700" : "bg-white border border-gray-200"
                }`}
              >
                <div className="py-1">
                  {[
                    { id: "all", label: "All Time" },
                    { id: "today", label: "Today" },
                    { id: "yesterday", label: "Yesterday" },
                    { id: "last7days", label: "Last 7 Days" },
                    { id: "last30days", label: "Last 30 Days" },
                    { id: "custom", label: "Custom Range" },
                  ].map((option) => (
                    <button
                      key={option.id}
                      onClick={() => {
                        setFilterDate(option.id)
                        if (option.id === "custom") {
                          setShowCustomDatePicker(true)
                        } else {
                          setShowFilterMenu(false)
                        }
                      }}
                      className={`block w-full text-left px-4 py-2 text-sm ${
                        filterDate === option.id
                          ? "bg-red-500 text-white"
                          : darkMode
                            ? "text-gray-300 hover:bg-gray-700"
                            : "text-gray-700 hover:bg-gray-100"
                      }`}
                    >
                      <div className="flex items-center">
                        {filterDate === option.id && <Check size={16} className="mr-2" />}
                        <span>{option.label}</span>
                      </div>
                    </button>
                  ))}
                </div>
              </div>
            )}
          </div>

          <button
            onClick={fetchOrderHistory}
            className={`p-2 rounded-full ${
              darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-100 hover:bg-gray-200"
            } transition-colors`}
            disabled={isLoading}
          >
            <RefreshCw size={20} className={`${isLoading ? "animate-spin" : ""}`} />
          </button>
        </div>
      </div>

      {showCustomDatePicker && (
        <div className={`mb-6 p-4 rounded-lg ${darkMode ? "bg-gray-800" : "bg-white"} shadow-md`}>
          <div className="flex items-center justify-between mb-4">
            <h3 className={`font-medium ${darkMode ? "text-white" : "text-gray-800"}`}>
              <Calendar size={18} className="inline mr-2" />
              Select Date Range
            </h3>
            <button
              onClick={() => setShowCustomDatePicker(false)}
              className={`p-1 rounded-full ${darkMode ? "hover:bg-gray-700" : "hover:bg-gray-100"}`}
            >
              <X size={18} />
            </button>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label className={`block text-sm font-medium mb-1 ${darkMode ? "text-gray-300" : "text-gray-700"}`}>
                Start Date
              </label>
              <input
                type="date"
                value={customDateRange.startDate}
                onChange={(e) => setCustomDateRange({ ...customDateRange, startDate: e.target.value })}
                className={`w-full p-2 rounded-md border ${
                  darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-900"
                }`}
              />
            </div>
            <div>
              <label className={`block text-sm font-medium mb-1 ${darkMode ? "text-gray-300" : "text-gray-700"}`}>
                End Date
              </label>
              <input
                type="date"
                value={customDateRange.endDate}
                onChange={(e) => setCustomDateRange({ ...customDateRange, endDate: e.target.value })}
                className={`w-full p-2 rounded-md border ${
                  darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-900"
                }`}
              />
            </div>
          </div>
          <div className="mt-4 flex justify-end">
            <button
              onClick={applyCustomDateFilter}
              className="py-2 px-4 bg-red-500 text-white rounded hover:bg-red-600 transition"
            >
              Apply Filter
            </button>
          </div>
        </div>
      )}

      {error && (
        <div className="mb-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 flex items-center">
          <AlertCircle className="mr-2 flex-shrink-0" size={20} />
          <div>
            <p className="font-medium">Error loading order history</p>
            <p className="text-sm">{error}</p>
            {orderHistory.length === 0 && <p className="text-sm mt-1">No sample data available.</p>}
          </div>
        </div>
      )}

      {isLoading ? (
        <div className="space-y-4">
          {[1, 2, 3].map((i) => (
            <div
              key={i}
              className={`rounded-lg shadow-lg p-4 ${darkMode ? "bg-gray-800" : "bg-white"} border-l-4 border-gray-300 animate-pulse`}
            >
              <div className="flex justify-between items-center mb-3">
                <div>
                  <div className={`h-5 w-32 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"} mb-2`}></div>
                  <div className={`h-3 w-24 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"} mb-2`}></div>
                  <div className={`h-3 w-40 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"}`}></div>
                </div>
                <div className="text-right">
                  <div className={`h-5 w-20 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"} mb-2`}></div>
                  <div className={`h-3 w-16 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"} mb-2`}></div>
                  <div className={`h-3 w-24 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"}`}></div>
                </div>
              </div>
              <div className="space-y-2">
                <div className={`h-3 w-full rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"}`}></div>
                <div className={`h-3 w-full rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"}`}></div>
              </div>
              <div className="flex justify-between mt-4">
                <div className={`h-4 w-32 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"}`}></div>
                <div className={`h-8 w-28 rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"}`}></div>
              </div>
            </div>
          ))}
        </div>
      ) : filteredOrders.length === 0 ? (
        <div className={`text-center py-12 ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
          <Clock size={48} className="mx-auto mb-4" />
          <p className="text-xl font-medium mb-2">No Orders Found</p>
          <p>No orders match your current filter criteria</p>
        </div>
      ) : (
        <div className="space-y-4">
          {filteredOrders.map((order) => (
            <div
              key={order.id}
              className={`rounded-lg shadow-lg p-4 ${darkMode ? "bg-gray-800" : "bg-white"} border-l-4 ${
                order.state === "delivered"
                  ? "border-green-500"
                  : order.state === "cancelled"
                    ? "border-red-500"
                    : order.state === "pending"
                      ? "border-yellow-500"
                      : order.state === "preparing"
                        ? "border-blue-500"
                        : "border-purple-500"
              } hover:shadow-xl transition-all duration-200 transform hover:scale-[1.01]`}
            >
              <div className="flex justify-between items-center mb-3">
                <div>
                  <h3 className={`font-bold text-lg ${darkMode ? "text-white" : "text-gray-800"}`}>{order.id}</h3>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>{formatDate(order.date)}</p>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                    Processed by: Cashier (ID: {order.userId || "N/A"})
                  </p>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                    Customer: {order.customerName || "Walk-in Customer"}
                  </p>
                </div>
                <div className="text-right">
                  <div className="text-lg font-bold text-coral-500">DA{order.total}</div>
                  <div className={`text-sm ${getStatusColor(order.state)}`}>
                    {order.state.charAt(0).toUpperCase() + order.state.slice(1)}
                  </div>
                  <div className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-600"}`}>{order.paymentMethod}</div>
                </div>
              </div>

              <div className={`space-y-2 ${darkMode ? "text-gray-300" : "text-gray-600"}`}>
                {order.items.map((item, idx) => (
                  <div key={idx} className="flex justify-between">
                    <span>
                      {item.name} x{item.quantity}
                    </span>
                    <span className="text-coral-500">DA{item.totalPrice.toFixed(2)}</span>
                  </div>
                ))}
              </div>

              <div className="flex justify-between mt-4">
                <div className={`font-medium ${darkMode ? "text-gray-300" : "text-gray-600"}`}>
                  Payment Method: {order.paymentMethod}
                </div>
                <button
                  className="py-2 px-4 bg-coral-500 text-white rounded hover:bg-coral-600 transition-all duration-200 font-medium shadow-sm hover:shadow-md"
                  onClick={() =>
                    printBills(order, order.items, {
                      subtotal: order.subtotal,
                      discountAmount: order.discountAmount,
                      tax: order.tax,
                      total: order.total,
                    })
                  }
                >
                  <Printer size={18} className="inline mr-2" />
                  Print Receipt
                </button>
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  )
}

export default OrderHistory
