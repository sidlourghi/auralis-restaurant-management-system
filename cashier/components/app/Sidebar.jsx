"use client"
import { LayoutGrid, Clock, Settings, Info, LogOut, Table, Wallet, BarChart3, Moon, Sun } from "lucide-react"
import { useState } from "react"

const SidebarItem = ({ icon, label, isActive, onClick, badge, disabled = false, collapsed = false }) => {
  return (
    <div
      className={`flex items-center ${collapsed ? "justify-center" : "space-x-3"} p-3 rounded-lg w-full ${
        disabled ? "cursor-default" : "cursor-pointer"
      } transition-colors ${
        isActive
          ? "bg-coral-500 text-white font-medium"
          : disabled
            ? "text-gray-600 dark:text-gray-400"
            : "text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
      }`}
      onClick={disabled ? undefined : onClick}
    >
      <div className={isActive ? "text-white" : ""}>{icon}</div>
      {!collapsed && <span className="flex-1">{label}</span>}
      {!collapsed && badge && (
        <span className="text-[10px] bg-white text-coral-500 px-1.5 py-0.5 rounded-full">{badge}</span>
      )}
    </div>
  )
}

const Sidebar = ({ currentView, setCurrentView, userData, handleLogout, darkMode, setDarkMode }) => {
  const [collapsed, setCollapsed] = useState(false)

  return (
    <div className="flex flex-col h-full relative">
      {/* Logo and brand */}
      <div className={`p-4 border-b border-gray-200 dark:border-gray-700 ${collapsed ? "flex justify-center" : ""}`}>
        {collapsed ? (
          <div className="w-10 h-10 rounded-full bg-coral-500 flex items-center justify-center">
            <span className="font-bold text-xl text-white">A</span>
          </div>
        ) : (
          <div className="space-y-2">
            <div className="font-bold text-xl text-coral-500 tracking-wider">AURALIS</div>
            <div className="flex items-center text-sm text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-3 py-1.5 rounded-md">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                className="h-4 w-4 mr-1.5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                />
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                />
              </svg>
              {userData?.address || "rue amira mokhtar, Jijel"}
            </div>
          </div>
        )}
      </div>

      {/* Main navigation */}
      <div className="p-4">
        <div className="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2 uppercase tracking-wider">MANAGE</div>
        <div className="space-y-1">
          <SidebarItem
            icon={<LayoutGrid size={18} />}
            label="Menus"
            isActive={
              currentView === "categories" ||
              !["dashboard", "reservations", "history", "sales", "wallet", "settings", "about"].includes(currentView)
            }
            onClick={() => setCurrentView("categories")}
            badge={undefined}
            collapsed={collapsed}
          />
          <SidebarItem
            icon={<Table size={18} />}
            label="Reservations"
            isActive={currentView === "reservations"}
            onClick={() => setCurrentView("reservations")}
            collapsed={collapsed}
          />
          <SidebarItem
            icon={<Clock size={18} />}
            label="History"
            isActive={currentView === "history"}
            onClick={() => setCurrentView("history")}
            collapsed={collapsed}
          />
          <SidebarItem
            icon={<BarChart3 size={18} />}
            label="Sales Report"
            isActive={currentView === "sales"}
            onClick={() => setCurrentView("sales")}
            collapsed={collapsed}
          />
          <SidebarItem
            icon={<Wallet size={18} />}
            label="Wallet"
            isActive={currentView === "wallet"}
            onClick={() => setCurrentView("wallet")}
            collapsed={collapsed}
          />
        </div>
      </div>
      <div className="mt-2 px-4">
        <div className="border-t border-gray-200 dark:border-gray-700 pt-4">
          <div className="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2 uppercase tracking-wider">
            APPLICATIONS
          </div>
          <div className="space-y-1">
            <SidebarItem
              icon={<Settings size={18} />}
              label="Settings"
              isActive={currentView === "settings"}
              onClick={() => setCurrentView("settings")}
              collapsed={collapsed}
            />
            <SidebarItem
              icon={<Info size={18} />}
              label="About"
              isActive={currentView === "about"}
              onClick={() => setCurrentView("about")}
              collapsed={collapsed}
            />
            <button
              onClick={handleLogout}
              className="flex items-center space-x-3 w-full p-3 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
            >
              <LogOut size={18} className={darkMode ? "text-gray-400" : "text-gray-500"} />
              <span>Log out</span>
            </button>
          </div>
        </div>
      </div>

      {/* Dark/light mode */}
      <div className="mt-auto p-4 border-t border-gray-200 dark:border-gray-700">
        {collapsed ? (
          <div className="flex flex-col items-center space-y-2">
            <button
              className={`p-2 rounded-md transition-colors ${
                !darkMode ? "bg-white text-gray-800 shadow-sm" : "text-gray-400 hover:text-gray-300"
              }`}
              onClick={() => setDarkMode(false)}
            >
              <Sun size={16} />
            </button>
            <button
              className={`p-2 rounded-md transition-colors ${
                darkMode ? "bg-gray-800 text-white shadow-sm" : "text-gray-600 hover:text-gray-800"
              }`}
              onClick={() => setDarkMode(true)}
            >
              <Moon size={16} />
            </button>
          </div>
        ) : (
          <div className="flex items-center justify-between bg-gray-100 dark:bg-gray-700 rounded-lg p-1">
            <button
              className={`flex items-center justify-center space-x-1 py-2 px-3 rounded-md transition-colors ${
                darkMode ? "text-gray-400 hover:text-gray-300" : "bg-white text-gray-800 shadow-sm"
              }`}
              onClick={() => setDarkMode(false)}
            >
              <Sun size={16} />
              <span className="text-sm font-medium">Light</span>
            </button>
            <button
              className={`flex items-center justify-center space-x-1 py-2 px-3 rounded-md transition-colors ${
                darkMode ? "bg-gray-800 text-white shadow-sm" : "text-gray-600 hover:text-gray-800"
              }`}
              onClick={() => setDarkMode(true)}
            >
              <Moon size={16} />
              <span className="text-sm font-medium">Dark</span>
            </button>
          </div>
        )}
      </div>
    </div>
  )
}

export default Sidebar