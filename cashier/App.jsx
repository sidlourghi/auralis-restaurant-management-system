"use client"
import "./styles/globals.css"
import { useState, useEffect, useRef, useCallback } from "react"
import {
  ArrowLeft,
  Star,
  User,
  PercentIcon,
  Search,
  ShoppingCart,
  Bell,
  X,
  Plus,
  Minus,
  ChevronLeft,
  ChevronRight,
  Menu,
  BeefIcon as Burger,
  Pizza,
  Salad,
  Sandwich,
  BirdIcon as ChickenLeg,
  Dessert,
  Coffee,
  Croissant,
  FishIcon as Sushi,
  Utensils,
} from "lucide-react"

import SettingsPage from "./components/settings-page"
import AboutPage from "./components/about-page"
import ReservationPage from "./components/reservation-page"
import SalesReport from "./components/sales-report"
import WalletPage from "./components/wallet-page"
import {
  showNotification as baseShowNotification,
  printBills,
  generateOrderId,
  calculateTotal,
  calculateCategorySales,
} from "./components/app/utils"
import { categories } from "./components/app/constants"
import { PaymentModal, DiscountModal, WalletDepositModal } from "./components/app/Modals"
import Sidebar from "./components/app/Sidebar"

import OrderHistory from "./components/app/OrderHistory"
import FoodItemCardComponent from "./components/app/FoodItemCard"
import { CategoryCardSkeleton, FoodCardSkeleton } from "./components/app/Skeleton"

const CategoryCard = ({ category, isActive, onClick, showViewButton = false, darkMode }) => {
  return (
    <div
      className={`
  flex flex-col items-center justify-center
  min-w-[100px] px-4 py-3
  ${
    isActive
      ? `bg-gradient-to-br from-red-500/10 to-red-500/20 border-2 border-red-500 text-red-500 ${darkMode ? "border-red-400 bg-red-900/20" : ""}`
      : `${darkMode ? "bg-gray-800 hover:bg-gray-700 border border-gray-700" : "bg-white hover:bg-gray-50 border border-gray-200"}`
  }
  rounded-lg
  cursor-pointer
  transition-all duration-300
  hover:shadow-lg
  transform hover:scale-[1.03]
  mx-2
`}
      onClick={onClick}
    >
      <div className={`mb-1 ${isActive ? "text-red-500" : darkMode ? "text-gray-300" : "text-gray-600"}`}>
        {category.icon}
      </div>
      <h3
        className={`text-sm font-semibold ${isActive ? "text-red-500" : darkMode ? "text-white" : "text-gray-700"}`}
      >
        {category.name}
      </h3>
      <span className={`text-xs ${isActive ? "text-red-400/80" : darkMode ? "text-gray-400" : "text-gray-500"}`}>
        {category.count} items
      </span>
      {showViewButton && (
        <button
          className="mt-2 text-xs px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition-colors font-semibold"
          onClick={(e) => {
            e.stopPropagation()
            onClick()
          }}
        >
          View Items
        </button>
      )}
    </div>
  )
}

const FoodItemCard = ({ item, darkMode, addToCart }) => {
  return <FoodItemCardComponent item={item} darkMode={darkMode} addToCart={addToCart} />
}

const App = ({ userData = null }) => {
  const [currentView, setCurrentView] = useState("hamburger")
  const [darkMode, setDarkMode] = useState(false)
  const [isAccountOpen, setIsAccountOpen] = useState(false)
  const [notificationsEnabled, setNotificationsEnabled] = useState(true)
  const [isPaymentModalOpen, setIsPaymentModalOpen] = useState(false)
  const [selectedPaymentMethod, setSelectedPaymentMethod] = useState(null)
  const [searchQuery, setSearchQuery] = useState("")
  const [orderHistory, setOrderHistory] = useState([])
  const [cartItems, setCartItems] = useState([])
  const [isDiscountModalOpen, setIsDiscountModalOpen] = useState(false)
  const [discountType, setDiscountType] = useState(null)
  const [discountValue, setDiscountValue] = useState(0)
  const [tempDiscountType, setTempDiscountType] = useState(null)
  const [tempDiscountValue, setTempDiscountValue] = useState(0)
  const [isDirectPaymentOpen, setIsDirectPaymentOpen] = useState(false)
  const [directPaymentAmount, setDirectPaymentAmount] = useState("")
  const [isOrderServed, setIsOrderServed] = useState(false)
  const [walletBalance, setWalletBalance] = useState(50.0)
  const [walletTransactions, setWalletTransactions] = useState([
    {
      id: "txn-001",
      type: "deposit",
      amount: 50.0,
      date: new Date(Date.now() - 86400000).toISOString(),
      description: "Initial deposit",
    },
  ])
  const [isWalletDepositOpen, setIsWalletDepositOpen] = useState(false)
  const [depositAmount, setDepositAmount] = useState("")

  const [cartSidebarWidth, setCartSidebarWidth] = useState(320)
  const [leftSidebarWidth, setLeftSidebarWidth] = useState(256) // Default width for left sidebar (64px * 4)
  const [isResizing, setIsResizing] = useState(false)
  const [isLeftResizing, setIsLeftResizing] = useState(false)
  const resizeRef = useRef(null)
  const leftResizeRef = useRef(null)
  const categoriesRef = useRef(null)

  const [isCartVisible, setIsCartVisible] = useState(true)

  const toggleCart = () => {
    setIsCartVisible(!isCartVisible)
  }

  const [cashierInfo, setCashierInfo] = useState({
    name: userData?.name || "John Smith",
    id: userData?.id || "#1001",
    role: userData?.role || "Cashier",
    startTime: "08:00 AM",
    dailyTarget: 30000.0,
    currentSales: 845.75,
  })

  const [registerSettings, setRegisterSettings] = useState({
    cashPayments: true,
    cardPayments: true,
    qrPayments: true,
  })

  useEffect(() => {
    if (darkMode) {
      document.documentElement.classList.add("dark")
    } else {
      document.documentElement.classList.remove("dark")
    }
  }, [darkMode])

  const [dbCategories, setDbCategories] = useState([])
  const [dbDishes, setDbDishes] = useState([])
  const [isLoadingMenu, setIsLoadingMenu] = useState(true)

  useEffect(() => {
    const loadMenuData = async () => {
      setIsLoadingMenu(true)
      try {
        console.log("Fetching menu data from API...")
        const response = await fetch("/api/menu")

        if (!response.ok) {
          const errorText = await response.text()
          console.error(`Error response from server: ${errorText}`)
          throw new Error(`Server responded with status: ${response.status}`)
        }

        const data = await response.json()
        console.log("Menu data received:", data)

        if (data.success) {
          if (data.dishes && data.dishes.length > 0) {
            console.log(`Loaded ${data.dishes.length} dishes from database`)
            setDbDishes(data.dishes)

            const categoryMap = {}

            data.dishes.forEach((dish) => {
              const categoryName = dish.category
              if (!categoryMap[categoryName]) {
                let icon
                const lowerCaseName = categoryName.toLowerCase()

                if (lowerCaseName.includes("burger")) {
                  icon = <Burger size={24} />
                } else if (lowerCaseName.includes("pizza")) {
                  icon = <Pizza size={24} />
                } else if (lowerCaseName.includes("salad")) {
                  icon = <Salad size={24} />
                } else if (lowerCaseName.includes("sandwich") || lowerCaseName.includes("wrap")) {
                  icon = <Sandwich size={24} />
                } else if (lowerCaseName.includes("chicken") || lowerCaseName.includes("meat")) {
                  icon = <ChickenLeg size={24} />
                } else if (lowerCaseName.includes("dessert") || lowerCaseName.includes("cake")) {
                  icon = <Dessert size={24} />
                } else if (lowerCaseName.includes("drink") || lowerCaseName.includes("beverage")) {
                  icon = <Coffee size={24} />
                } else if (lowerCaseName.includes("breakfast")) {
                  icon = <Croissant size={24} />
                } else if (lowerCaseName.includes("sushi")) {
                  icon = <Sushi size={24} />
                } else {
                  icon = <Utensils size={24} />
                }

                categoryMap[categoryName] = {
                  id: categoryName.toLowerCase().replace(/\s+/g, "-"),
                  name: categoryName,
                  icon,
                  count: 0,
                }
              }
              categoryMap[categoryName].count++
            })

            const dynamicCategories = [
              {
                id: "all",
                name: "All",
                icon: <Menu size={24} />,
                count: data.dishes.length,
              },
              ...Object.values(categoryMap),
            ]

            console.log("Generated dynamic categories:", dynamicCategories)
            setDbCategories(dynamicCategories)

            if (currentView === "hamburger" || currentView === "categories") {
              const firstCategory = dynamicCategories[0]
              setCurrentView(firstCategory.id)
              setSelectedCategory(firstCategory.id)
            }
          }
        } else {
          console.error("API returned error:", data.error)
        }
      } catch (error) {
        console.error("Failed to load menu data:", error)
      } finally {
        setIsLoadingMenu(false)
      }
    }

    loadMenuData()
  }, [])

  useEffect(() => {
    const menuViews = ["categories", ...dbCategories.map((cat) => cat.id)]
    if (menuViews.includes(currentView)) {
      setIsCartVisible(true)
    } else {
      setIsCartVisible(false)
    }
  }, [currentView, dbCategories])
  const scrollCategories = (direction) => {
    if (categoriesRef.current) {
      const scrollAmount = direction === "left" ? -200 : 200
      categoriesRef.current.scrollBy({ left: scrollAmount, behavior: "smooth" })
    }
  }

  const handleResizeStart = (e) => {
    e.preventDefault()
    setIsResizing(true)
    document.addEventListener("mousemove", handleResizeMove)
    document.addEventListener("mouseup", handleResizeEnd)
  }

  const handleResizeMove = (e) => {
    if (!isResizing) return

    const containerRect = document.body.getBoundingClientRect()
    const newWidth = containerRect.right - e.clientX

    if (newWidth >= 250 && newWidth <= 500) {
      setCartSidebarWidth(newWidth)
    }
  }

  const handleResizeEnd = () => {
    setIsResizing(false)
    document.removeEventListener("mousemove", handleResizeMove)
    document.removeEventListener("mouseup", handleResizeEnd)
  }

  const handleLeftResizeStart = (e) => {
    e.preventDefault()
    setIsLeftResizing(true)
    document.addEventListener("mousemove", handleLeftResizeMove)
    document.addEventListener("mouseup", handleLeftResizeEnd)
  }

  const handleLeftResizeMove = (e) => {
    if (!isLeftResizing) return

    const newWidth = e.clientX
    if (newWidth >= 200 && newWidth <= 400) {
      setLeftSidebarWidth(newWidth)
    }
  }

  const handleLeftResizeEnd = () => {
    setIsLeftResizing(false)
    document.removeEventListener("mousemove", handleLeftResizeMove)
    document.removeEventListener("mouseup", handleLeftResizeEnd)
  }

  useEffect(() => {
    return () => {
      document.removeEventListener("mousemove", handleResizeMove)
      document.removeEventListener("mouseup", handleResizeEnd)
      document.removeEventListener("mousemove", handleLeftResizeMove)
      document.removeEventListener("mouseup", handleLeftResizeEnd)
    }
  }, [isResizing, isLeftResizing])

  useEffect(() => {
    if (orderHistory.length === 0) {
      const savedHistory = localStorage.getItem("orderHistory")
      if (savedHistory) {
        try {
          const parsedHistory = JSON.parse(savedHistory)
          setOrderHistory(parsedHistory)
          console.log("Loaded initial order history from localStorage:", parsedHistory)
        } catch (error) {
          console.error("Error parsing saved order history:", error)
        }
      }
    }
  }, [])

  const getMenuItems = useCallback(() => {
    if (dbDishes.length > 0) {
      console.log(`Using ${dbDishes.length} dishes from database`)
      if (currentView === "all") {
        return dbDishes
      } else {
        const category = dbCategories.find((cat) => cat.id === currentView)
        if (category) {
          return dbDishes.filter((dish) => dish.category.toLowerCase() === category.name.toLowerCase())
        }

        return []
      }
    }

    console.log("No database dishes available, returning empty array")
    return []
  }, [currentView, dbDishes, dbCategories])

  const filteredMenuItems =
    getMenuItems()?.filter(
      (item) => item && item.name && item.name.toLowerCase().includes(searchQuery.toLowerCase()),
    ) || []

  const addToCart = (item) => {
    const existingItem = cartItems.find((cartItem) => cartItem.id === item.id)
    if (existingItem) {
      setCartItems(
        cartItems.map((cartItem) =>
          cartItem.id === item.id ? { ...cartItem, quantity: cartItem.quantity + 1 } : cartItem,
        ),
      )
    } else {
      setCartItems([...cartItems, { ...item, quantity: 1 }])
    }

    setIsCartVisible(true)
    baseShowNotification(`${item.name} added to cart`)
  }

  const removeFromCart = (id) => {
    setCartItems(cartItems.filter((item) => item.id !== id))
  }

  const increaseQuantity = (id) => {
    setCartItems(cartItems.map((item) => (item.id === id ? { ...item, quantity: item.quantity + 1 } : item)))
  }

  const decreaseQuantity = (id) => {
    const item = cartItems.find((item) => item.id === id)
    if (item.quantity === 1) {
      removeFromCart(id)
    } else {
      setCartItems(cartItems.map((item) => (item.id === id ? { ...item, quantity: item.quantity - 1 } : item)))
    }
  }

  const handleWalletPayment = (amount) => {
    if (walletBalance < amount) {
      alert("Insufficient wallet balance. Please add funds or choose another payment method.")
      return false
    }

    setWalletBalance((prevBalance) => {
      const newBalance = prevBalance - amount
      return Number(newBalance.toFixed(2))
    })

    const transaction = {
      id: `txn-${Date.now()}`,
      type: "payment",
      amount: Number(amount),
      date: new Date().toISOString(),
      description: `Payment for order`,
    }

    setWalletTransactions((prev) => [transaction, ...prev])
    return true
  }
  const confirmOrder = async (isServed = false, skipPayment = false) => {
    if (!skipPayment && !selectedPaymentMethod) {
      alert("Please select a payment method")
      return
    }

    const totals = calculateTotal(cartItems, discountType, discountValue)

    const newOrder = {
      id: generateOrderId(),
      date: new Date().toISOString(),
      items: [...cartItems],
      subtotal: totals.subtotal,
      discountAmount: totals.discountAmount,
      tax: totals.tax,
      total: totals.total,
      paymentMethod: skipPayment ? null : selectedPaymentMethod,
      discountType,
      discountValue,
      isServed: isServed,
      isPaid: !skipPayment,
      state: skipPayment ? "pending" : "delivered",
    }

    let dbSaveFailed = false

    if (!skipPayment) {
      const transaction = {
        id: `txn-${Date.now()}`,
        type: "sale",
        amount: Number(totals.total),
        date: new Date().toISOString(),
        description: `Sale - Order ${newOrder.id}`,
      }
      setWalletTransactions((prev) => [transaction, ...prev])

      setCashierInfo((prev) => ({
        ...prev,
        currentSales: prev.currentSales + Number(totals.total),
      }))

      try {
        const userId = userData?.id || 38
        const orderData = {
          userId: userId,
          name: userData?.name || "Guest Customer",
          phone: "0123456789",
          price: Number.parseFloat(totals.total),
          paymentMethod: selectedPaymentMethod,
          address: "",
          orderType: "a-table",
          items: cartItems.map((item) => ({
            name: item.name,
            quantity: item.quantity,
            image: item.image,
          })),
          state: skipPayment ? "pending" : "delivered",
        }

        const response = await fetch("/api/orders", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(orderData),
        })

        const result = await response.json()

        if (!result.success) {
          console.error("Failed to save order to database:", result.message)
          dbSaveFailed = true
        } else {
          console.log("Order saved to database with ID:", result.orderId)
          const historyResponse = await fetch(`/api/orders?userId=${userId}`)
          const historyData = await historyResponse.json()
          if (historyData.success) {
            setOrderHistory(historyData.orders)
          }
        }
      } catch (error) {
        console.error("Error saving order to database:", error)
        dbSaveFailed = true
      }
    }

    setCartItems([])
    setDiscountType(null)
    setDiscountValue(0)

    if (!skipPayment) {
      printBills(newOrder, cartItems, totals)
    }
    setIsPaymentModalOpen(false)
    setSelectedPaymentMethod(null)

    if (dbSaveFailed) {
      baseShowNotification(
        "Payment taken, but saving the order to the system failed. Please check Order History or notify a manager.",
        "error",
      )
    } else {
      baseShowNotification(
        isServed
          ? "Payment for served order completed!"
          : skipPayment
            ? "Order saved (pay later)"
            : "Order completed successfully!",
        "success",
      )
    }
  }

  const handleWalletDeposit = () => {
    const amount = Number(depositAmount)
    if (isNaN(amount) || amount <= 0) {
      alert("Please enter a valid amount")
      return
    }

    setWalletBalance((prevBalance) => {
      const newBalance = prevBalance + amount
      return Number(newBalance.toFixed(2))
    })

    const transaction = {
      id: `txn-${Date.now()}`,
      type: "deposit",
      amount: amount,
      date: new Date().toISOString(),
      description: "Wallet deposit",
    }

    setWalletTransactions((prev) => [transaction, ...prev])

    setDepositAmount("")
    setIsWalletDepositOpen(false)

    baseShowNotification(`${amount.toFixed(2)} added to your wallet`)
  }

  const handleLogout = () => {
    localStorage.removeItem("orderHistory")
    window.location.href = "http://localhost/log%20in/unified_login.php"
  }

  const handlePayForOrder = (order) => {
    setCartItems(order.items)
    setDiscountType(order.discountType)
    setDiscountValue(order.discountValue)
    setIsOrderServed(true)
    setIsPaymentModalOpen(true)
  }

  const handleCompleteOrder = (isServed = false, skipPayment = false) => {
    if (skipPayment) {
      confirmOrder(isServed, true)
    } else {
      setIsPaymentModalOpen(true)
      setIsOrderServed(isServed)
    }
  }

  const handleApplyDiscount = () => {
    setDiscountType(tempDiscountType)
    setDiscountValue(tempDiscountValue)
    setIsDiscountModalOpen(false)
  }

  const [selectedCategory, setSelectedCategory] = useState("hamburger")

  const categorySalesData = calculateCategorySales(orderHistory, categories)
  const totals = calculateTotal(cartItems, discountType, discountValue)
  const [isSidebarCollapsed, setIsSidebarCollapsed] = useState(false)

  return (
    <div
      className={`flex h-screen ${darkMode ? "bg-gray-900 text-white" : "bg-gray-50 text-black"} transition-colors duration-300`}
    >
      <div
        className={`${darkMode ? "bg-gray-800 border-gray-700" : "bg-white border-gray-200"} border-r shadow-lg flex flex-col transition-all duration-300 relative`}
        style={{ width: `${isSidebarCollapsed ? "80px" : leftSidebarWidth}px` }}
      >
        {!isSidebarCollapsed && (
          <div
            ref={leftResizeRef}
            className="absolute right-0 top-0 bottom-0 w-1 cursor-col-resize bg-gray-300 dark:bg-gray-600 opacity-0 hover:opacity-100 z-10"
            onMouseDown={handleLeftResizeStart}
            style={{ right: "0" }}
          ></div>
        )}

        <Sidebar
          currentView={currentView}
          setCurrentView={setCurrentView}
          userData={userData}
          handleLogout={handleLogout}
          darkMode={darkMode}
          setDarkMode={setDarkMode}
          onToggleCollapse={() => setIsSidebarCollapsed(!isSidebarCollapsed)}
          isCollapsed={isSidebarCollapsed}
        />
      </div>

      <div className="flex-1 flex flex-col overflow-hidden">
        <div
          className={`p-4 flex justify-between items-center border-b ${darkMode ? "bg-gray-800 border-gray-700" : "bg-white border-gray-200"} shadow-sm`}
        >
          <div className="flex items-center space-x-4 ml-2">
            {(currentView === "categories" ||
              !["dashboard", "reservations", "history", "sales", "wallet", "settings", "about"].includes(
                currentView,
              )) && (
              <div
                className={`flex items-center rounded-lg overflow-hidden ${darkMode ? "bg-gray-700" : "bg-gray-100"}`}
              >
                <div className="p-3">
                  <Search size={20} className={darkMode ? "text-white opacity-50" : "text-black opacity-50"} />
                </div>
                <input
                  type="text"
                  placeholder="Search menu..."
                  className={`border-none outline-none p-3 ${darkMode ? "bg-gray-700 text-white" : "bg-gray-100 text-black"}`}
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                />
              </div>
            )}
          </div>

          <div className="flex items-center space-x-4">
            <button
              className={`relative ${darkMode ? "text-gray-400 hover:text-white" : "text-gray-600 hover:text-black"}`}
              onClick={toggleCart}
            >
              <ShoppingCart size={24} />
              {cartItems.length > 0 && (
                <span className="absolute -top-2 -right-2 bg-coral-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                  {cartItems.length}
                </span>
              )}
            </button>

            {notificationsEnabled && (
              <button
                className={`relative ${darkMode ? "text-gray-400 hover:text-white" : "text-gray-600 hover:text-black"}`}
              >
                <Bell size={24} />
                <span className="absolute top-0 right-0 block w-2 h-2 bg-yellow-500 rounded-full"></span>
              </button>
            )}

            <div className="relative">
              <div
                className="flex items-center space-x-2 cursor-pointer hover:opacity-80 transition"
                onClick={() => setIsAccountOpen(!isAccountOpen)}
              >
                <div className="w-8 h-8 rounded-lg bg-coral-500 flex items-center justify-center overflow-hidden">
                  <User size={24} className="text-white opacity-80" />
                </div>
                <div className={darkMode ? "text-white" : "text-black"}>
                  <div className="text-sm font-semibold">{userData?.name || "Cashier"}</div>
                  <div className={`text-xs ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                    {userData?.role || "Staff"}
                  </div>
                </div>
              </div>
              {isAccountOpen && (
                <div
                  className={`absolute right-0 mt-2 w-48 rounded-lg shadow-lg ${darkMode ? "bg-gray-800" : "bg-white"} ring-1 ring-black ring-opacity-5 z-50`}
                >
                  <div className="py-1">
                    <button
                      className={`block w-full text-left px-4 py-2 text-sm ${darkMode ? "text-gray-300 hover:bg-gray-700" : "text-gray-700 hover:bg-gray-100"}`}
                      onClick={() => {
                        setIsAccountOpen(false)
                      }}
                    >
                      Account Settings
                    </button>
                    <button
                      className={`block w-full text-left px-4 py-2 text-sm ${darkMode ? "text-gray-300 hover:bg-gray-700" : "text-gray-700 hover:bg-gray-100"}`}
                      onClick={handleLogout}
                    >
                      Logout
                    </button>
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>
        <div className="flex-1 flex overflow-hidden">
          <div className={`flex-1 overflow-y-auto ${darkMode ? "bg-gray-900" : "bg-gray-100"}`}>
            {currentView === "settings" ? (
              <SettingsPage darkMode={darkMode} setDarkMode={setDarkMode} onBack={() => setCurrentView("categories")} />
            ) : currentView === "about" ? (
              <AboutPage darkMode={darkMode} onBack={() => setCurrentView("categories")} />
            ) : currentView === "reservations" ? (
              <ReservationPage darkMode={darkMode} onBack={() => setCurrentView("categories")} />
            ) : currentView === "sales" ? (
              <SalesReport
                darkMode={darkMode}
                onBack={() => setCurrentView("categories")}
                orderHistory={orderHistory}
                cashierInfo={cashierInfo}
              />
            ) : currentView === "feedback" ? (
              <div className="p-6">
                <div className="flex items-center mb-6">
                  <button
                    onClick={() => setCurrentView("categories")}
                    className={`mr-4 flex items-center ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-600 hover:text-black"}`}
                  >
                    <ArrowLeft size={24} />
                    <span className="ml-1">Back</span>
                  </button>
                  <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>Feedback</h1>
                </div>
                <div
                  className={`p-8 text-center ${darkMode ? "bg-gray-800 text-gray-300" : "bg-white text-gray-600"} rounded-lg shadow-lg`}
                >
                  <Star size={48} className="mx-auto mb-4 text-yellow-500" />
                  <p className="text-xl font-medium mb-2">Feedback Feature Coming Soon</p>
                  <p>This feature is currently under development.</p>
                </div>
              </div>
            ) : currentView === "wallet" ? (
              <WalletPage
                darkMode={darkMode}
                onBack={() => setCurrentView("categories")}
                walletBalance={walletBalance}
                walletTransactions={walletTransactions}
                cashierInfo={cashierInfo}
                registerSettings={registerSettings}
                setIsWalletDepositOpen={setIsWalletDepositOpen}
                setDepositAmount={setDepositAmount}
              />
            ) : currentView === "categories" ? (
              <div className="p-6">
                <h1 className={`text-2xl font-bold mb-6 ${darkMode ? "text-white" : "text-gray-800"}`}>
                  Food Categories
                </h1>
                {isLoadingMenu ? (
                  <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    {Array.from({ length: 8 }).map((_, i) => (
                      <CategoryCardSkeleton key={i} darkMode={darkMode} />
                    ))}
                  </div>
                ) : dbCategories.length > 0 ? (
                  <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    {dbCategories.map((category) => (
                      <CategoryCard
                        key={category.id}
                        category={category}
                        isActive={selectedCategory === category.id}
                        onClick={() => {
                          setSelectedCategory(category.id)
                          setCurrentView(category.id)
                        }}
                        showViewButton={true}
                        darkMode={darkMode}
                      />
                    ))}
                  </div>
                ) : (
                  <div className="text-center py-12">
                    <p className={`text-xl font-medium mb-2 ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                      No categories found
                    </p>
                    <p className={darkMode ? "text-gray-500" : "text-gray-400"}>
                      Check your database connection or add some menu items
                    </p>
                  </div>
                )}
              </div>
            ) : currentView === "history" ? (
              <OrderHistory darkMode={darkMode} onBack={() => setCurrentView("categories")} userData={userData} />
            ) : (
              <div className="p-6">
                <div className="flex items-center justify-between mb-4">
                  <div className="flex items-center">
                    <button
                      onClick={() => setCurrentView("categories")}
                      className={`mr-4 flex items-center ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-600 hover:text-black"}`}
                    >
                      <ArrowLeft size={24} />
                      <span className="ml-1">Back to Categories</span>
                    </button>
                    <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>
                      {categories.find((cat) => cat.id === currentView)?.name || "Burgers"}
                    </h1>
                  </div>
                </div>
                <div className="relative mb-6">
                  <button
                    onClick={() => scrollCategories("left")}
                    className={`absolute left-0 top-1/2 -translate-y-1/2 z-10 p-2 rounded-full ${
                      darkMode ? "bg-gray-800 text-gray-300" : "bg-white text-gray-600"
                    } shadow-md hover:shadow-lg`}
                  >
                    <ChevronLeft size={16} />
                  </button>

                  <div className="overflow-hidden mx-8">
                    <div
                      ref={categoriesRef}
                      className="flex space-x-2 overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-red-500 scrollbar-track-gray-200 dark:scrollbar-track-gray-700"
                    >
                      {dbCategories.map((category) => (
                        <CategoryCard
                          key={category.id}
                          category={category}
                          isActive={currentView === category.id}
                          onClick={() => setCurrentView(category.id)}
                          darkMode={darkMode}
                        />
                      ))}
                    </div>
                  </div>

                  <button
                    onClick={() => scrollCategories("right")}
                    className={`absolute right-0 top-1/2 -translate-y-1/2 z-10 p-2 rounded-full ${
                      darkMode ? "bg-gray-800 text-gray-300" : "bg-white text-gray-600"
                    } shadow-md hover:shadow-lg`}
                  >
                    <ChevronRight size={16} />
                  </button>
                </div>
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                  {isLoadingMenu ? (
                    Array.from({ length: 8 }).map((_, i) => <FoodCardSkeleton key={i} darkMode={darkMode} />)
                  ) : filteredMenuItems.length === 0 ? (
                    <div className="col-span-full text-center py-12">
                      <p className={`text-xl font-medium mb-2 ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                        No items found
                      </p>
                      <p className={darkMode ? "text-gray-500" : "text-gray-400"}>
                        Try adjusting your search or category
                      </p>
                    </div>
                  ) : (
                    filteredMenuItems.map((item, idx) => (
                      <FoodItemCard
                        key={item.dishID || item.id || idx}
                        item={item}
                        darkMode={darkMode}
                        addToCart={addToCart}
                      />
                    ))
                  )}
                </div>
              </div>
            )}
          </div>

          {isCartVisible && (
            <div
              className={`${darkMode ? "bg-gray-800 border-gray-700" : "bg-white border-gray-200"} border-l shadow-lg flex flex-col relative`}
              style={{ width: `${cartSidebarWidth}px` }}
            >
              <div
                ref={resizeRef}
                className="absolute left-0 top-0 bottom-0 w-1 cursor-col-resize bg-gray-300 dark:bg-gray-600 opacity-0 hover:opacity-100 z-10"
                onMouseDown={handleResizeStart}
              ></div>
              <div
                className={`p-4 border-b ${
                  darkMode ? "border-gray-700" : "border-gray-200"
                } flex justify-between items-center`}
              >
                <h2 className={`font-bold text-lg ${darkMode ? "text-white" : "text-gray-800"}`}>Your Cart</h2>
                <button
                  onClick={toggleCart}
                  className={`p-1 rounded-full ${
                    darkMode ? "hover:bg-gray-700" : "hover:bg-gray-100"
                  } transition-colors`}
                >
                  <X size={20} className={darkMode ? "text-gray-400" : "text-gray-500"} />
                </button>
              </div>
              <div className="flex-1 overflow-y-auto p-4 space-y-4">
                {cartItems.length === 0 ? (
                  <div className="text-center py-8">
                    <ShoppingCart
                      size={48}
                      className={`mx-auto mb-4 ${darkMode ? "text-gray-600" : "text-gray-300"}`}
                    />
                    <p className={`font-medium ${darkMode ? "text-white" : "text-gray-800"}`}>Your cart is empty</p>
                    <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                      Add items to get started
                    </p>
                  </div>
                ) : (
                  cartItems.map((item) => (
                    <div
                      key={item.id}
                      className={`flex items-center p-4 rounded-lg ${
                        darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-50 hover:bg-gray-100"
                      } transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-[1.01]`}
                    >
                      <div className="flex-1 min-w-0">
                        <h3 className={`font-semibold text-base truncate ${darkMode ? "text-white" : "text-gray-800"}`}>
                          {item.name}
                        </h3>
                        <p className={`text-sm font-medium text-coral-500`}>DA{item.price.toFixed(2)}</p>
                      </div>
                      <div className="flex items-center space-x-3">
                        <button
                          onClick={() => decreaseQuantity(item.id)}
                          className={`p-1.5 rounded-full ${
                            darkMode ? "bg-gray-600 hover:bg-gray-500" : "bg-gray-200 hover:bg-gray-300"
                          }`}
                        >
                          <Minus size={16} />
                        </button>
                        <span
                          className={`font-semibold text-base ${darkMode ? "text-white" : "text-gray-800"} min-w-[20px] text-center`}
                        >
                          {item.quantity}
                        </span>
                        <button
                          onClick={() => increaseQuantity(item.id)}
                          className={`p-1.5 rounded-full ${
                            darkMode ? "bg-gray-600 hover:bg-gray-500" : "bg-gray-200 hover:bg-gray-300"
                          }`}
                        >
                          <Plus size={16} />
                        </button>
                        <button
                          onClick={() => removeFromCart(item.id)}
                          className="p-1.5 text-red-500 hover:text-red-600"
                        >
                          <X size={18} />
                        </button>
                      </div>
                    </div>
                  ))
                )}
              </div>
              <div className="mt-auto border-t border-gray-200 dark:border-gray-700">
                <div className="p-4 border-b border-gray-200 dark:border-gray-700">
                  <button
                    onClick={() => setIsDiscountModalOpen(true)}
                    className={`w-full py-2 px-4 ${
                      discountType
                        ? "bg-green-500 hover:bg-green-600"
                        : darkMode
                          ? "bg-gray-700 hover:bg-gray-600"
                          : "bg-gray-100 hover:bg-gray-200"
                    } rounded-lg flex items-center justify-center transition-colors font-semibold`}
                  >
                    <PercentIcon size={16} className="mr-2" />
                    <span>
                      {discountType
                        ? `Discount Applied: ${
                            discountType === "percent"
                              ? `${discountValue}%`
                              : discountType === "amount"
                                ? `${discountValue}`
                                : "Employee Discount"
                          }`
                        : "Apply Discount"}
                    </span>
                  </button>
                </div>
                <div className="p-4 space-y-2">
                  <div className="flex justify-between">
                    <span className={darkMode ? "text-gray-400" : "text-gray-500"}>Subtotal</span>
                    <span className={darkMode ? "text-white" : "text-gray-800"}>DA{totals.subtotal}</span>
                  </div>
                  {discountType && (
                    <div className="flex justify-between">
                      <span className="text-green-500">Discount</span>
                      <span className="text-green-500">-DA{totals.discountAmount}</span>
                    </div>
                  )}
                  <div className="flex justify-between">
                    <span className={darkMode ? "text-gray-400" : "text-gray-500"}>Tax (5%)</span>
                    <span className={darkMode ? "text-white" : "text-gray-800"}>DA{totals.tax}</span>
                  </div>
                  <div className="flex justify-between font-bold text-lg pt-2 border-t border-gray-200 dark:border-gray-700">
                    <span>Total</span>
                    <span className="text-red-500">DA{totals.total}</span>
                  </div>
                </div>
                <div className="p-4 space-y-2">
                  <button
                    onClick={() => {
                      if (cartItems.length === 0) return
                      setIsPaymentModalOpen(true)
                      setIsOrderServed(false)
                    }}
                    disabled={cartItems.length === 0}
                    className={`w-full py-4 px-4 ${
                      cartItems.length === 0
                        ? "bg-gray-300 cursor-not-allowed text-gray-500"
                        : "bg-gradient-to-r from-primary to-primary-dark text-white hover:from-primary-dark hover:to-primary"
                    } rounded-lg transition-all duration-300 font-semibold text-lg shadow-button hover:shadow-button-hover transform hover:scale-[1.02] active:scale-[0.98]`}
                  >
                    Complete Order
                  </button>
                </div>
              </div>
            </div>
          )}
        </div>
      </div>
      <PaymentModal
        darkMode={darkMode}
        isPaymentModalOpen={isPaymentModalOpen}
        setIsPaymentModalOpen={setIsPaymentModalOpen}
        selectedPaymentMethod={selectedPaymentMethod}
        setSelectedPaymentMethod={setSelectedPaymentMethod}
        isOrderServed={isOrderServed}
        totals={totals}
        confirmOrder={confirmOrder}
      />
      <DiscountModal
        darkMode={darkMode}
        isDiscountModalOpen={isDiscountModalOpen}
        setIsDiscountModalOpen={setIsDiscountModalOpen}
        tempDiscountType={tempDiscountType}
        setTempDiscountType={setTempDiscountType}
        tempDiscountValue={tempDiscountValue}
        setTempDiscountValue={setTempDiscountValue}
        handleApplyDiscount={handleApplyDiscount}
        setDiscountType={setDiscountType}
        setDiscountValue={setDiscountValue}
      />
      <WalletDepositModal
        darkMode={darkMode}
        isWalletDepositOpen={isWalletDepositOpen}
        setIsWalletDepositOpen={setIsWalletDepositOpen}
        depositAmount={depositAmount}
        setDepositAmount={setDepositAmount}
        handleWalletDeposit={handleWalletDeposit}
      />
    </div>
  )
}

export default App
