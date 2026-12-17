"use client"
import type { TableStatus } from "./types"
import { tableCapacities } from "./constants"
import { Users, Lock } from "lucide-react"
import { TableGridSkeleton } from "../app/Skeleton"

interface TableLayoutProps {
  darkMode: boolean
  isLoadingTables: boolean
  filteredTables: Array<{
    number: number
    x: number
    y: number
    width: number
    height: number
  }>
  tableStatusMap: TableStatus
  selectedTable: number | null
  onTableSelect: (tableNumber: number) => void
}

export default function TableLayout({
  darkMode,
  isLoadingTables,
  filteredTables,
  tableStatusMap,
  selectedTable,
  onTableSelect,
}: TableLayoutProps) {
  if (isLoadingTables) {
    return (
      <div className="relative w-full bg-gradient-to-b from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 rounded-xl overflow-hidden border border-gray-300 dark:border-gray-700 shadow-xl p-6">
        <TableGridSkeleton darkMode={darkMode} />
      </div>
    )
  }

  const tableRows: Array<Array<(typeof filteredTables)[0]>> = []
  const sortedTables = [...filteredTables].sort((a, b) => a.number - b.number)

  for (let i = 0; i < sortedTables.length; i += 4) {
    tableRows.push(sortedTables.slice(i, i + 4))
  }

  return (
    <div className="relative w-full bg-gradient-to-b from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 rounded-xl overflow-hidden border border-gray-300 dark:border-gray-700 shadow-xl hover:shadow-2xl transition-shadow duration-300 p-6">
      <div className="overflow-y-auto max-h-[600px] pr-2">
        {tableRows.map((row, rowIndex) => (
          <div key={`row-${rowIndex}`} className="flex justify-center gap-8 mb-8">
            {row.map((table) => {
              const status = tableStatusMap[table.number] || "available"
              const isSelected = selectedTable === table.number
              const isSelectable = status === "available"
              const isRound = table.number % 3 === 0
              const tableShape = isRound ? "rounded-full" : "rounded-lg"

              let tableColor = ""
              let textColor = ""
              let borderColor = ""
              let hoverEffect = ""

              if (status === "reserved") {
                tableColor = darkMode ? "bg-red-600" : "bg-red-500"
                textColor = "text-white"
                borderColor = darkMode ? "border-red-700" : "border-red-400"
              } else if (status === "occupied") {
                tableColor = darkMode ? "bg-gray-700" : "bg-gray-700"
                textColor = "text-white"
                borderColor = darkMode ? "border-gray-600" : "border-gray-400"
              } else {
                tableColor = darkMode ? "bg-gray-800" : "bg-white"
                textColor = darkMode ? "text-white" : "text-gray-800"
                borderColor = darkMode ? "border-gray-700" : "border-gray-300"
                hoverEffect = "hover:shadow-lg hover:border-blue-400 dark:hover:border-blue-500 hover:scale-105"
              }

              if (isSelected) {
                tableColor = darkMode ? "bg-blue-900/50" : "bg-blue-100"
                borderColor = "border-blue-500"
                textColor = darkMode ? "text-blue-200" : "text-blue-800"
              }

              return (
                <div
                  key={table.number}
                  onClick={() => isSelectable && onTableSelect(table.number)}
                  className={`h-28 w-28 ${tableShape} flex flex-col items-center justify-center 
                    ${isSelectable ? "cursor-pointer" : "cursor-not-allowed"} 
                    transition-all duration-300 ${tableColor} ${textColor} border-2 ${borderColor} ${hoverEffect}
                    ${isSelected ? "shadow-lg transform scale-105" : ""}
                    group hover:shadow-xl`}
                  style={{
                    boxShadow: isSelected ? "0 0 20px rgba(59, 130, 246, 0.5)" : "",
                  }}
                >
                  <div
                    className="absolute invisible group-hover:visible pointer-events-none bg-black/90 text-white p-3 rounded-lg -top-20 
                    left-1/2 transform -translate-x-1/2 w-48 z-10 text-sm"
                  >
                    <div className="font-semibold mb-1">Table {table.number}</div>
                    <div>Capacity: {tableCapacities[table.number] || 2} guests</div>
                    <div>Status: {status.charAt(0).toUpperCase() + status.slice(1)}</div>
                  </div>

                  <div className={`text-lg font-bold ${isRound ? "mb-0" : "mb-1"}`}>T-{table.number}</div>
                  {status === "available" && (
                    <div className="text-sm flex items-center">
                      <Users size={16} className="mr-1" />
                      <span>{tableCapacities[table.number] || 2}</span>
                    </div>
                  )}
                  {(status === "reserved" || status === "occupied") && (
                    <div className="text-xs flex items-center">
                      {status === "occupied" && <Lock size={14} className="mr-1" />}
                      {status === "occupied" ? "In use" : "Reserved"}
                    </div>
                  )}
                </div>
              )
            })}
          </div>
        ))}
      </div>
    </div>
  )
}
