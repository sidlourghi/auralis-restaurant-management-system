export interface TableStatus {
  [key: number]: string 
}

export type FormData = {
  name: string
  email: string
  tableNumber: string
  guests: string
  date: string
  time: string
  specialRequests: string
  displayDate?: string
}

export interface TableInfo {
  number: number
  x: number
  y: number
  width: number
  height: number
}

export interface ReservationRecord {
  id: string
  name: string
  date: string
  time: string
  guests: number
  tableNumber: number
  email?: string
}