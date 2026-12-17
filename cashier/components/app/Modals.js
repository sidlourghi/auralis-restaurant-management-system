"use client"
import { useState } from "react"
import { X } from "lucide-react"
import { paymentMethods, discountTypes } from "./constants"

export const PaymentModal = ({
  darkMode,
  isPaymentModalOpen,
  setIsPaymentModalOpen,
  selectedPaymentMethod,
  setSelectedPaymentMethod,
  isOrderServed,
  totals,
  confirmOrder,
}) => {
  const [isSubmitting, setIsSubmitting] = useState(false)

  if (!isPaymentModalOpen) return null

  const handleConfirm = async () => {
    if (isSubmitting) return
    setIsSubmitting(true)
    try {
      await confirmOrder(isOrderServed)
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <div className="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-[1000]">
      <div className={`w-full max-w-md rounded-lg shadow-lg ${darkMode ? "bg-gray-800" : "bg-white"} overflow-hidden`}>
        <div className="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
          <h2 className={`font-bold text-lg ${darkMode ? "text-white" : "text-gray-800"}`}>
            {isOrderServed ? "Payment for Served Order" : "Select Payment Method"}
          </h2>
          <button
            onClick={() => {
              setIsPaymentModalOpen(false)
              setSelectedPaymentMethod(null)
            }}
            className={`p-1 rounded-full ${darkMode ? "hover:bg-gray-700" : "hover:bg-gray-100"} transition-colors`}
          >
            <X size={20} className={darkMode ? "text-gray-400" : "text-gray-700"} />
          </button>
        </div>

        <div className="p-6">
          <div className="space-y-4">
            {paymentMethods.map((method) => (
              <div
                key={method.id}
                className={`p-4 rounded-lg border cursor-pointer transition-colors ${
                  selectedPaymentMethod === method.id
                    ? "border-coral-500 bg-coral-50 dark:bg-coral-900/20"
                    : darkMode
                      ? "border-gray-700 hover:border-gray-600"
                      : "border-gray-200 hover:border-gray-300"
                }`}
                onClick={() => setSelectedPaymentMethod(method.id)}
              >
                <div className="flex items-center">
                  <div
                    className={`p-2 rounded-full mr-3 ${
                      selectedPaymentMethod === method.id
                        ? "bg-coral-100 text-coral-500 dark:bg-coral-900/30 dark:text-coral-400"
                        : darkMode
                          ? "bg-gray-700 text-gray-300"
                          : "bg-gray-100 text-gray-700"
                    }`}
                  >
                    {method.icon}
                  </div>
                  <div>
                    <p
                      className={`font-medium ${
                        selectedPaymentMethod === method.id
                          ? "text-coral-500 dark:text-coral-400"
                          : darkMode
                            ? "text-white"
                            : "text-gray-800"
                      }`}
                    >
                      {method.name}
                    </p>
                  </div>
                </div>
              </div>
            ))}
          </div>

          <div className="mt-6 space-y-2">
            <div className="flex justify-between font-bold">
              <span className={darkMode ? "text-white" : "text-gray-800"}>Total Amount</span>
              <span className="text-coral-500">DA{totals.total}</span>
            </div>
            <button
              onClick={handleConfirm}
              disabled={!selectedPaymentMethod || isSubmitting}
              className={`w-full py-4 px-4 text-lg ${
                !selectedPaymentMethod || isSubmitting
                  ? "bg-gray-300 cursor-not-allowed text-gray-700"
                  : "bg-primary text-white hover:bg-primary-dark shadow-button hover:shadow-button-hover transform hover:scale-[1.02] active:scale-[0.98]"
              } rounded-lg transition-all duration-200 mt-4 font-semibold`}
            >
              {isSubmitting ? "Processing..." : "Confirm Payment"}
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}

export const DiscountModal = ({
  darkMode,
  isDiscountModalOpen,
  setIsDiscountModalOpen,
  tempDiscountType,
  setTempDiscountType,
  tempDiscountValue,
  setTempDiscountValue,
  handleApplyDiscount,
  setDiscountType,
  setDiscountValue,
}) => {
  if (!isDiscountModalOpen) return null

  return (
    <div className="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-[1000]">
      <div className={`w-full max-w-md rounded-lg shadow-lg ${darkMode ? "bg-gray-800" : "bg-white"} overflow-hidden`}>
        <div className="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
          <h2 className={`font-bold text-lg ${darkMode ? "text-white" : "text-gray-800"}`}>Apply Discount</h2>
          <button
            onClick={() => setIsDiscountModalOpen(false)}
            className={`p-1 rounded-full ${darkMode ? "hover:bg-gray-700" : "hover:bg-gray-100"} transition-colors`}
          >
            <X size={20} className={darkMode ? "text-gray-400" : "text-gray-700"} />
          </button>
        </div>

        <div className="p-6">
          <div className="space-y-4">
            {discountTypes.map((type) => (
              <div
                key={type.id}
                className={`p-4 rounded-lg border cursor-pointer transition-colors ${
                  tempDiscountType === type.id
                    ? "border-coral-500 bg-coral-50 dark:bg-coral-900/20"
                    : darkMode
                      ? "border-gray-700 hover:border-gray-600"
                      : "border-gray-200 hover:border-gray-300"
                }`}
                onClick={() => {
                  setTempDiscountType(type.id)
                  if (type.id === "employee") {
                    setTempDiscountValue(15)
                  }
                }}
              >
                <div className="flex items-center">
                  <div
                    className={`p-2 rounded-full mr-3 ${
                      tempDiscountType === type.id
                        ? "bg-coral-100 text-coral-500 dark:bg-coral-900/30 dark:text-coral-400"
                        : darkMode
                          ? "bg-gray-700 text-gray-300"
                          : "bg-gray-100 text-gray-700"
                    }`}
                  >
                    {type.icon}
                  </div>
                  <div>
                    <p
                      className={`font-medium ${
                        tempDiscountType === type.id
                          ? "text-coral-500 dark:text-coral-400"
                          : darkMode
                            ? "text-white"
                            : "text-gray-800"
                      }`}
                    >
                      {type.name}
                    </p>
                  </div>
                </div>
              </div>
            ))}
          </div>

          {tempDiscountType && tempDiscountType !== "employee" && (
            <div className="mt-4">
              <label className={`block mb-2 text-sm font-medium ${darkMode ? "text-white" : "text-gray-800"}`}>
                {tempDiscountType === "percent" ? "Discount Percentage" : "Discount Amount"}
              </label>
              <div className="flex items-center">
                {tempDiscountType === "percent" && (
                  <span
                    className={`px-3 py-2 rounded-l-md border ${
                      darkMode
                        ? "bg-gray-700 border-gray-600 text-gray-300"
                        : "bg-gray-100 border-gray-300 text-gray-700"
                    }`}
                  >
                    %
                  </span>
                )}
                {tempDiscountType === "amount" && (
                  <span
                    className={`px-3 py-2 rounded-l-md border ${
                      darkMode
                        ? "bg-gray-700 border-gray-600 text-gray-300"
                        : "bg-gray-100 border-gray-300 text-gray-700"
                    }`}
                  >
                    DA
                  </span>
                )}
                <input
                  type="number"
                  value={tempDiscountValue}
                  onChange={(e) => setTempDiscountValue(Number.parseFloat(e.target.value) || 0)}
                  min="0"
                  max={tempDiscountType === "percent" ? "100" : "999"}
                  className={`flex-1 p-2 border ${
                    tempDiscountType === "percent" || tempDiscountType === "amount" ? "rounded-r-md" : "rounded-md"
                  } outline-none ${
                    darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-800"
                  }`}
                />
              </div>
            </div>
          )}

          <div className="mt-6 flex space-x-3">
            <button
              onClick={() => {
                setTempDiscountType(null)
                setTempDiscountValue(0)
                setDiscountType(null)
                setDiscountValue(0)
                setIsDiscountModalOpen(false)
              }}
              className={`flex-1 py-2 px-4 rounded-lg ${
                darkMode ? "bg-gray-700 text-white hover:bg-gray-600" : "bg-gray-200 text-gray-800 hover:bg-gray-300"
              } transition-colors`}
            >
              Remove Discount
            </button>
            <button
              onClick={handleApplyDiscount}
              disabled={!tempDiscountType}
              className={`flex-1 py-2 px-4 ${
                !tempDiscountType
                  ? "bg-gray-300 cursor-not-allowed text-gray-700"
                  : "bg-primary text-white hover:bg-primary-dark shadow-button hover:shadow-button-hover"
              } rounded-lg transition-all duration-200`}
            >
              Apply
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}

export const WalletDepositModal = ({
  darkMode,
  isWalletDepositOpen,
  setIsWalletDepositOpen,
  depositAmount,
  setDepositAmount,
  handleWalletDeposit,
}) => {
  if (!isWalletDepositOpen) return null

  return (
    <div className="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-[1000]">
      <div className={`w-full max-w-md rounded-lg shadow-lg ${darkMode ? "bg-gray-800" : "bg-white"} overflow-hidden`}>
        <div className="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
          <h2 className={`font-bold text-lg ${darkMode ? "text-white" : "text-gray-800"}`}>Add Money to Wallet</h2>
          <button
            onClick={() => setIsWalletDepositOpen(false)}
            className={`p-1 rounded-full ${darkMode ? "hover:bg-gray-700" : "hover:bg-gray-100"} transition-colors`}
          >
            <X size={20} className={darkMode ? "text-gray-400" : "text-gray-700"} />
          </button>
        </div>

        <div className="p-6">
          <div className="mb-4">
            <label className={`block mb-2 text-sm font-medium ${darkMode ? "text-white" : "text-gray-800"}`}>
              Amount to Add
            </label>
            <div className="flex items-center">
              <span
                className={`px-3 py-2 rounded-l-md border ${
                  darkMode ? "bg-gray-700 border-gray-600 text-gray-300" : "bg-gray-100 border-gray-300 text-gray-700"
                }`}
              >
                DA
              </span>
              <input
                type="number"
                value={depositAmount}
                onChange={(e) => setDepositAmount(e.target.value)}
                min="0"
                step="0.01"
                className={`flex-1 p-2 border rounded-r-md outline-none ${
                  darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-800"
                }`}
                placeholder="0.00"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 gap-3 mb-6">
            {[100, 2000, 5000, 10000].map((amount) => (
              <button
                key={amount}
                onClick={() => setDepositAmount(amount.toString())}
                className={`p-3 rounded-lg border ${
                  darkMode ? "border-gray-700 hover:bg-gray-700" : "border-gray-200 hover:bg-gray-100"
                }`}
              >
                <span className="block text-xl font-bold text-coral-500">DA{amount}</span>
                <span className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-700"}`}>Quick Add</span>
              </button>
            ))}
          </div>

          <div className="flex space-x-3">
            <button
              onClick={() => setIsWalletDepositOpen(false)}
              className={`flex-1 py-2 px-4 rounded-lg ${
                darkMode ? "bg-gray-700 text-white hover:bg-gray-600" : "bg-gray-200 text-gray-800 hover:bg-gray-300"
              } transition-colors`}
            >
              Cancel
            </button>
            <button
              onClick={handleWalletDeposit}
              disabled={!depositAmount || Number.parseFloat(depositAmount) <= 0}
              className={`flex-1 py-2 px-4 ${
                !depositAmount || Number.parseFloat(depositAmount) <= 0
                  ? "bg-gray-300 cursor-not-allowed text-gray-700"
                  : "bg-primary text-white hover:bg-primary-dark shadow-button hover:shadow-button-hover"
              } rounded-lg transition-all duration-200`}
            >
              Add Money
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}
