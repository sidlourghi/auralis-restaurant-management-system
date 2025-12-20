"use client"

import type React from "react"
import { useEffect, useState } from "react"
import {
  ArrowLeft,
  BarChart3,
  Clock,
  DollarSign,
  ShoppingBag,
  TrendingUp,
  Coffee,
  Pizza,
  BeefIcon as Burger,
  IceCream,
  Eye,
  FileText,
  X,
  RefreshCw,
} from "lucide-react"
import { formatDate } from "../components/app/utils"

interface SalesReportProps {
  darkMode: boolean
  onBack: () => void
  orderHistory: any[]
  cashierInfo: {
    name: string
    id: string
    role: string
    startTime: string
    dailyTarget: number
    currentSales: number
  }
  categorySalesData?: any[]
}

const SalesReport: React.FC<SalesReportProps> = ({
  darkMode,
  onBack,
  orderHistory: initialOrderHistory,
  cashierInfo: initialCashierInfo,
  categorySalesData: initialCategorySalesData = [],
}) => {
  const defaultDailyTarget = 10000
  const dailyTarget = initialCashierInfo?.dailyTarget || defaultDailyTarget
  const [todaySales, setTodaySales] = useState(initialCashierInfo?.currentSales || 0)
  const [todayOrders, setTodayOrders] = useState(initialOrderHistory || [])
  const [categorySales, setCategorySales] = useState([
    {
      id: "burger",
      name: "Burgers",
      icon: <Burger size={24} key="burger-icon" />,
      sales: todaySales * 0.45,
      percentage: 45,
    },
    { id: "pizza", name: "Pizza", icon: <Pizza size={24} key="pizza-icon" />, sales: todaySales * 0.3, percentage: 30 },
    {
      id: "drinks",
      name: "Drinks",
      icon: <Coffee size={24} key="coffee-icon" />,
      sales: todaySales * 0.15,
      percentage: 15,
    },
    {
      id: "dessert",
      name: "Desserts",
      icon: <IceCream size={24} key="icecream-icon" />,
      sales: todaySales * 0.1,
      percentage: 10,
    },
  ])
  const [isLoading, setIsLoading] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [showOrdersModal, setShowOrdersModal] = useState(false)

  const refreshData = async () => {
    setIsLoading(true)
    try {
      const response = await fetch("/api/orders/today")

      if (!response.ok) {
        throw new Error(`API error: ${response.status}`)
      }

      const data = await response.json()

      if (data.success) {
        const deliveredOrders = data.orders || []
        const totalSales = data.totalSales || 0
        setTodaySales(totalSales)
        setTodayOrders(deliveredOrders)

        if (data.categorySales && data.categorySales.length > 0) {
          const categoriesWithIcons = data.categorySales.map((category: any) => {
            const icon =
              category.id === "burger" ? (
                <Burger size={24} key="burger-icon" />
              ) : category.id === "pizza" ? (
                <Pizza size={24} key="pizza-icon" />
              ) : category.id === "drinks" ? (
                <Coffee size={24} key="coffee-icon" />
              ) : (
                <IceCream size={24} key="icecream-icon" />
              )

            return {
              ...category,
              icon,
            }
          })
          setCategorySales(categoriesWithIcons)
        }
      } else {
        throw new Error(data.error || "Unknown error")
      }
    } catch (err) {
      console.error("Error refreshing sales data:", err)
      setError("Failed to refresh sales data.")
    } finally {
      setIsLoading(false)
    }
  }

  useEffect(() => {
    const fetchTodaySales = async () => {
      try {
        setIsLoading(true)
        setError(null)
        const response = await fetch("/api/orders/today")

        if (!response.ok) {
          throw new Error(`API error: ${response.status}`)
        }

        const data = await response.json()

        if (data.success) {
          const deliveredOrders = data.orders || []
          const totalSales = data.totalSales || 0

          setTodaySales(totalSales)
          setTodayOrders(deliveredOrders)
          if (data.categorySales && data.categorySales.length > 0) {
            const categoriesWithIcons = data.categorySales.map((category: any) => {
              const icon =
                category.id === "burger" ? (
                  <Burger size={24} key="burger-icon" />
                ) : category.id === "pizza" ? (
                  <Pizza size={24} key="pizza-icon" />
                ) : category.id === "drinks" ? (
                  <Coffee size={24} key="coffee-icon" />
                ) : (
                  <IceCream size={24} key="icecream-icon" />
                )

              return {
                ...category,
                icon,
              }
            })
            setCategorySales(categoriesWithIcons)
          }
        } else {
          throw new Error(data.error || "Unknown error")
        }
      } catch (err) {
        console.error("Error fetching sales data:", err)
        setError("Failed to load sales data. Using default values.")
      } finally {
        setIsLoading(false)
      }
    }

    fetchTodaySales()
  }, [initialOrderHistory, initialCashierInfo])

  const averageOrderValue = todayOrders.length > 0 ? todaySales / todayOrders.length : 0
  const cashierInfo = {
    ...initialCashierInfo,
    currentSales: todaySales,
    dailyTarget: dailyTarget,
  }
  const formatCurrency = (amount: number) => {
    return `DA${amount.toFixed(2)}`
  }
  const targetPercentage = Math.min(100, Math.round((cashierInfo.currentSales / cashierInfo.dailyTarget) * 100))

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
        <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>Sales Report</h1>
        <button
          onClick={refreshData}
          className={`ml-auto flex items-center px-3 py-1.5 rounded ${
            darkMode ? "bg-gray-700 hover:bg-gray-600 text-white" : "bg-gray-100 hover:bg-gray-200 text-gray-800"
          } transition-all duration-200 hover:shadow-md`}
        >
          <RefreshCw size={16} className="mr-1.5" />
          <span>Refresh Data</span>
        </button>
      </div>

      {error && (
        <div className={`mb-4 p-3 rounded-md ${darkMode ? "bg-red-900/50 text-red-200" : "bg-red-100 text-red-700"}`}>
          {error}
        </div>
      )}

      <div
        className={`mb-6 rounded-lg shadow-lg p-6 ${
          darkMode ? "bg-gradient-to-br from-gray-800 to-gray-900" : "bg-gradient-to-br from-white to-gray-50"
        } border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl`}
      >
        <h2
          className={`text-2xl font-bold mb-5 ${darkMode ? "text-white" : "text-gray-800"} flex items-center justify-between tracking-tight`}
        >
          <div className="flex items-center">
            <DollarSign className="mr-2 text-green-500" size={24} />
            Today's Summary
          </div>
          <button
            onClick={() => setShowOrdersModal(true)}
            className={`flex items-center text-sm px-3 py-1.5 rounded-md ${
              darkMode ? "bg-gray-700 hover:bg-gray-600 text-gray-200" : "bg-gray-100 hover:bg-gray-200 text-gray-700"
            } transition-all duration-200 hover:shadow-md`}
          >
            <Eye size={16} className="mr-1.5" />
            View Orders
          </button>
        </h2>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div
            className={`p-6 rounded-lg ${
              darkMode ? "bg-gradient-to-br from-gray-700 to-gray-800" : "bg-gradient-to-br from-green-50 to-green-100"
            } border ${darkMode ? "border-gray-600" : "border-green-100"} shadow-md hover:shadow-lg transition-all duration-300`}
          >
            <div className="flex items-center mb-2">
              <DollarSign className={`${darkMode ? "text-green-400" : "text-green-500"} mr-2`} size={20} />
              <p className={`text-sm font-medium ${darkMode ? "text-gray-300" : "text-gray-600"}`}>Total Sales</p>
            </div>
            <p className="text-2xl font-bold text-green-500">{formatCurrency(cashierInfo.currentSales)}</p>
            <div className="mt-2 w-full bg-gray-200 dark:bg-gray-600 rounded-full h-1.5">
              <div className="bg-green-500 h-1.5 rounded-full" style={{ width: `${targetPercentage}%` }}></div>
            </div>
            <p className="text-xs mt-1 text-right text-gray-700 dark:text-gray-400">
              {targetPercentage}% of daily target
            </p>
          </div>

          <div
            className={`p-6 rounded-lg ${
              darkMode ? "bg-gradient-to-br from-gray-700 to-gray-800" : "bg-gradient-to-br from-blue-50 to-blue-100"
            } border ${darkMode ? "border-gray-600" : "border-blue-100"} shadow-md hover:shadow-lg transition-all duration-300`}
          >
            <div className="flex items-center mb-2">
              <ShoppingBag className={`${darkMode ? "text-blue-300" : "text-blue-200"} mr-2`} size={20} />
              <p className={`text-sm font-medium ${darkMode ? "text-gray-200" : "text-gray-600"}`}>Orders Completed</p>
            </div>
            <p className="text-2xl font-bold text-blue-300">{todayOrders.length}</p>
            <p className="text-xs mt-3 text-gray-700 dark:text-gray-400">
              {todayOrders.length > 0 ? `Last order: ${formatDate(todayOrders[0].timestamp)}` : "No orders today"}
            </p>
          </div>

          <div
            className={`p-6 rounded-lg ${
              darkMode
                ? "bg-gradient-to-br from-gray-700 to-gray-800"
                : "bg-gradient-to-br from-purple-50 to-purple-100"
            } border ${darkMode ? "border-gray-600" : "border-purple-100"} shadow-md hover:shadow-lg transition-all duration-300`}
          >
            <div className="flex items-center mb-2">
              <TrendingUp className={`${darkMode ? "text-purple-400" : "text-purple-500"} mr-2`} size={20} />
              <p className={`text-sm font-medium ${darkMode ? "text-gray-300" : "text-gray-600"}`}>
                Average Order Value
              </p>
            </div>
            <p className="text-2xl font-bold text-purple-500">{formatCurrency(averageOrderValue)}</p>
            <p className="text-xs mt-3 text-gray-700 dark:text-gray-400">Based on {todayOrders.length} orders</p>
          </div>
        </div>
      </div>
      <div
        className={`mb-6 rounded-lg shadow-lg p-6 ${darkMode ? "bg-gradient-to-br from-gray-800 to-gray-900" : "bg-gradient-to-br from-white to-gray-50"} border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl`}
      >
        <h2
          className={`text-2xl font-bold mb-5 ${darkMode ? "text-white" : "text-gray-800"} flex items-center tracking-tight`}
        >
          <BarChart3 className="mr-2 text-blue-500" size={24} />
          Sales by Category
        </h2>

        <div className="space-y-6">
          {categorySales.map((category) => (
            <div key={category.id} className="flex flex-col">
              <div className="flex items-center justify-between mb-2">
                <div className="flex items-center">
                  <div className="mr-3 text-2xl">{category.icon}</div>
                  <div>
                    <p className={`font-medium ${darkMode ? "text-white" : "text-gray-800"}`}>{category.name}</p>
                    <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-700"}`}>
                      {formatCurrency(category.sales)}
                    </p>
                  </div>
                </div>
                <span className={`font-semibold ${darkMode ? "text-blue-400" : "text-blue-600"}`}>
                  {category.percentage}%
                </span>
              </div>
              <div className="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 overflow-hidden">
                <div
                  className={`h-2.5 rounded-full ${
                    category.id === "burger"
                      ? "bg-red-500"
                      : category.id === "pizza"
                        ? "bg-orange-500"
                        : category.id === "drinks"
                          ? "bg-blue-500"
                          : category.id === "dessert"
                            ? "bg-pink-500"
                            : category.id === "salad"
                              ? "bg-green-500"
                              : "bg-purple-500"
                  }`}
                  style={{ width: `${category.percentage}%` }}
                ></div>
              </div>
            </div>
          ))}
        </div>
      </div>
      <div
        className={`rounded-lg shadow-lg p-6 ${darkMode ? "bg-gray-800" : "bg-white"} border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl`}
      >
        <h2 className={`text-xl font-semibold mb-4 ${darkMode ? "text-white" : "text-gray-800"} flex items-center`}>
          <Clock className="mr-2 text-amber-500" size={24} />
          Recent Orders
        </h2>
        {isLoading ? (
          <div className="space-y-4">
            {[1, 2, 3].map((i) => (
              <div key={i} className={`rounded-lg p-4 ${darkMode ? "bg-gray-700" : "bg-gray-100"} animate-pulse`}>
                <div className="flex justify-between items-center">
                  <div className={`h-5 w-24 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"} mb-2`}></div>
                  <div className={`h-5 w-16 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"}`}></div>
                </div>
                <div className="flex justify-between items-center mt-2">
                  <div className={`h-4 w-32 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"}`}></div>
                  <div className={`h-4 w-20 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"}`}></div>
                </div>
              </div>
            ))}
          </div>
        ) : todayOrders.length === 0 ? (
          <div className={`text-center py-8 ${darkMode ? "text-gray-400" : "text-gray-700"}`}>
            <Clock size={48} className="mx-auto mb-4 opacity-50" />
            <p className="text-xl font-medium mb-2">No delivered orders today</p>
            <p>Complete some orders to see your order history</p>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead className={`${darkMode ? "bg-gray-700" : "bg-gray-50"}`}>
                <tr>
                  <th
                    scope="col"
                    className={`px-6 py-3 text-left text-xs font-medium ${darkMode ? "text-gray-300" : "text-gray-700"} uppercase tracking-wider`}
                  >
                    Order ID
                  </th>
                  <th
                    scope="col"
                    className={`px-6 py-3 text-left text-xs font-medium ${darkMode ? "text-gray-300" : "text-gray-500"} uppercase tracking-wider`}
                  >
                    Time
                  </th>
                  <th
                    scope="col"
                    className={`px-6 py-3 text-left text-xs font-medium ${darkMode ? "text-gray-300" : "text-gray-500"} uppercase tracking-wider`}
                  >
                    Total
                  </th>
                  <th
                    scope="col"
                    className={`px-6 py-3 text-left text-xs font-medium ${darkMode ? "text-gray-300" : "text-gray-500"} uppercase tracking-wider`}
                  >
                    Order Type
                  </th>
                </tr>
              </thead>
              <tbody className={`divide-y ${darkMode ? "divide-gray-700" : "divide-gray-200"}`}>
                {todayOrders.slice(0, 5).map((order) => (
                  <tr
                    key={order.id}
                    className={`${darkMode ? "bg-gray-800 hover:bg-gray-700" : "bg-white hover:bg-gray-50"} transition-colors duration-150`}
                  >
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div className={`text-sm font-medium ${darkMode ? "text-blue-400" : "text-blue-600"}`}>
                        #{order.id}
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div className={`text-sm ${darkMode ? "text-gray-300" : "text-gray-500"}`}>
                        {new Date(order.timestamp).toLocaleTimeString()}
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div className={`text-sm font-medium ${darkMode ? "text-green-400" : "text-green-600"}`}>
                        {formatCurrency(Number.parseFloat(order.price))}
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div
                        className={`inline-flex px-2 py-1 text-xs font-semibold rounded-full ${
                          order.order_type === "delivery"
                            ? darkMode
                              ? "bg-blue-900/30 text-blue-200"
                              : "bg-blue-100 text-blue-800"
                            : darkMode
                              ? "bg-amber-900/30 text-amber-200"
                              : "bg-amber-100 text-amber-800"
                        }`}
                      >
                        {order.order_type || "In-store"}
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
      {showOrdersModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm">
          <div
            className={`w-11/12 max-w-4xl max-h-[90vh] overflow-y-auto rounded-lg shadow-xl ${
              darkMode ? "bg-gray-800" : "bg-white"
            }`}
          >
            <div className="sticky top-0 z-10 flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700 bg-inherit">
              <h3 className={`text-xl font-semibold ${darkMode ? "text-white" : "text-gray-800"} flex items-center`}>
                <FileText className="mr-2 text-blue-500" size={20} />
                Orders Included in Today's Total
              </h3>
              <button
                onClick={() => setShowOrdersModal(false)}
                className={`p-1 rounded-full ${
                  darkMode ? "hover:bg-gray-700 text-gray-400" : "hover:bg-gray-100 text-gray-500"
                } transition-colors duration-150`}
              >
                <X size={20} />
              </button>
            </div>
            <div className="p-4">
              {todayOrders.length === 0 ? (
                <div className={`text-center py-8 ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                  <ShoppingBag size={48} className="mx-auto mb-4 opacity-50" />
                  <p className="text-xl font-medium mb-2">No delivered orders today</p>
                  <p>Complete some orders to see your order history</p>
                </div>
              ) : (
                <div className="overflow-x-auto">
                  <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead className={`${darkMode ? "bg-gray-700" : "bg-gray-50"}`}>
                      <tr>
                        <th
                          scope="col"
                          className={`px-6 py-3 text-left text-xs font-medium ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          } uppercase tracking-wider`}
                        >
                          Order ID
                        </th>
                        <th
                          scope="col"
                          className={`px-6 py-3 text-left text-xs font-medium ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          } uppercase tracking-wider`}
                        >
                          Time
                        </th>
                        <th
                          scope="col"
                          className={`px-6 py-3 text-left text-xs font-medium ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          } uppercase tracking-wider`}
                        >
                          Amount
                        </th>
                        <th
                          scope="col"
                          className={`px-6 py-3 text-left text-xs font-medium ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          } uppercase tracking-wider`}
                        >
                          Order Type
                        </th>
                      </tr>
                    </thead>
                    <tbody className={`divide-y ${darkMode ? "divide-gray-700" : "divide-gray-200"}`}>
                      {todayOrders.map((order) => (
                        <tr
                          key={order.id}
                          className={`${darkMode ? "bg-gray-800 hover:bg-gray-700" : "bg-white hover:bg-gray-50"} transition-colors duration-150`}
                        >
                          <td className="px-6 py-4 whitespace-nowrap">
                            <div className={`text-sm font-medium ${darkMode ? "text-blue-400" : "text-blue-600"}`}>
                              #{order.id}
                            </div>
                          </td>
                          <td className="px-6 py-4 whitespace-nowrap">
                            <div className={`text-sm ${darkMode ? "text-gray-300" : "text-gray-500"}`}>
                              {new Date(order.timestamp).toLocaleTimeString()}
                            </div>
                            <div className={`text-xs ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                              {new Date(order.timestamp).toLocaleDateString()}
                            </div>
                          </td>
                          <td className="px-6 py-4 whitespace-nowrap">
                            <div className={`text-sm font-medium ${darkMode ? "text-green-400" : "text-green-600"}`}>
                              {formatCurrency(Number.parseFloat(order.price))}
                            </div>
                          </td>
                          <td className="px-6 py-4 whitespace-nowrap">
                            <div
                              className={`inline-flex px-2 py-1 text-xs font-semibold rounded-full ${
                                order.order_type === "delivery"
                                  ? darkMode
                                    ? "bg-blue-900/30 text-blue-200"
                                    : "bg-blue-100 text-blue-800"
                                  : darkMode
                                    ? "bg-amber-900/30 text-amber-200"
                                    : "bg-amber-100 text-amber-800"
                              }`}
                            >
                              {order.order_type || "In-store"}
                            </div>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                    <tfoot className={`${darkMode ? "bg-gray-700" : "bg-gray-50"}`}>
                      <tr>
                        <td colSpan={2} className="px-6 py-3 text-right font-medium">
                          <span className={darkMode ? "text-gray-300" : "text-gray-700"}>Total:</span>
                        </td>
                        <td className="px-6 py-3 whitespace-nowrap">
                          <div className={`text-base font-bold ${darkMode ? "text-green-400" : "text-green-600"}`}>
                            {formatCurrency(todaySales)}
                          </div>
                        </td>
                        <td></td>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              )}
            </div>
            <div className="sticky bottom-0 flex justify-end p-4 border-t border-gray-200 dark:border-gray-700 bg-inherit">
              <button
                onClick={() => setShowOrdersModal(false)}
                className={`px-4 py-2 rounded-md ${
                  darkMode ? "bg-gray-700 hover:bg-gray-600 text-white" : "bg-gray-200 hover:bg-gray-300 text-gray-800"
                } transition-colors duration-150 hover:shadow-md`}
              >
                Close
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}

export default SalesReport
