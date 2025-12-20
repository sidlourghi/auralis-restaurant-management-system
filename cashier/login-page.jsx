"use client"
import { useState, useEffect } from "react"
import { User, Lock, ChevronRight, AlertCircle, X, Eye, EyeOff } from "lucide-react"
import dynamic from "next/dynamic"
const App = dynamic(() => import("./App"), { ssr: false })

const LoginPage = () => {
  const [darkMode, setDarkMode] = useState(false)
  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
  const [showPassword, setShowPassword] = useState(false)
  const [error, setError] = useState("")
  const [isAuthenticated, setIsAuthenticated] = useState(false)
  const [isLoading, setIsLoading] = useState(false)
  const [userData, setUserData] = useState(null)
  const [showEmployeeList, setShowEmployeeList] = useState(false)
  useEffect(() => {
    const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches
    setDarkMode(prefersDark)
  }, [])

  const handleLogin = async (e) => {
    e.preventDefault()

    if (!email || !password) {
      setError("Please enter your email and password.")
      return
    }

    setIsLoading(true)
    setError("")

    try {
      const response = await fetch("/api/auth", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ email, password }),
      })
      const contentType = response.headers.get("content-type")
      if (!contentType || !contentType.includes("application/json")) {
        const text = await response.text()
        console.error("Server returned non-JSON response:", text)
        throw new Error("Server returned invalid response format")
      }

      const data = await response.json()

      if (!response.ok) {
        throw new Error(data.error || "Login failed")
      }
      setUserData(data.user)
      setIsAuthenticated(true)
    } catch (error) {
      setError(error.message || "Invalid email or password. Please try again.")
    } finally {
      setIsLoading(false)
    }
  }

  const handleQuickLogin = () => {
    setIsAuthenticated(true)
  }

  if (isAuthenticated) {
    return <App userData={userData} />
  }

  return (
    <div className={`min-h-screen flex flex-col ${darkMode ? "bg-gray-900 text-white" : "bg-gray-50 text-gray-900"}`}>
      <header className={`py-4 px-6 ${darkMode ? "bg-gray-800" : "bg-white"} shadow`}>
        <div className="flex items-center">
          <div className="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center">
            <span className="text-white font-bold text-xl">F</span>
          </div>
          <div className="ml-3">
            <h1 className="text-xl font-bold">Auralis</h1>
            <p className={`text-sm ${darkMode ? "text-gray-400" : "text-gray-500"}`}>Employee Login</p>
          </div>
        </div>
      </header>

      <main className="flex-1 flex items-center justify-center p-6">
        <div
          className={`w-full max-w-md ${darkMode ? "bg-gray-800" : "bg-white"} rounded-lg shadow-lg overflow-hidden`}
        >
          <div className="p-8">
            <h2 className="text-2xl font-bold mb-6 text-center">Staff Login</h2>

            {error && (
              <div className="mb-6 p-3 bg-red-100 border border-red-200 text-red-700 rounded-md flex items-center">
                <AlertCircle size={18} className="mr-2 flex-shrink-0" />
                <span>{error}</span>
                <button className="ml-auto text-red-500 hover:text-red-700" onClick={() => setError("")}>
                  <X size={18} />
                </button>
              </div>
            )}

            <form onSubmit={handleLogin}>
              <div className="mt-4">
                <label className={`block text-sm font-medium mb-2 ${darkMode ? "text-gray-300" : "text-gray-700"}`}>
                  Email Address
                </label>
                <div
                  className={`flex border rounded-md overflow-hidden ${darkMode ? "bg-gray-700 border-gray-600" : "bg-white border-gray-300"}`}
                >
                  <div className={`flex items-center justify-center px-3 ${darkMode ? "bg-gray-600" : "bg-gray-100"}`}>
                    <User size={18} className={darkMode ? "text-gray-300" : "text-gray-500"} />
                  </div>
                  <input
                    type="email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="Enter your email"
                    className={`flex-1 py-2 px-3 outline-none ${darkMode ? "bg-gray-700 text-white" : "bg-white text-gray-900"}`}
                  />
                </div>
              </div>

              <div className="mb-6 mt-4">
                <label className={`block text-sm font-medium mb-2 ${darkMode ? "text-gray-300" : "text-gray-700"}`}>
                  Password
                </label>
                <div
                  className={`flex border rounded-md overflow-hidden ${darkMode ? "bg-gray-700 border-gray-600" : "bg-white border-gray-300"}`}
                >
                  <div className={`flex items-center justify-center px-3 ${darkMode ? "bg-gray-600" : "bg-gray-100"}`}>
                    <Lock size={18} className={darkMode ? "text-gray-300" : "text-gray-500"} />
                  </div>
                  <input
                    type={showPassword ? "text" : "password"}
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="Enter your password"
                    className={`flex-1 py-2 px-3 outline-none ${darkMode ? "bg-gray-700 text-white" : "bg-white text-gray-900"}`}
                  />
                  <button
                    type="button"
                    className={`px-3 ${darkMode ? "text-gray-300 hover:text-white" : "text-gray-500 hover:text-gray-700"}`}
                    onClick={() => setShowPassword(!showPassword)}
                  >
                    {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                  </button>
                </div>
              </div>

              <button
                type="submit"
                disabled={isLoading}
                className={`w-full py-2 px-4 bg-red-500 text-white rounded-md hover:bg-red-600 transition duration-200 flex items-center justify-center ${isLoading ? "opacity-70 cursor-not-allowed" : ""}`}
              >
                {isLoading ? (
                  <span>Logging in...</span>
                ) : (
                  <>
                    <span>Login</span>
                    <ChevronRight size={18} className="ml-2" />
                  </>
                )}
              </button>
            </form>

            <div className="mt-4 text-center">
              <button
                type="button"
                onClick={handleQuickLogin}
                className={`text-sm ${darkMode ? "text-gray-400 hover:text-gray-300" : "text-gray-500 hover:text-gray-700"}`}
              >
                Quick Login (Demo)
              </button>
            </div>
          </div>
          <div
            className={`py-4 px-8 text-center text-sm ${darkMode ? "bg-gray-700 text-gray-400" : "bg-gray-100 text-gray-500"}`}
          >
            <p>© {new Date().getFullYear()} Auralis. all rights reserved.</p>
          </div>
        </div>
      </main>
    </div>
  )
}

export default LoginPage
