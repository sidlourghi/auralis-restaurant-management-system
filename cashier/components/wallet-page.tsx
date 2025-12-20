"use client"

import { useState } from "react"
import { ArrowLeft, Wallet, CreditCard, QrCode, Calendar, Filter, ChevronDown } from "lucide-react"

interface WalletPageProps {
  darkMode: boolean
  onBack: () => void
  walletBalance: number
  walletTransactions: Array<{
    id: string
    type: string
    amount: number
    date: string
    description: string
  }>
  cashierInfo: {
    name: string
    id: string
    role: string
    startTime: string
    dailyTarget: number
    currentSales: number
  }
  registerSettings: {
    cashPayments: boolean
    cardPayments: boolean
    qrPayments: boolean
  }
  setIsWalletDepositOpen: (open: boolean) => void
  setDepositAmount: (amount: string) => void
}

export default function WalletPage({
  darkMode,
  onBack,
  walletBalance,
  walletTransactions,
  cashierInfo,
  registerSettings,
  setIsWalletDepositOpen,
  setDepositAmount,
}: WalletPageProps) {
  const [filterType, setFilterType] = useState<"all" | "deposit" | "sale">("all")
  const [showFilterMenu, setShowFilterMenu] = useState(false)
  const [isViewingSchedule, setIsViewingSchedule] = useState(false)

  // Set daily target to DA30000.00
  const dailyTarget = 30000.0

  const filteredTransactions = walletTransactions.filter(
    (transaction) => filterType === "all" || transaction.type === filterType,
  )

  const weekSchedule = [
    { day: "Monday", hours: "08:00 - 16:00" },
    { day: "Tuesday", hours: "08:00 - 16:00" },
    { day: "Wednesday", hours: "08:00 - 16:00" },
    { day: "Thursday", hours: "08:00 - 16:00" },
    { day: "Friday", hours: "08:00 - 16:00" },
    { day: "Saturday", hours: "10:00 - 18:00" },
    { day: "Sunday", hours: "Off" },
  ]

  const handleEndShift = () => {
    if (confirm("Are you sure you want to end your shift?")) {
      alert("Shift ended successfully. Please log out.")
    }
  }

  const exportTransactions = () => {
    alert("Transactions exported successfully")
  }

  return (
    <div className="p-6">
      <div className="flex items-center mb-6">
        <button
          onClick={onBack}
          className={`mr-4 flex items-center ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-600 hover:text-black"} transition-colors duration-150`}
        >
          <ArrowLeft size={24} />
          <span className="ml-1">Back</span>
        </button>
        <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>My Wallet</h1>
      </div>
      <div
        className={`mb-6 rounded-lg shadow-lg ${darkMode ? "bg-gradient-to-br from-gray-800 to-gray-900" : "bg-gradient-to-br from-white to-gray-50"} border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl`}
      >
        <div className="p-6">
          <div className="flex items-center mb-4">
            <div className="w-12 h-12 rounded-full bg-gradient-to-br from-red-500 to-coral-500 flex items-center justify-center mr-4 shadow-md">
              <Wallet size={24} className="text-white" />
            </div>
            <div>
              <h3 className={`font-semibold text-lg ${darkMode ? "text-white" : "text-gray-800"}`}>
                {cashierInfo.name}
              </h3>
              <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>ID: {cashierInfo.id}</p>
              <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>Role: {cashierInfo.role}</p>
              <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                On duty since: {cashierInfo.startTime}
              </p>
            </div>
          </div>

          <div className="mt-4">
            <div className="flex justify-between mb-2">
              <span className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>Today's Sales</span>
              <span className="text-green-500 font-semibold">DA{cashierInfo.currentSales.toFixed(2)}</span>
            </div>
            <div className="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 mb-1 overflow-hidden">
              <div
                className="bg-green-500 h-2.5 rounded-full"
                style={{ width: `${Math.min((cashierInfo.currentSales / dailyTarget) * 100, 100)}%` }}
              ></div>
            </div>
            <div className="flex justify-between text-xs">
              <span className={darkMode ? "text-gray-400" : "text-gray-500"}>Daily Target</span>
              <span className={darkMode ? "text-gray-400" : "text-gray-500"}>DA{dailyTarget.toFixed(2)}</span>
            </div>
          </div>

          <div className="grid grid-cols-2 gap-4 mt-6">
            <button
              onClick={handleEndShift}
              className="py-2 px-4 bg-red-500 text-white rounded hover:bg-red-600 transition duration-200 font-semibold shadow-sm hover:shadow-md transform hover:translate-y-[-1px]"
            >
              End Shift
            </button>
            <button
              onClick={() => setIsViewingSchedule(!isViewingSchedule)}
              className={`py-2 px-4 rounded ${
                darkMode ? "bg-gray-700 text-white hover:bg-gray-600" : "bg-gray-200 text-gray-800 hover:bg-gray-300"
              } font-semibold shadow-sm hover:shadow-md transform hover:translate-y-[-1px] transition-all duration-200`}
            >
              {isViewingSchedule ? "Hide Schedule" : "View Schedule"}
            </button>
          </div>
          {isViewingSchedule && (
            <div className={`mt-4 p-4 rounded-lg ${darkMode ? "bg-gray-700" : "bg-gray-100"} shadow-inner`}>
              <h4 className={`font-semibold mb-3 ${darkMode ? "text-white" : "text-gray-800"}`}>
                <Calendar size={16} className="inline mr-2" />
                Weekly Schedule
              </h4>
              <div className="space-y-2">
                {weekSchedule.map((day) => (
                  <div key={day.day} className="flex justify-between">
                    <span className={darkMode ? "text-gray-300" : "text-gray-700"}>{day.day}</span>
                    <span
                      className={`font-medium ${day.hours === "Off" ? "text-red-500" : darkMode ? "text-gray-300" : "text-gray-700"}`}
                    >
                      {day.hours}
                    </span>
                  </div>
                ))}
              </div>
            </div>
          )}
        </div>
      </div>

      <div
        className={`mb-6 rounded-lg shadow-lg ${darkMode ? "bg-gradient-to-br from-gray-800 to-gray-900" : "bg-gradient-to-br from-white to-gray-50"} border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl`}
      >
        <div className="p-6">
          <h3 className={`text-lg font-semibold mb-4 ${darkMode ? "text-white" : "text-gray-800"}`}>
            Register Settings
          </h3>

          <div className="space-y-4">
            <div className="flex items-center justify-between p-3 rounded-lg bg-opacity-50 hover:bg-opacity-100 transition-all duration-200 cursor-pointer bg-green-50 dark:bg-green-900/20 hover:shadow-md">
              <div className="flex items-center">
                <div className="p-2 rounded-lg bg-green-100 dark:bg-green-900/40 mr-3 shadow-sm">
                  <Wallet className="text-green-600 dark:text-green-400" size={20} />
                </div>
                <div>
                  <p className={`font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Cash Payments</p>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>Accept cash payments</p>
                </div>
              </div>
              <div
                className={`px-3 py-1 rounded-full text-sm ${
                  registerSettings.cashPayments
                    ? "bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400"
                    : "bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400"
                }`}
              >
                {registerSettings.cashPayments ? "Enabled" : "Disabled"}
              </div>
            </div>

            <div className="flex items-center justify-between p-3 rounded-lg bg-opacity-50 hover:bg-opacity-100 transition-all duration-200 cursor-pointer bg-blue-50 dark:bg-blue-900/20 hover:shadow-md">
              <div className="flex items-center">
                <div className="p-2 rounded-lg bg-blue-100 dark:bg-blue-900/40 mr-3 shadow-sm">
                  <CreditCard className="text-blue-600 dark:text-blue-400" size={20} />
                </div>
                <div>
                  <p className={`font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Card Payments</p>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>Accept credit/debit cards</p>
                </div>
              </div>
              <div
                className={`px-3 py-1 rounded-full text-sm ${
                  registerSettings.cardPayments
                    ? "bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-400"
                    : "bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400"
                }`}
              >
                {registerSettings.cardPayments ? "Enabled" : "Disabled"}
              </div>
            </div>

            <div className="flex items-center justify-between p-3 rounded-lg bg-opacity-50 hover:bg-opacity-100 transition-all duration-200 cursor-pointer bg-purple-50 dark:bg-purple-900/20 hover:shadow-md">
              <div className="flex items-center">
                <div className="p-2 rounded-lg bg-purple-100 dark:bg-purple-900/40 mr-3 shadow-sm">
                  <QrCode className="text-purple-600 dark:text-purple-400" size={20} />
                </div>
                <div>
                  <p className={`font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>QR Code Payments</p>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>Accept mobile payments</p>
                </div>
              </div>
              <div
                className={`px-3 py-1 rounded-full text-sm ${
                  registerSettings.qrPayments
                    ? "bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-400"
                    : "bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400"
                }`}
              >
                {registerSettings.qrPayments ? "Enabled" : "Disabled"}
              </div>
            </div>
          </div>
        </div>
      </div>
      <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div
          className={`p-6 rounded-lg shadow-lg ${darkMode ? "bg-gradient-to-br from-gray-800 to-gray-900" : "bg-gradient-to-br from-white to-gray-50"} border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl`}
        >
          <h3 className="text-lg font-semibold mb-4">Wallet Balance</h3>
          <p className="text-3xl font-bold text-red-500">DA{walletBalance.toFixed(2)}</p>
          <button
            onClick={() => setIsWalletDepositOpen(true)}
            className="mt-4 py-2 px-4 bg-red-500 text-white rounded hover:bg-red-600 transition duration-200 font-semibold shadow-sm hover:shadow-md transform hover:translate-y-[-1px]"
          >
            Add Money
          </button>
        </div>

        <div
          className={`p-6 rounded-lg shadow-lg ${darkMode ? "bg-gradient-to-br from-gray-800 to-gray-900" : "bg-gradient-to-br from-white to-gray-50"} border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl`}
        >
          <h3 className="text-lg font-semibold mb-4">Quick Actions</h3>
          <div className="grid grid-cols-2 gap-3">
            {[100, 2000, 5000, 10000].map((amount) => (
              <button
                key={amount}
                onClick={() => {
                  setDepositAmount(amount.toString())
                  setIsWalletDepositOpen(true)
                }}
                className={`p-3 rounded-lg border ${
                  darkMode ? "border-gray-700 hover:bg-gray-700" : "border-gray-200 hover:bg-gray-100"
                } transition-all duration-200 hover:shadow-md transform hover:scale-105`}
              >
                <span className="block text-xl font-bold text-red-500">DA{amount}</span>
                <span className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>Quick Add</span>
              </button>
            ))}
          </div>
        </div>
      </div>
      <div
        className={`rounded-lg shadow-lg ${darkMode ? "bg-gradient-to-br from-gray-800 to-gray-900" : "bg-gradient-to-br from-white to-gray-50"} border ${darkMode ? "border-gray-700" : "border-gray-200"} transition-all duration-300 hover:shadow-xl overflow-hidden`}
      >
        <div className="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
          <h3 className="text-lg font-semibold">Transaction History</h3>

          <div className="flex items-center space-x-2">
            <div className="relative">
              <button
                onClick={() => setShowFilterMenu(!showFilterMenu)}
                className={`flex items-center px-3 py-1.5 rounded ${
                  darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-100 hover:bg-gray-200"
                } transition-all duration-150 hover:shadow-md`}
              >
                <Filter size={16} className="mr-1.5" />
                <span className="mr-1">
                  {filterType === "all" ? "All" : filterType === "deposit" ? "Deposits" : "Sales"}
                </span>
                <ChevronDown size={14} />
              </button>

              {showFilterMenu && (
                <div
                  className={`absolute right-0 mt-1 w-40 rounded-md shadow-lg z-10 ${
                    darkMode ? "bg-gray-700" : "bg-white border border-gray-200"
                  }`}
                >
                  <div className="py-1">
                    {["all", "deposit", "sale"].map((type) => (
                      <button
                        key={type}
                        onClick={() => {
                          setFilterType(type as any)
                          setShowFilterMenu(false)
                        }}
                        className={`block w-full text-left px-4 py-2 text-sm ${
                          filterType === type
                            ? "bg-red-500 text-white"
                            : darkMode
                              ? "text-gray-300 hover:bg-gray-600"
                              : "text-gray-700 hover:bg-gray-100"
                        } transition-colors duration-150`}
                      >
                        {type === "all" ? "All Transactions" : type === "deposit" ? "Deposits Only" : "Sales Only"}
                      </button>
                    ))}
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>

        {filteredTransactions.length === 0 ? (
          <div className={`p-8 text-center ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
            <p>No transactions found</p>
          </div>
        ) : (
          <div className="divide-y divide-gray-200 dark:divide-gray-700">
            {filteredTransactions.map((transaction) => (
              <div
                key={transaction.id}
                className="p-4 flex justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200"
              >
                <div>
                  <p className={`font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>
                    {transaction.type === "deposit"
                      ? "Money Added"
                      : transaction.type === "sale"
                        ? "Sale Completed"
                        : "Transaction"}
                  </p>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>
                    {new Date(transaction.date).toLocaleString()}
                  </p>
                  <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>{transaction.description}</p>
                </div>
                <div
                  className={`font-bold ${
                    transaction.type === "deposit" || transaction.type === "sale" ? "text-green-500" : "text-red-500"
                  }`}
                >
                  {transaction.type === "deposit" || transaction.type === "sale" ? "+" : "-"}DA
                  {transaction.amount.toFixed(2)}
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}
