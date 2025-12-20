"use client"

import type React from "react"
import type { FormData } from "./types"
import { availableTimeSlots, reservationPolicies } from "./constants"
import {
  AlertCircle,
  CheckCircle,
  User,
  Mail,
  TableIcon,
  Users,
  Calendar,
  Clock,
  FileText,
  ArrowLeft,
  Info,
  Check,
  Phone,
} from "lucide-react"

interface ReservationFormProps {
  darkMode: boolean
  activeTab: "email" | "phone"
  formData: FormData
  errors: Partial<FormData>
  loading: boolean
  error: string | null
  successMessage: string | null
  onInputChange: (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => void
  onDateSelect: () => void
  onTimeSelect: (time: string) => void
  onSubmit: (e: React.FormEvent) => void
  onBackToTables: () => void
}

export default function ReservationForm({
  darkMode,
  activeTab,
  formData,
  errors,
  loading,
  error,
  successMessage,
  onInputChange,
  onDateSelect,
  onTimeSelect,
  onSubmit,
  onBackToTables,
}: ReservationFormProps) {
  if (activeTab === "phone") {
    return (
      <div className="max-w-2xl mx-auto p-6 bg-white/50 dark:bg-gray-800/50 rounded-2xl shadow-lg backdrop-blur-sm">
        <h2 className={`text-2xl font-bold ${darkMode ? "text-primary/90" : "text-primary"} mb-2`}>
          Phone Reservation
        </h2>
        <p className={`${darkMode ? "text-gray-400" : "text-gray-600"} mb-8`}>
          Call manager directly to make a reservation
        </p>
        <div className="mt-8">
          <a
            href="tel:+1234567890"
            className="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-red-500 to-coral-500 text-white rounded-xl
              hover:from-red-600 hover:to-coral-600 transition-colors text-lg font-medium shadow-md hover:shadow-lg transform hover:translate-y-[-2px]"
          >
            <Phone size={22} />
            <span>Call Manager</span>
          </a>
        </div>
      </div>
    )
  }

  return (
    <form onSubmit={onSubmit} className="space-y-6 max-w-2xl mx-auto">
      <div className="flex items-center mb-6">
        <button
          onClick={onBackToTables}
          className={`mr-4 flex items-center ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-600 hover:text-black"} transition-colors`}
        >
          <ArrowLeft size={24} />
          <span className="ml-1">Back</span>
        </button>
        <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>Table Reservation</h1>
      </div>

      <p className={`${darkMode ? "text-gray-400" : "text-gray-600"} -mt-4 mb-6`}>
        Enter customer details to complete the reservation
      </p>

      {error && (
        <div className="p-4 bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 flex items-center">
          <AlertCircle className="mr-2 flex-shrink-0" size={20} />
          <span>{error}</span>
        </div>
      )}

      {successMessage && (
        <div className="p-4 bg-green-100 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg text-green-700 dark:text-green-300 flex items-center">
          <CheckCircle className="mr-2 flex-shrink-0" size={20} />
          <span>{successMessage}</span>
        </div>
      )}

      <div className="space-y-5 bg-white/50 dark:bg-gray-800/50 p-6 rounded-2xl shadow-lg backdrop-blur-sm">
        <div>
          <div className="relative">
            <input
              type="text"
              name="name"
              value={formData.name}
              onChange={onInputChange}
              className={`w-full pl-14 pr-4 py-4 rounded-xl border-2 ${
                errors.name ? "border-red-500" : darkMode ? "border-gray-700" : "border-gray-200"
              } 
                ${
                  darkMode ? "bg-gray-800 text-white focus:ring-red-500" : "bg-white text-gray-800 focus:ring-red-500"
                } shadow-sm focus:ring-2 focus:border-transparent text-base`}
              placeholder="Customer Name"
            />
            <User className={`absolute left-5 top-4 ${darkMode ? "text-gray-400" : "text-gray-500"}`} size={22} />
          </div>
          {errors.name && <p className="mt-1 text-red-500 text-sm">{errors.name}</p>}
        </div>

        <div>
          <div className="relative">
            <input
              type="email"
              name="email"
              value={formData.email}
              onChange={onInputChange}
              className={`w-full pl-14 pr-4 py-4 rounded-xl border-2 ${
                errors.email ? "border-red-500" : darkMode ? "border-gray-700" : "border-gray-200"
              } 
                ${
                  darkMode ? "bg-gray-800 text-white focus:ring-red-500" : "bg-white text-gray-800 focus:ring-red-500"
                } shadow-sm focus:ring-2 focus:border-transparent text-base`}
              placeholder="Customer Email"
            />
            <Mail className={`absolute left-5 top-4 ${darkMode ? "text-gray-400" : "text-gray-500"}`} size={22} />
          </div>
          {errors.email && <p className="mt-1 text-red-500 text-sm">{errors.email}</p>}
        </div>

        <div>
          <div className="relative">
            <input
              type="text"
              name="tableNumber"
              value={formData.tableNumber ? `Table ${formData.tableNumber}` : ""}
              readOnly
              onClick={onBackToTables}
              className={`w-full pl-14 pr-4 py-4 rounded-xl border-2 ${
                errors.tableNumber ? "border-red-500" : darkMode ? "border-gray-700" : "border-gray-200"
              } 
                ${
                  darkMode ? "bg-gray-800 text-white focus:ring-red-500" : "bg-white text-gray-800 focus:ring-red-500"
                } shadow-sm focus:ring-2 focus:border-transparent cursor-pointer text-base`}
              placeholder="Select Table"
            />
            <TableIcon className={`absolute left-5 top-4 ${darkMode ? "text-gray-400" : "text-gray-500"}`} size={22} />
          </div>
          {errors.tableNumber && <p className="mt-1 text-red-500 text-sm">{errors.tableNumber}</p>}
        </div>

        <div>
          <div className="relative">
            <input
              type="number"
              name="guests"
              value={formData.guests}
              onChange={onInputChange}
              min="1"
              max="12"
              className={`w-full pl-14 pr-4 py-4 rounded-xl border-2 ${
                errors.guests ? "border-red-500" : darkMode ? "border-gray-700" : "border-gray-200"
              } 
                ${
                  darkMode ? "bg-gray-800 text-white focus:ring-red-500" : "bg-white text-gray-800 focus:ring-red-500"
                } shadow-sm focus:ring-2 focus:border-transparent text-base`}
              placeholder="Number of Guests"
            />
            <Users className={`absolute left-5 top-4 ${darkMode ? "text-gray-400" : "text-gray-500"}`} size={22} />
          </div>
          {errors.guests && <p className="mt-1 text-red-500 text-sm">{errors.guests}</p>}
        </div>

        <div>
          <div className="relative">
            <input
              type="date"
              name="date"
              value={formData.date}
              onChange={onInputChange}
              min={new Date().toISOString().split("T")[0]}
              className={`w-full pl-14 pr-4 py-4 rounded-xl border-2 ${
                errors.date ? "border-red-500" : darkMode ? "border-gray-700" : "border-gray-200"
              } 
                ${
                  darkMode ? "bg-gray-800 text-white focus:ring-red-500" : "bg-white text-gray-800 focus:ring-red-500"
                } shadow-sm focus:ring-2 focus:border-transparent text-base`}
            />
            <Calendar className={`absolute left-5 top-4 ${darkMode ? "text-gray-400" : "text-gray-500"}`} size={22} />
          </div>
          {errors.date && <p className="mt-1 text-red-500 text-sm">{errors.date}</p>}
        </div>

        <div>
          <div className="relative">
            <input
              type="time"
              name="time"
              value={formData.time}
              onChange={onInputChange}
              className={`w-full pl-14 pr-4 py-4 rounded-xl border-2 ${
                errors.time ? "border-red-500" : darkMode ? "border-gray-700" : "border-gray-200"
              } 
                ${
                  darkMode ? "bg-gray-800 text-white focus:ring-red-500" : "bg-white text-gray-800 focus:ring-red-500"
                } shadow-sm focus:ring-2 focus:border-transparent text-base`}
            />
            <Clock className={`absolute left-5 top-4 ${darkMode ? "text-gray-400" : "text-gray-500"}`} size={22} />
          </div>
          {errors.time && <p className="mt-1 text-red-500 text-sm">{errors.time}</p>}

          <div className="mt-3">
            <p className={`text-sm mb-2 ${darkMode ? "text-gray-400" : "text-gray-600"}`}>Quick Select Times:</p>
            <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
              {availableTimeSlots.map((time) => {
                const [timeStr, period] = time.split(" ")
                const [hours, minutes] = timeStr.split(":")
                const hour24 = period === "PM" ? (Number.parseInt(hours) % 12) + 12 : Number.parseInt(hours) % 12
                const time24 = `${hour24.toString().padStart(2, "0")}:${minutes}`

                return (
                  <button
                    key={time}
                    type="button"
                    onClick={() => onTimeSelect(time24)}
                    className={`py-3 px-3 text-base rounded-lg ${
                      formData.time === time24
                        ? "bg-gradient-to-r from-red-500 to-coral-500 text-white shadow-md"
                        : darkMode
                          ? "bg-gray-700 text-gray-300 hover:bg-gray-600"
                          : "bg-gray-100 text-gray-700 hover:bg-gray-200"
                    } transition-colors hover:shadow-sm`}
                  >
                    {time}
                  </button>
                )
              })}
            </div>
          </div>
        </div>

        <div>
          <div className="relative">
            <textarea
              name="specialRequests"
              value={formData.specialRequests}
              onChange={onInputChange}
              rows={3}
              className={`w-full pl-14 pr-4 py-4 rounded-xl border-2 ${
                darkMode ? "border-gray-700" : "border-gray-200"
              } 
                ${
                  darkMode ? "bg-gray-800 text-white focus:ring-red-500" : "bg-white text-gray-800 focus:ring-red-500"
                } shadow-sm focus:ring-2 focus:border-transparent text-base`}
              placeholder="Special Requests (Optional)"
            />
            <FileText className={`absolute left-5 top-4 ${darkMode ? "text-gray-400" : "text-gray-500"}`} size={22} />
          </div>
        </div>
      </div>

      <div className="flex gap-4">
        <button
          type="submit"
          disabled={loading}
          className="flex-1 h-14 bg-gradient-to-r from-red-500 to-coral-500 text-white rounded-2xl
            font-semibold shadow-lg hover:from-red-600 hover:to-coral-600
            transition-all duration-300 flex items-center justify-center gap-3"
        >
          {loading ? (
            <div className="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin" />
          ) : (
            <>
              <CheckCircle size={22} />
              <span>Confirm Reservation</span>
            </>
          )}
        </button>
      </div>

      <div
        className={`${darkMode ? "bg-gray-800/80 border border-gray-700" : "bg-white/80 border border-gray-200"} rounded-2xl p-6 shadow-md backdrop-blur-sm`}
      >
        <div className="flex items-center gap-3 mb-4">
          <Info className="text-primary" size={24} />
          <h3 className={`text-lg font-semibold ${darkMode ? "text-primary/90" : "text-primary"}`}>
            Reservation Policies
          </h3>
        </div>
        <ul className="space-y-3">
          {reservationPolicies.map((rule, index) => (
            <li key={index} className="flex items-start gap-3">
              <Check className="text-primary mt-1 flex-shrink-0" size={18} />
              <span className={darkMode ? "text-gray-300" : "text-gray-700"}>{rule}</span>
            </li>
          ))}
        </ul>
      </div>
    </form>
  )
}
