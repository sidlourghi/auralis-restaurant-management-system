"use client"

import { useState } from "react"
import type { TableStatus } from "./types"
import { floors, tables, tableCapacities } from "./constants"
import { Filter, RefreshCw, ChevronRight, Users } from "lucide-react"
import TableLayout from "./TableLayout"

interface TableSelectionProps {
  darkMode: boolean
  isLoadingTables: boolean
  tableStatusMap: TableStatus
  selectedTable: number | null
  error: string | null
  onTableSelect: (tableNumber: number) => void
  onBackToReservation: () => void
  onContinueToReservation: () => void
  onRefreshTables: () => void
  filteredTables?: any[]
}

export default function TableSelection({
  darkMode,
  isLoadingTables,
  tableStatusMap,
  selectedTable,
  error,
  onTableSelect,
  onBackToReservation,
  onContinueToReservation,
  onRefreshTables,
  filteredTables = [],
}: TableSelectionProps) {
  const [selectedFloor, setSelectedFloor] = useState(0)
  const [filterStatus, setFilterStatus] = useState<"all" | "available" | "reserved" | "occupied">("all")
  const [showFilterMenu, setShowFilterMenu] = useState(false)
  const [capacityFilter, setCapacityFilter] = useState<number | null>(null)
  const [showCapacityMenu, setShowCapacityMenu] = useState(false)

  const getFilteredTables = () => {
    if (!filteredTables || filteredTables.length === 0) {
      return tables[selectedFloor]
    }

    let filtered = filteredTables.filter((table) => {
      const tableFloor =
        table.floor || (table.number <= 16 ? "Ground Floor" : table.number <= 26 ? "1st Floor" : "Rooftop")

      return tableFloor === floors[selectedFloor]
    })

    if (filterStatus !== "all") {
      filtered = filtered.filter((table) => tableStatusMap[table.number] === filterStatus)
    }

    if (capacityFilter) {
      filtered = filtered.filter((table) => (tableCapacities[table.number] || 2) >= capacityFilter)
    }

    filtered.sort((a, b) => a.number - b.number)

    return filtered
  }

  const processedTables = getFilteredTables()

  const uniqueCapacities = Array.from(new Set(Object.values(tableCapacities))).sort((a, b) => a - b)

  return (
    <div className={`space-y-6 ${darkMode ? "bg-gray-900" : "bg-gray-100"}`}>
      <div className="max-w-6xl mx-auto px-4">
        <div className="mb-6">
          <div className="flex gap-2 overflow-x-auto pb-2">
            {floors.map((floor, index) => (
              <button
                key={floor}
                onClick={() => setSelectedFloor(index)}
                className={`
                  px-5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition-all
                  ${
                    selectedFloor === index
                      ? "bg-coral-500 text-white shadow-sm"
                      : darkMode
                        ? "bg-gray-800 text-gray-300 hover:bg-gray-700"
                        : "bg-white text-gray-700 hover:bg-gray-50 border border-gray-200"
                  }
                `}
              >
                {floor}
              </button>
            ))}
          </div>
        </div>

        <div className="flex gap-3 mb-6">
          <div className="relative">
            <button
              onClick={() => {
                setShowFilterMenu(!showFilterMenu)
                setShowCapacityMenu(false)
              }}
              className={`
                px-4 py-2 rounded-md text-sm font-medium flex items-center gap-2
                ${darkMode ? "bg-gray-800 text-white hover:bg-gray-700" : "bg-white text-gray-700 border border-gray-200 hover:bg-gray-50"}
              `}
            >
              <Filter size={16} />
              <span>Status: {filterStatus.charAt(0).toUpperCase() + filterStatus.slice(1)}</span>
            </button>

            {showFilterMenu && (
              <div
                className={`absolute left-0 mt-1 w-48 rounded-md shadow-lg z-10 ${
                  darkMode ? "bg-gray-800" : "bg-white border border-gray-200"
                }`}
              >
                <div className="py-1">
                  {["all", "available", "reserved", "occupied"].map((status) => (
                    <button
                      key={status}
                      onClick={() => {
                        setFilterStatus(status as any)
                        setShowFilterMenu(false)
                      }}
                      className={`block w-full text-left px-4 py-2 text-sm transition-colors ${
                        filterStatus === status
                          ? "bg-coral-500 text-white"
                          : darkMode
                            ? "text-gray-300 hover:bg-gray-700"
                            : "text-gray-700 hover:bg-gray-100"
                      }`}
                    >
                      {status.charAt(0).toUpperCase() + status.slice(1)} Tables
                    </button>
                  ))}
                </div>
              </div>
            )}
          </div>

          <div className="relative">
            <button
              onClick={() => {
                setShowCapacityMenu(!showCapacityMenu)
                setShowFilterMenu(false)
              }}
              className={`
                px-4 py-2 rounded-md text-sm font-medium flex items-center gap-2
                ${darkMode ? "bg-gray-800 text-white hover:bg-gray-700" : "bg-white text-gray-700 border border-gray-200 hover:bg-gray-50"}
              `}
            >
              <Users size={16} />
              <span>Capacity: {capacityFilter || "Any"}</span>
            </button>

            {showCapacityMenu && (
              <div
                className={`absolute left-0 mt-1 w-48 rounded-md shadow-lg z-10 ${
                  darkMode ? "bg-gray-800" : "bg-white border border-gray-200"
                }`}
              >
                <div className="py-1">
                  <button
                    onClick={() => {
                      setCapacityFilter(null)
                      setShowCapacityMenu(false)
                    }}
                    className={`block w-full text-left px-4 py-2 text-sm transition-colors ${
                      !capacityFilter
                        ? "bg-coral-500 text-white"
                        : darkMode
                          ? "text-gray-300 hover:bg-gray-700"
                          : "text-gray-700 hover:bg-gray-100"
                    }`}
                  >
                    Any Capacity
                  </button>
                  {uniqueCapacities.map((capacity) => (
                    <button
                      key={capacity}
                      onClick={() => {
                        setCapacityFilter(capacity)
                        setShowCapacityMenu(false)
                      }}
                      className={`block w-full text-left px-4 py-2 text-sm transition-colors ${
                        capacityFilter === capacity
                          ? "bg-coral-500 text-white"
                          : darkMode
                            ? "text-gray-300 hover:bg-gray-700"
                            : "text-gray-700 hover:bg-gray-100"
                      }`}
                    >
                      {capacity}+ Guests
                    </button>
                  ))}
                </div>
              </div>
            )}
          </div>
        </div>

        <div className="flex items-center justify-center space-x-6 mb-6 bg-white/90 dark:bg-gray-800/90 py-2 px-4 rounded-md shadow-sm">
          <div className="text-sm font-medium">Table Status:</div>
          <div className="flex items-center gap-2">
            <div className="w-3 h-3 bg-white border border-gray-300 dark:bg-gray-800 dark:border-gray-600 rounded-sm"></div>
            <span className="text-xs">Available</span>
          </div>
          <div className="flex items-center gap-2">
            <div className="w-3 h-3 bg-coral-500 rounded-sm"></div>
            <span className="text-xs">Reserved</span>
          </div>
          <div className="flex items-center gap-2">
            <div className="w-3 h-3 bg-gray-700 dark:bg-gray-600 rounded-sm"></div>
            <span className="text-xs">Occupied</span>
          </div>
          <div className="flex items-center gap-2">
            <div className="w-3 h-3 bg-white border border-blue-500 rounded-sm"></div>
            <span className="text-xs">Selected</span>
          </div>
        </div>

        <TableLayout
          darkMode={darkMode}
          isLoadingTables={isLoadingTables}
          filteredTables={processedTables}
          tableStatusMap={tableStatusMap}
          selectedTable={selectedTable}
          onTableSelect={onTableSelect}
        />

        <div className="mt-6 flex justify-between">
          <button
            onClick={onRefreshTables}
            className={`px-4 py-2 rounded-md text-sm font-medium flex items-center gap-2
              ${darkMode ? "bg-blue-600 text-white hover:bg-blue-700" : "bg-blue-500 text-white hover:bg-blue-600"}`}
          >
            <RefreshCw size={16} />
            <span>Refresh Tables</span>
          </button>

          {selectedTable && (
            <button
              onClick={onContinueToReservation}
              className="px-4 py-2 bg-coral-500 text-white rounded-md text-sm font-medium flex items-center gap-2 hover:bg-coral-600"
            >
              <span>Continue with Table {selectedTable}</span>
              <ChevronRight size={16} />
            </button>
          )}
        </div>
        <button onClick={onBackToReservation}>Back</button>
      </div>
    </div>
  )
}
