"use client"

import { useState } from "react"
import { ArrowLeft, Bell, Check, Globe, LogOut, Moon, Printer, Save, Database } from "lucide-react"

interface SettingsPageProps {
  darkMode: boolean
  setDarkMode: (value: boolean) => void
  onBack: () => void
  notificationsEnabled?: boolean
  setNotificationsEnabled?: (enabled: boolean) => void
}

export default function SettingsPage({
  darkMode,
  setDarkMode,
  onBack,
  notificationsEnabled = true,
  setNotificationsEnabled = () => {},
}: SettingsPageProps) {
  const [printerName, setPrinterName] = useState("Star TSP100")
  const [language, setLanguage] = useState("English")
  const [receiptFooter, setReceiptFooter] = useState("Thank you for your order!")
  const [showSaveMessage, setShowSaveMessage] = useState(false)
  const [backupFrequency, setBackupFrequency] = useState("daily")

  const handleSave = () => {

    setShowSaveMessage(true)
    setTimeout(() => setShowSaveMessage(false), 3000)
  }

  return (
    <div className="p-6">
      <div className="flex items-center mb-6">
        <button
          onClick={onBack}
          className={`mr-4 flex items-center ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-600 hover:text-black"}`}
        >
          <ArrowLeft size={24} />
          <span className="ml-1">Back</span>
        </button>
        <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>Settings</h1>
      </div>

      {showSaveMessage && (
        <div className="mb-4 p-3 bg-green-100 border border-green-200 text-green-700 rounded-md flex items-center">
          <Check size={18} className="mr-2 flex-shrink-0" />
          <span>Settings saved successfully!</span>
        </div>
      )}

      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div className={`rounded-lg shadow ${darkMode ? "bg-gray-800" : "bg-white"}`}>
          <div className="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 className={`text-lg font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Appearance</h2>
          </div>
          <div className="p-4 space-y-4">
            <div className="flex items-center justify-between">
              <div className="flex items-center">
                <Moon size={20} className={`mr-3 ${darkMode ? "text-blue-400" : "text-gray-500"}`} />
                <span className={darkMode ? "text-white" : "text-gray-800"}>Dark Mode</span>
              </div>
              <label className="relative inline-flex items-center cursor-pointer">
                <input
                  type="checkbox"
                  checked={darkMode}
                  onChange={() => setDarkMode(!darkMode)}
                  className="sr-only peer"
                />
                <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
              </label>
            </div>

            <div className="flex items-center justify-between">
              <div className="flex items-center">
                <Globe size={20} className={`mr-3 ${darkMode ? "text-blue-400" : "text-gray-500"}`} />
                <span className={darkMode ? "text-white" : "text-gray-800"}>Language</span>
              </div>
              <select
                value={language}
                onChange={(e) => setLanguage(e.target.value)}
                className={`rounded-md border ${darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-900"} px-3 py-1`}
              >
                <option value="English">English</option>
                <option value="Spanish">Spanish</option>
                <option value="French">French</option>
                <option value="German">German</option>
                <option value="Arabic">Arabic</option>
              </select>
            </div>
          </div>
        </div>
        <div className={`rounded-lg shadow ${darkMode ? "bg-gray-800" : "bg-white"}`}>
          <div className="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 className={`text-lg font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Notifications</h2>
          </div>
          <div className="p-4 space-y-4">
            <div className="flex items-center justify-between">
              <div className="flex items-center">
                <Bell size={20} className={`mr-3 ${darkMode ? "text-blue-400" : "text-gray-500"}`} />
                <span className={darkMode ? "text-white" : "text-gray-800"}>Enable Notifications</span>
              </div>
              <label className="relative inline-flex items-center cursor-pointer">
                <input
                  type="checkbox"
                  checked={notificationsEnabled}
                  onChange={() => setNotificationsEnabled(!notificationsEnabled)}
                  className="sr-only peer"
                />
                <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
              </label>
            </div>
          </div>
        </div>
        <div className={`rounded-lg shadow ${darkMode ? "bg-gray-800" : "bg-white"}`}>
          <div className="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 className={`text-lg font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Printer Settings</h2>
          </div>
          <div className="p-4 space-y-4">
            <div className="flex items-center justify-between">
              <div className="flex items-center">
                <Printer size={20} className={`mr-3 ${darkMode ? "text-blue-400" : "text-gray-500"}`} />
                <span className={darkMode ? "text-white" : "text-gray-800"}>Default Printer</span>
              </div>
              <select
                value={printerName}
                onChange={(e) => setPrinterName(e.target.value)}
                className={`rounded-md border ${darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-900"} px-3 py-1`}
              >
                <option value="Star TSP100">Star TSP100</option>
                <option value="Epson TM-T88">Epson TM-T88</option>
                <option value="HP LaserJet">HP LaserJet</option>
              </select>
            </div>

            <div>
              <label className={`block mb-2 text-sm font-medium ${darkMode ? "text-white" : "text-gray-800"}`}>
                Receipt Footer Text
              </label>
              <textarea
                value={receiptFooter}
                onChange={(e) => setReceiptFooter(e.target.value)}
                rows={2}
                className={`w-full rounded-md border ${darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-900"} px-3 py-2`}
              />
            </div>
          </div>
        </div>

        <div className={`rounded-lg shadow ${darkMode ? "bg-gray-800" : "bg-white"}`}>
          <div className="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 className={`text-lg font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Data & Security</h2>
          </div>
          <div className="p-4 space-y-4">
            <div className="flex items-center justify-between">
              <div className="flex items-center">
                <Database size={20} className={`mr-3 ${darkMode ? "text-blue-400" : "text-gray-500"}`} />
                <span className={darkMode ? "text-white" : "text-gray-800"}>Backup Frequency</span>
              </div>
              <select
                value={backupFrequency}
                onChange={(e) => setBackupFrequency(e.target.value)}
                className={`rounded-md border ${darkMode ? "bg-gray-700 border-gray-600 text-white" : "bg-white border-gray-300 text-gray-900"} px-3 py-1`}
              >
                <option value="hourly">Hourly</option>
                <option value="daily">Daily</option>
                <option value="weekly">Weekly</option>
                <option value="manual">Manual Only</option>
              </select>
            </div>

            <button className={`w-full py-2 px-4 mt-2 rounded-md bg-amber-500 hover:bg-amber-600 text-white`}>
              Backup Data Now
            </button>
          </div>
        </div>

    
        <div className={`rounded-lg shadow ${darkMode ? "bg-gray-800" : "bg-white"} md:col-span-2`}>
          <div className="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 className={`text-lg font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Account</h2>
          </div>
          <div className="p-4">
            <div className="flex items-center justify-between cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700 p-3 rounded-md">
              <div className="flex items-center">
                <LogOut size={20} className={`mr-3 ${darkMode ? "text-red-500" : "text-red-500"}`} />
                <span className={`${darkMode ? "text-red-400" : "text-red-500"}`}>Logout</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div className="mt-6 flex justify-end">
        <button
          onClick={handleSave}
          className="py-2 px-4 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200 flex items-center"
        >
          <Save size={18} className="mr-2" />
          Save Settings
        </button>
      </div>
    </div>
  )
}
