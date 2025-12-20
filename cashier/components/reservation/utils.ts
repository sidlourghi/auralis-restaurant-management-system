import { format, isAfter, isBefore, parse } from "date-fns"
import type { FormData } from "./types"

export const validateForm = (formData: FormData) => {
  const errors: Partial<FormData> = {}

  if (!formData.name.trim()) {
    errors.name = "Please enter customer name"
  }

  if (!formData.email.trim()) {
    errors.email = "Please enter customer email"
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
    errors.email = "Please enter a valid email"
  }

  if (!formData.tableNumber) {
    errors.tableNumber = "Please select a table"
  }

  if (!formData.guests) {
    errors.guests = "Please enter number of guests"
  } else {
    const guestCount = Number.parseInt(formData.guests)
    if (isNaN(guestCount) || guestCount < 1) {
      errors.guests = "Please enter a valid number"
    } else if (guestCount > 12) {
      errors.guests = "More than 12? Call manager"
    }
  }

  if (!formData.date) {
    errors.date = "Please select a date"
  } else {
    const selectedDate = new Date(formData.date)
    const today = new Date()
    today.setHours(0, 0, 0, 0)
    
    if (isBefore(selectedDate, today)) {
      errors.date = "Please select a future date"
    }
  }

  if (!formData.time) {
    errors.time = "Please select a time"
  } else {
    const timeRegex = /^([01]\d|2[0-3]):([0-5]\d)$/
    if (!timeRegex.test(formData.time)) {
      errors.time = "Please enter a valid time in 24-hour format (HH:MM)"
    }
  }

  return { errors, isValid: Object.keys(errors).length === 0 }
}

export const formatCurrentDate = () => {
  const date = new Date()
  const formattedDate = format(date, "yyyy-MM-dd")
  const displayDate = format(date, "EEE, MMM d, yyyy")

  return { formattedDate, displayDate }
}
