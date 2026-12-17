"use client"

import type React from "react"
import { useState, useEffect } from "react"
import { ArrowLeft, Mail, Phone, AlertCircle } from "lucide-react"

import type { TableStatus, FormData, ReservationRecord } from "./reservation/types"
import { validateForm, formatCurrentDate } from "./reservation/utils"

import TableSelection from "./reservation/TableSelection"
import ReservationForm from "./reservation/ReservationForm"
import Dashboard from "./reservation/Dashboard"

interface ReservationPageProps {
  darkMode: boolean
  onBack: () => void
}

export default function ReservationPage({ darkMode, onBack }: ReservationPageProps) {
  const [activeTab, setActiveTab] = useState<"email" | "phone">("email")
  const [currentView, setCurrentView] = useState<"dashboard" | "reservation" | "tables">("dashboard")
  const [loading, setLoading] = useState(false)
  const [selectedTable, setSelectedTable] = useState<number | null>(null)
  const [tableStatusMap, setTableStatusMap] = useState<TableStatus>({})
  const [upcomingReservations, setUpcomingReservations] = useState<ReservationRecord[]>([])
  const [isLoadingTables, setIsLoadingTables] = useState(true)
  const [isLoadingReservations, setIsLoadingReservations] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [successMessage, setSuccessMessage] = useState<string | null>(null)
  const [filteredTables, setFilteredTables] = useState<any[]>([])
  const [showCancelConfirm, setShowCancelConfirm] = useState(false)
  const [reservationToCancel, setReservationToCancel] = useState<string | null>(null)

  const [formData, setFormData] = useState<FormData>({
    name: "",
    email: "",
    tableNumber: "",
    guests: "",
    date: "",
    time: "",
    specialRequests: "",
  })

  const [errors, setErrors] = useState<Partial<FormData>>({})
  const [filterStatus, setFilterStatus] = useState<"all" | "available" | "reserved" | "occupied">("all")
  const [dynamicTables, setDynamicTables] = useState([])

  useEffect(() => {
    fetchTableStatus()
    fetchReservations()
    fetchTablesFromDatabase()
  }, [])

  const fetchTablesFromDatabase = async () => {
    setIsLoadingTables(true)
    setError(null)
    try {
      const response = await fetch("/api/tables/all")
      if (response.ok) {
        const data = await response.json()
        if (data.success) {
          setFilteredTables(data.tables)
        } else {
          throw new Error(data.message || "Failed to fetch tables")
        }
      } else {
        throw new Error("Failed to fetch tables")
      }
    } catch (error) {
      setError(
        "Database connection not available. Using sample data instead. Please set up DB_HOST, DB_USER, DB_PASSWORD, and DB_NAME environment variables.",
      )
    } finally {
      setIsLoadingTables(false)
    }
  }

  const fetchTableStatus = async () => {
    setIsLoadingTables(true)
    setError(null)
    try {
      const response = await fetch("/api/tables")
      if (response.ok) {
        const data = await response.json()
        if (data.success) {
          setTableStatusMap(data.tableStatus)
        } else {
          throw new Error(data.message || "Failed to fetch table status")
        }
      } else {
        throw new Error("Failed to fetch table status")
      }
    } catch (error) {
      setError(
        "Database connection not available. Using sample data instead. Please set up DB_HOST, DB_USER, DB_PASSWORD, and DB_NAME environment variables.",
      )

      setTableStatusMap({
        1: "available",
        2: "reserved",
        3: "available",
        4: "reserved",
        5: "reserved",
        6: "available",
        7: "reserved",
        8: "available",
        9: "available",
        10: "occupied",
        11: "available",
        12: "available",
        13: "available",
        14: "available",
        15: "available",
        16: "available",
        17: "available",
        18: "available",
        19: "available",
        20: "available",
        21: "available",
        22: "reserved",
        23: "reserved",
        24: "available",
        25: "available",
        26: "reserved",
      })
    } finally {
      setIsLoadingTables(false)
    }
  }

  const fetchReservations = async (fetchAll = false) => {
    setIsLoadingReservations(true)
    try {
      const response = await fetch(`/api/reservations${fetchAll ? "?all=true" : ""}`)

      if (!response.ok) {
        throw new Error(`Failed to fetch reservations: ${response.status}`)
      }

      const data = await response.json()

      if (data.success) {
        setUpcomingReservations(data.reservations)
      } else {
        throw new Error(data.message || "Failed to fetch reservations")
      }
    } catch (error) {
      setError(
        "Database connection not available. Using sample data instead. Please set up DB_HOST, DB_USER, DB_PASSWORD, and DB_NAME environment variables.",
      )

      setUpcomingReservations([
        { id: "RES-1001", name: "ww", date: "2025-04-02", time: "19:00", guests: 4, tableNumber: 5 },
        { id: "RES-1002", name: "wwe", date: "2025-04-03", time: "20:30", guests: 2, tableNumber: 11 },
        { id: "RES-1003", name: "wwwee", date: "2025-04-04", time: "18:00", guests: 6, tableNumber: 12 },
      ])
    } finally {
      setIsLoadingReservations(false)
    }
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()

    const { errors: validationErrors, isValid } = validateForm(formData)
    setErrors(validationErrors)

    if (!isValid) return

    setLoading(true)
    setError(null)
    setSuccessMessage(null)

    try {
      const response = await fetch("/api/reservations", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(formData),
      })

      const data = await response.json()

      if (!response.ok) {
        if (data.error?.includes("Table capacity exceeded")) {
          setError("The number of guests exceeds the table's capacity. Please select a larger table.")
        } else if (data.error?.includes("Table is not available")) {
          setError("This table is no longer available. Please select another table.")
        } else if (data.error?.includes("Table not found")) {
          setError("The selected table could not be found. Please try again.")
        } else {
          setError(data.message || data.error || "Failed to create reservation. Please try again.")
        }
        return
      }

      setTableStatusMap((prev) => ({
        ...prev,
        [Number(formData.tableNumber)]: "reserved",
      }))

      setSuccessMessage("Reservation created successfully!")

      setFormData({
        name: "",
        email: "",
        tableNumber: "",
        guests: "",
        date: "",
        time: "",
        specialRequests: "",
      })

      fetchReservations()

      setTimeout(() => {
        setCurrentView("dashboard")
        setSuccessMessage(null)
      }, 2000)
    } catch (error: any) {
      setError("Something went wrong. Please try again later.")
    } finally {
      setLoading(false)
    }
  }

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
    if (errors[name as keyof FormData]) {
      setErrors((prev) => ({ ...prev, [name]: "" }))
    }
  }

  const handleDateSelect = () => {
    const { formattedDate, displayDate } = formatCurrentDate()
    setFormData((prev) => ({
      ...prev,
      date: formattedDate,
      displayDate: displayDate,
    }))
  }

  const handleTimeSelect = (time: string) => {
    setFormData((prev) => ({
      ...prev,
      time: time,
    }))
  }

  const handleTableSelect = (tableNumber: number) => {
    if (tableStatusMap[tableNumber] === "reserved") {
      return
    }

    setSelectedTable(tableNumber)
    setFormData((prev) => ({
      ...prev,
      tableNumber: tableNumber.toString(),
    }))
    setCurrentView("reservation")
  }

  const handleCancelReservation = async (reservationId: string) => {
    setReservationToCancel(reservationId)
    setShowCancelConfirm(true)
  }

  const confirmCancelReservation = async () => {
    if (!reservationToCancel) return

    const reservation = upcomingReservations.find((res) => res.id === reservationToCancel)
    if (!reservation) {
      setShowCancelConfirm(false)
      setReservationToCancel(null)
      return
    }

    const previousTableStatus = tableStatusMap[reservation.tableNumber]

    // Optimistic update: reflect the cancellation immediately, roll back on failure.
    setUpcomingReservations((prev) => prev.filter((res) => res.id !== reservationToCancel))
    setTableStatusMap((prev) => ({
      ...prev,
      [reservation.tableNumber]: "available",
    }))
    setError(null)
    setSuccessMessage("Reservation cancelled successfully")
    setShowCancelConfirm(false)
    setReservationToCancel(null)
    setLoading(true)

    try {
      const response = await fetch(`/api/reservations/${reservationToCancel}`, {
        method: "DELETE",
      })

      const data = await response.json()

      if (!response.ok || !data.success) {
        throw new Error(data.error || "Failed to cancel reservation")
      }

      setTimeout(() => setSuccessMessage(null), 3000)
    } catch (error) {
      // Merge the reservation back in rather than restoring a stale snapshot,
      // so a refresh that completed while this request was in flight isn't discarded.
      setUpcomingReservations((prev) =>
        prev.some((res) => res.id === reservation.id) ? prev : [...prev, reservation],
      )
      setTableStatusMap((prev) =>
        prev[reservation.tableNumber] === "available"
          ? { ...prev, [reservation.tableNumber]: previousTableStatus }
          : prev,
      )
      setSuccessMessage(null)
      setError("Failed to cancel reservation. Please try again.")
      setTimeout(() => setError(null), 3000)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className={darkMode ? "bg-gray-900" : "bg-gray-100"}>
      <div className={`space-y-6 ${darkMode ? "bg-gray-900" : "bg-gray-100"}`}>
        <div className="max-w-7xl mx-auto px-4 py-4">
          <div className="flex items-center">
            <button
              onClick={currentView === "tables" ? () => setCurrentView("dashboard") : onBack}
              className={`flex items-center ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-600 hover:text-black"} transition-colors`}
            >
              <ArrowLeft size={20} />
              <span className="ml-2 text-sm">Back</span>
            </button>
            <h1 className={`text-xl font-bold ml-4 ${darkMode ? "text-white" : "text-gray-800"}`}>
              {currentView === "dashboard"
                ? "Table Management"
                : currentView === "tables"
                  ? "Select Table"
                  : "New Reservation"}
            </h1>
          </div>
        </div>
      </div>

      {currentView === "reservation" && (
        <div className="flex justify-center mb-6">
          <div className="inline-flex rounded-md shadow-sm">
            <button
              onClick={() => setActiveTab("email")}
              className={`flex items-center gap-2 px-5 py-2 text-sm font-medium transition-all
                    ${
                      activeTab === "email"
                        ? "bg-coral-500 text-white rounded-l-md"
                        : darkMode
                          ? "bg-gray-700 text-gray-300 hover:text-white rounded-l-md"
                          : "bg-white text-gray-700 hover:text-gray-900 border border-gray-200 rounded-l-md"
                    }`}
            >
              <Mail size={16} />
              Email Reservation
            </button>
            <button
              onClick={() => setActiveTab("phone")}
              className={`flex items-center gap-2 px-5 py-2 text-sm font-medium transition-all
                    ${
                      activeTab === "phone"
                        ? "bg-coral-500 text-white rounded-r-md"
                        : darkMode
                          ? "bg-gray-700 text-gray-300 hover:text-white rounded-r-md"
                          : "bg-white text-gray-700 hover:text-gray-900 border border-gray-200 rounded-r-md"
                    }`}
            >
              <Phone size={16} />
              Phone Reservation
            </button>
          </div>
        </div>
      )}

      {currentView === "dashboard" ? (
        <Dashboard
          darkMode={darkMode}
          error={error}
          successMessage={successMessage}
          isLoadingReservations={isLoadingReservations}
          upcomingReservations={upcomingReservations}
          onMakeReservation={() => setCurrentView("reservation")}
          onViewTables={() => setCurrentView("tables")}
          onSelectTime={(time) => {
            handleTimeSelect(time)
            setCurrentView("reservation")
          }}
          onRefreshReservations={(fetchAll = false) => fetchReservations(fetchAll)}
          onCancelReservation={handleCancelReservation}
          cancelling={loading}
        />
      ) : currentView === "tables" ? (
        <TableSelection
          darkMode={darkMode}
          isLoadingTables={isLoadingTables}
          tableStatusMap={tableStatusMap}
          selectedTable={selectedTable}
          error={error}
          onTableSelect={handleTableSelect}
          onBackToDashboard={() => setCurrentView("dashboard")}
          onContinueToReservation={() => setCurrentView("reservation")}
          onRefreshTables={fetchTableStatus}
          filteredTables={filteredTables}
        />
      ) : (
        <div className="container mx-auto px-4 py-8">
          <ReservationForm
            darkMode={darkMode}
            activeTab={activeTab}
            formData={formData}
            errors={errors}
            loading={loading}
            error={error}
            successMessage={successMessage}
            onInputChange={handleInputChange}
            onDateSelect={handleDateSelect}
            onTimeSelect={handleTimeSelect}
            onSubmit={handleSubmit}
            onBackToTables={() => setCurrentView("tables")}
          />
        </div>
      )}

      {showCancelConfirm && (
        <div className="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-[1000]">
          <div className={`w-full max-w-md rounded-lg shadow-lg ${darkMode ? "bg-gray-800" : "bg-white"} p-6`}>
            <div className="flex items-center mb-4 text-red-500">
              <AlertCircle size={24} className="mr-2" />
              <h3 className="text-lg font-semibold">Cancel Reservation</h3>
            </div>

            <p className={`mb-6 ${darkMode ? "text-gray-300" : "text-gray-600"}`}>
              Are you sure you want to cancel this reservation? This action cannot be undone
            </p>

            <div className="flex justify-end space-x-3">
              <button
                onClick={() => setShowCancelConfirm(false)}
                className={`px-4 py-2 rounded ${
                  darkMode ? "bg-gray-700 text-white hover:bg-gray-600" : "bg-gray-200 text-gray-800 hover:bg-gray-300"
                }`}
              >
                No, Keep It
              </button>
              <button
                onClick={confirmCancelReservation}
                className="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
                disabled={loading}
              >
                {loading ? "Cancelling..." : "Yes, Cancel"}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
