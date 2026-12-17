"use client"
import type { ReservationRecord } from "./types"
import { availableTimeSlots } from "./constants"
import {
  AlertCircle,
  CheckCircle,
  CalendarClock,
  TableIcon,
  Clock,
  ChevronRight,
  BookOpen,
  RefreshCw,
  Utensils,
  Database,
} from "lucide-react"
import { useState } from "react"
import { ReservationRowSkeleton } from "../app/Skeleton"

interface DashboardProps {
  darkMode: boolean
  error: string | null
  successMessage: string | null
  isLoadingReservations: boolean
  upcomingReservations: ReservationRecord[]
  onMakeReservation: () => void
  onViewTables: () => void
  onSelectTime: (time: string) => void
  onRefreshReservations: (all: boolean) => void
  onCancelReservation: (id: string) => void
  cancelling?: boolean
}

export default function Dashboard({
  darkMode,
  error,
  successMessage,
  isLoadingReservations,
  upcomingReservations,
  onMakeReservation,
  onViewTables,
  onSelectTime,
  onRefreshReservations,
  onCancelReservation,
  cancelling = false,
}: DashboardProps) {
  const [showingAllReservations, setShowingAllReservations] = useState(false)
  const [showDbInfo, setShowDbInfo] = useState(false)

  const handleSeeAllReservations = async () => {
    try {
      const response = await fetch("/api/reservations?all=true")
      if (!response.ok) {
        throw new Error(`Failed to fetch all reservations: ${response.status}`)
      }

      const data = await response.json()
      if (data.success) {
      
        onRefreshReservations(true)
        setShowingAllReservations(true)
      }
    } catch (error) {
      console.error("Error fetching all reservations:", error)
    }
  }

  const testDbConnection = async () => {
    try {
      const response = await fetch("/api/test-db-connection")
      const data = await response.json()
      setShowDbInfo(true)
      return data
    } catch (error) {
      console.error("Error testing database connection:", error)
      return { success: false, error: String(error) }
    }
  }

  return (
    <div className="container mx-auto px-4 py-6">
      {error && error.includes("Database connection not available") && (
        <div className="mb-6 p-4 bg-yellow-100 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 rounded-lg text-yellow-700 dark:text-yellow-300">
          <div className="flex items-center mb-2">
            <AlertCircle className="mr-2 flex-shrink-0" size={20} />
            <span className="font-semibold">Database Connection Required</span>
          </div>
          <p className="ml-6">To use real data, please set up the following environment variables:</p>
          <ul className="ml-10 mt-2 list-disc space-y-1">
            <li>DB_HOST</li>
            <li>DB_USER</li>
            <li>DB_PASSWORD</li>
            <li>DB_NAME</li>
          </ul>
          <p className="ml-6 mt-2">Sample data is being used for demonstration purposes.</p>

          <div className="mt-4 ml-6">
            <button
              onClick={async () => {
                const result = await testDbConnection()
                console.log("DB connection test result:", result)
              }}
              className={`px-4 py-2 rounded-md flex items-center gap-2 ${
                darkMode ? "bg-blue-600 hover:bg-blue-700 text-white" : "bg-blue-500 hover:bg-blue-600 text-white"
              }`}
            >
              <Database size={16} />
              <span>Test Database Connection</span>
            </button>
          </div>

          {showDbInfo && (
            <div className="mt-4 ml-6 p-3 bg-gray-100 dark:bg-gray-800 rounded-md">
              <p className="font-mono text-sm">Check the browser console for connection details</p>
            </div>
          )}
        </div>
      )}

      {error && !error.includes("Database connection not available") && (
        <div className="mb-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 flex items-center">
          <AlertCircle className="mr-2 flex-shrink-0" size={20} />
          <span>{error}</span>
        </div>
      )}

      {successMessage && (
        <div className="mb-6 p-4 bg-green-100 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg text-green-700 dark:text-green-300 flex items-center">
          <CheckCircle className="mr-2 flex-shrink-0" size={20} />
          <span>{successMessage}</span>
        </div>
      )}

     
      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div
          className={`rounded-xl shadow-lg overflow-hidden ${
            darkMode ? "bg-gray-800 border border-gray-700" : "bg-white"
          }`}
        >
          <div className="p-6">
            <div className="flex items-center justify-between mb-4">
              <h3 className={`text-xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>Quick Reservation</h3>
              <CalendarClock className="text-primary" size={24} />
            </div>
            <p className={`mb-6 ${darkMode ? "text-gray-300" : "text-gray-600"}`}>Book a table in just a few steps</p>
            <button
              onClick={onMakeReservation}
              className="w-full py-4 px-4 bg-primary text-white rounded-xl text-lg font-medium hover:bg-primary-dark transition-colors flex items-center justify-center gap-2"
            >
              <span>Make a Reservation</span>
              <ChevronRight size={20} />
            </button>
          </div>
        </div>


        <div
          className={`rounded-xl shadow-lg overflow-hidden ${
            darkMode ? "bg-gray-800 border border-gray-700" : "bg-white"
          }`}
        >
          <div className="p-6">
            <div className="flex items-center justify-between mb-4">
              <h3 className={`text-xl font-bold ${darkMode ? "text-gray-100" : "text-gray-800"}`}>Table Layout</h3>
              <TableIcon className="text-secondary" size={24} />
            </div>
            <p className={`mb-6 ${darkMode ? "text-gray-300" : "text-gray-600"}`}>
              View restaurant layout and select a table
            </p>
            <button
              onClick={onViewTables}
              className="w-full py-4 px-4 bg-[#facc15] text-white rounded-xl text-lg font-medium hover:bg-[#f1b700] transition-colors flex items-center justify-center gap-2"
            >
              <span>View Tables</span>
              <ChevronRight size={20} />
            </button>
          </div>
        </div>
      </div>



      <div
        className={`mt-8 rounded-xl shadow-lg overflow-hidden ${
          darkMode ? "bg-gray-800 border border-gray-700" : "bg-white"
        }`}
      >
        <div className="p-6">
          <div className="flex items-center justify-between mb-6">
            <h3 className={`text-xl font-bold ${darkMode ? "text-gray-100" : "text-gray-800"}`}>
              Today's Available Times
            </h3>
            <Clock className="text-tertiary" size={24} />
          </div>

          <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            {availableTimeSlots.map((time) => (
              <button key={time} onClick={() => onSelectTime(time)} className="time-slot">
                {time}
              </button>
            ))}
          </div>
        </div>
      </div>


      <div
        className={`mt-8 rounded-xl shadow-lg overflow-hidden ${
          darkMode ? "bg-gray-800 border border-gray-700" : "bg-white"
        }`}
      >
        <div className="p-6">
          <div className="flex items-center justify-between mb-6">
            <h3 className={`text-xl font-bold ${darkMode ? "text-gray-100" : "text-gray-800"}`}>
              Upcoming Reservations
            </h3>
            <div className="flex items-center gap-2">
              <BookOpen className="text-tertiary" size={24} />
              <button
                onClick={() => onRefreshReservations(false)}
                className={`p-2 rounded-full ${
                  darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-100 hover:bg-gray-200"
                }`}
              >
                <RefreshCw size={18} className={darkMode ? "text-gray-300" : "text-gray-600"} />
              </button>
            </div>
          </div>

          <div className="overflow-x-auto">
              <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead>
                  <tr>
                    <th
                      scope="col"
                      className={`px-6 py-3 text-left text-sm font-medium ${
                        darkMode ? "text-gray-400" : "text-gray-500"
                      } uppercase tracking-wider`}
                    >
                      Reservation ID
                    </th>
                    <th
                      scope="col"
                      className={`px-6 py-3 text-left text-sm font-medium ${
                        darkMode ? "text-gray-400" : "text-gray-500"
                      } uppercase tracking-wider`}
                    >
                      Name
                    </th>
                    <th
                      scope="col"
                      className={`px-6 py-3 text-left text-sm font-medium ${
                        darkMode ? "text-gray-400" : "text-gray-500"
                      } uppercase tracking-wider`}
                    >
                      Date & Time
                    </th>
                    <th
                      scope="col"
                      className={`px-6 py-3 text-left text-sm font-medium ${
                        darkMode ? "text-gray-400" : "text-gray-500"
                      } uppercase tracking-wider`}
                    >
                      Guests
                    </th>
                    <th
                      scope="col"
                      className={`px-6 py-3 text-left text-sm font-medium ${
                        darkMode ? "text-gray-400" : "text-gray-500"
                      } uppercase tracking-wider`}
                    >
                      Table
                    </th>
                    <th
                      scope="col"
                      className={`px-6 py-3 text-left text-sm font-medium ${
                        darkMode ? "text-gray-400" : "text-gray-500"
                      } uppercase tracking-wider`}
                    >
                      Actions
                    </th>
                  </tr>
                </thead>
                <tbody className={`divide-y ${darkMode ? "divide-gray-700" : "divide-gray-200"}`}>
                  {isLoadingReservations ? (
                    [1, 2, 3].map((i) => <ReservationRowSkeleton key={i} darkMode={darkMode} columns={6} />)
                  ) : upcomingReservations.length === 0 ? (
                    <tr>
                      <td
                        colSpan={6}
                        className={`px-6 py-8 text-center ${darkMode ? "text-gray-400" : "text-gray-500"}`}
                      >
                        No upcoming reservations
                      </td>
                    </tr>
                  ) : (
                    upcomingReservations.map((reservation) => (
                      <tr key={reservation.id}>
                        <td
                          className={`px-6 py-4 whitespace-nowrap text-sm ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          }`}
                        >
                          {reservation.id}
                        </td>
                        <td
                          className={`px-6 py-4 whitespace-nowrap text-sm ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          }`}
                        >
                          {reservation.name}
                        </td>
                        <td
                          className={`px-6 py-4 whitespace-nowrap text-sm ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          }`}
                        >
                          {reservation.date} at {reservation.time}
                        </td>
                        <td
                          className={`px-6 py-4 whitespace-nowrap text-sm ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          }`}
                        >
                          {reservation.guests}
                        </td>
                        <td
                          className={`px-6 py-4 whitespace-nowrap text-sm ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          }`}
                        >
                          Table {reservation.tableNumber}
                        </td>
                        <td
                          className={`px-6 py-4 whitespace-nowrap text-sm ${
                            darkMode ? "text-gray-300" : "text-gray-500"
                          }`}
                        >
                          <button
                            onClick={() => onCancelReservation(reservation.id)}
                            disabled={cancelling}
                            className={`px-3 py-1 text-sm rounded-md text-white transition-colors ${
                              cancelling
                                ? "bg-gray-400 cursor-not-allowed"
                                : darkMode
                                  ? "bg-red-600 hover:bg-red-700"
                                  : "bg-red-500 hover:bg-red-600"
                            }`}
                          >
                            Cancel
                          </button>
                        </td>
                      </tr>
                    ))
                  )}
                </tbody>
              </table>

             
              <div className="flex justify-center mt-4">
                {!showingAllReservations && upcomingReservations.length >= 10 ? (
                  <button
                    onClick={handleSeeAllReservations}
                    className={`px-4 py-2 rounded-lg ${
                      darkMode
                        ? "bg-gray-700 text-white hover:bg-gray-600"
                        : "bg-gray-100 text-gray-700 hover:bg-gray-200"
                    } transition-colors`}
                  >
                    See All Reservations
                  </button>
                ) : showingAllReservations ? (
                  <button
                    onClick={() => {
                      onRefreshReservations(false)
                      setShowingAllReservations(false)
                    }}
                    className={`px-4 py-2 rounded-lg ${
                      darkMode
                        ? "bg-gray-700 text-white hover:bg-gray-600"
                        : "bg-gray-100 text-gray-700 hover:bg-gray-200"
                    } transition-colors`}
                  >
                    Show Less
                  </button>
                ) : null}
              </div>
            </div>
        </div>
      </div>

    
      <div
        className={`mt-8 rounded-xl shadow-lg overflow-hidden ${
          darkMode ? "bg-gray-800 border border-gray-700" : "bg-white"
        }`}
      >
        <div className="p-6">
          <div className="flex items-center justify-between mb-6">
            <h3 className={`text-xl font-bold ${darkMode ? "text-gray-200" : "text-gray-700"}`}>
              Restaurant Information
            </h3>
            <Utensils className="text-secondary" size={24} />
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
  
            <div>
              <h4 className={`font-semibold mb-2 ${darkMode ? "text-gray-200" : "text-gray-700"}`}>
                Reservation Policy
              </h4>
              <ul className={`space-y-1 ${darkMode ? "text-gray-300" : "text-gray-600"}`}>
                <li>Reservations are held for 15 minutes</li>
                <li>For parties larger than 12, contact manager</li>
                <li>Cancellations require 2 hours notice</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
