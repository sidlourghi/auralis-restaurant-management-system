"use client"

import { ArrowLeft, Bug, Code, Github, Globe, Heart, Info, Star } from "lucide-react"

interface AboutPageProps {
  darkMode: boolean
  onBack: () => void
}

export default function AboutPage({ darkMode, onBack }: AboutPageProps) {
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
        <h1 className={`text-2xl font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>About Auralis POS</h1>
      </div>

      
      <div className={`mb-6 ${darkMode ? "bg-gray-800" : "bg-white"} rounded-lg shadow overflow-hidden`}>
        <div className="p-6 flex flex-col items-center text-center border-b border-gray-200 dark:border-gray-700">
          <div className="w-20 h-20 rounded-full bg-red-500 flex items-center justify-center mb-4">
            <span className="text-white font-bold text-3xl">Z</span>
          </div>
          <h2 className={`text-xl font-bold mb-1 ${darkMode ? "text-white" : "text-gray-800"}`}>Auralis POS</h2>
          <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-700"} mb-3`}>Version 1.2.0</p>
          <div className="flex items-center">
            <Star size={16} className="text-yellow-500" />
            <Star size={16} className="text-yellow-500" />
            <Star size={16} className="text-yellow-500" />
            <Star size={16} className="text-yellow-500" />
            <Star size={16} className="text-yellow-500" />
          </div>
        </div>

        <div className="p-6">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div className={`p-4 rounded-lg ${darkMode ? "bg-gray-700" : "bg-gray-50"}`}>
              <h3 className={`font-medium mb-2 ${darkMode ? "text-white" : "text-gray-800"}`}>System Information</h3>
              <div className="space-y-2">
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>App Version</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-800"}`}>1.2.0</span>
                </div>
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>Database Version</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-1000"}`}>3.4.1</span>
                </div>
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>Last Updated</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-800"}`}>April 25, 2025</span>
                </div>
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>License</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-800"}`}>Commercial</span>
                </div>
              </div>
            </div>

            <div className={`p-4 rounded-lg ${darkMode ? "bg-gray-700" : "bg-gray-50"}`}>
              <h3 className={`font-medium mb-2 ${darkMode ? "text-white" : "text-gray-800"}`}>Device Information</h3>
              <div className="space-y-2">
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>Device ID</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-800"}`}>POS-2024-0042</span>
                </div>
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>Registration Date</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-800"}`}>January 15, 2024</span>
                </div>
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>Subscription</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-800"}`}>Premium</span>
                </div>
                <div className="flex justify-between">
                  <span className={`${darkMode ? "text-gray-400" : "text-gray-500"}`}>Subscription Expires</span>
                  <span className={`${darkMode ? "text-white" : "text-gray-800"}`}>January 15, 2026</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      

    
      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div className={`${darkMode ? "bg-gray-800" : "bg-white"} rounded-lg shadow`}>
          <div className="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 className={`text-lg font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Credits</h2>
          </div>
          <div className="p-4">
            <div className="flex flex-col items-center text-center">
              <p className={`mb-4 ${darkMode ? "text-gray-300" : "text-gray-600"}`}>
                Developed with <Heart size={16} className="inline text-red-500" /> by the Auralis Tech Team
              </p>
              <div className="flex space-x-4">
                <a
                  href="#"
                  className={`p-2 rounded-full ${darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-100 hover:bg-gray-200"}`}
                >
                  <Github size={20} className={darkMode ? "text-white" : "text-gray-800"} />
                </a>
                <a
                  href="#"
                  className={`p-2 rounded-full ${darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-100 hover:bg-gray-200"}`}
                >
                  <Globe size={20} className={darkMode ? "text-white" : "text-gray-800"} />
                </a>
                <a
                  href="#"
                  className={`p-2 rounded-full ${darkMode ? "bg-gray-700 hover:bg-gray-600" : "bg-gray-100 hover:bg-gray-200"}`}
                >
                  <Code size={20} className={darkMode ? "text-white" : "text-gray-800"} />
                </a>
              </div>
            </div>
          </div>
        </div>

        <div className={`${darkMode ? "bg-gray-800" : "bg-white"} rounded-lg shadow`}>
          <div className="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 className={`text-lg font-semibold ${darkMode ? "text-white" : "text-gray-800"}`}>Support</h2>
          </div>
          <div className="p-4">
            <div className="space-y-3">
              <a href="#" className="flex items-center p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
                <Bug size={20} className="mr-3 text-orange-500" />
                <span className={darkMode ? "text-gray-300" : "text-gray-600"}>Report a Bug</span>
              </a>
              <a href="#" className="flex items-center p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
                <Star size={20} className="mr-3 text-yellow-500" />
                <span className={darkMode ? "text-gray-300" : "text-gray-600"}>Rate this App</span>
              </a>
              <a href="#" className="flex items-center p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
                <Info size={20} className="mr-3 text-blue-500" />
                <span className={darkMode ? "text-gray-300" : "text-gray-600"}>Terms & Privacy Policy</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
