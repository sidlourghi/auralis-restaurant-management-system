"use client"

// No `animate-pulse` here: every caller already nests this inside an
// `animate-pulse` container, and doubling it compounds the opacity dip.
export const Skeleton = ({ darkMode, className = "" }) => (
  <div className={`rounded-md ${darkMode ? "bg-gray-700" : "bg-gray-200"} ${className}`} />
)

export const FoodCardSkeleton = ({ darkMode }) => (
  <div
    className={`rounded-lg ${darkMode ? "bg-gray-800" : "bg-white"} overflow-hidden shadow-lg flex flex-col animate-pulse`}
  >
    <div
      className={`h-38 ${darkMode ? "bg-gray-700" : "bg-gray-100"}`}
      style={{ aspectRatio: "1/1", maxHeight: "170px" }}
    />
    <div className="p-4 flex-1 flex flex-col">
      <div className="flex justify-between items-start mb-2">
        <Skeleton darkMode={darkMode} className="h-4 w-24" />
        <Skeleton darkMode={darkMode} className="h-4 w-12" />
      </div>
      <Skeleton darkMode={darkMode} className="h-3 w-full mb-2" />
      <Skeleton darkMode={darkMode} className="h-3 w-2/3 mb-4" />
      <Skeleton darkMode={darkMode} className="h-9 w-full" />
    </div>
  </div>
)

export const CategoryCardSkeleton = ({ darkMode }) => (
  <div
    className={`flex flex-col items-center justify-center min-w-[100px] px-4 py-3 rounded-lg mx-2 animate-pulse ${
      darkMode ? "bg-gray-800 border border-gray-700" : "bg-white border border-gray-200"
    }`}
  >
    <Skeleton darkMode={darkMode} className="h-6 w-6 rounded-full mb-2" />
    <Skeleton darkMode={darkMode} className="h-3 w-16 mb-1" />
    <Skeleton darkMode={darkMode} className="h-2 w-10 mb-2" />
    <Skeleton darkMode={darkMode} className="h-6 w-16 rounded" />
  </div>
)

export const OrderRowSkeleton = ({ darkMode }) => (
  <div
    className={`rounded-lg shadow-lg p-4 ${darkMode ? "bg-gray-800" : "bg-white"} border-l-4 border-gray-300 animate-pulse`}
  >
    <div className="flex justify-between items-center mb-3">
      <div>
        <Skeleton darkMode={darkMode} className="h-5 w-32 mb-2" />
        <Skeleton darkMode={darkMode} className="h-3 w-24 mb-2" />
        <Skeleton darkMode={darkMode} className="h-3 w-40" />
      </div>
      <div className="text-right">
        <Skeleton darkMode={darkMode} className="h-5 w-20 mb-2" />
        <Skeleton darkMode={darkMode} className="h-3 w-16 mb-2" />
        <Skeleton darkMode={darkMode} className="h-3 w-24" />
      </div>
    </div>
    <div className="space-y-2">
      <Skeleton darkMode={darkMode} className="h-3 w-full" />
      <Skeleton darkMode={darkMode} className="h-3 w-full" />
    </div>
    <div className="flex justify-between mt-4">
      <Skeleton darkMode={darkMode} className="h-4 w-32" />
      <Skeleton darkMode={darkMode} className="h-8 w-28" />
    </div>
  </div>
)

export const RecentOrderRowSkeleton = ({ darkMode }) => (
  <div className={`rounded-lg p-4 ${darkMode ? "bg-gray-700" : "bg-gray-100"} animate-pulse`}>
    <div className="flex justify-between items-center">
      <div className={`h-5 w-24 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"} mb-2`} />
      <div className={`h-5 w-16 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"}`} />
    </div>
    <div className="flex justify-between items-center mt-2">
      <div className={`h-4 w-32 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"}`} />
      <div className={`h-4 w-20 rounded-md ${darkMode ? "bg-gray-600" : "bg-gray-200"}`} />
    </div>
  </div>
)

export const ReservationRowSkeleton = ({ darkMode, columns = 6 }) => (
  <tr className="animate-pulse">
    {Array.from({ length: columns }).map((_, i) => (
      <td key={i} className="px-6 py-4">
        <Skeleton darkMode={darkMode} className="h-4 w-20" />
      </td>
    ))}
  </tr>
)

export const TableGridSkeleton = ({ darkMode, rows = 3, perRow = 4 }) => (
  <div className="overflow-y-auto max-h-[600px] pr-2">
    {Array.from({ length: rows }).map((_, r) => (
      <div key={r} className="flex justify-center gap-8 mb-8">
        {Array.from({ length: perRow }).map((_, c) => (
          <div
            key={c}
            className={`h-28 w-28 rounded-lg animate-pulse border-2 ${
              darkMode ? "bg-gray-800 border-gray-700" : "bg-gray-100 border-gray-200"
            }`}
          />
        ))}
      </div>
    ))}
  </div>
)
