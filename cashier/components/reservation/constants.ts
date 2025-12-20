export const floors = ["Ground Floor", "1st Floor", "Rooftop"]

export const tables = [
  // Floor tables 
  [
    // Row 1
    { number: 1, x: 100, y: 120, width: 100, height: 80 },
    { number: 2, x: 250, y: 120, width: 100, height: 80 },
    { number: 3, x: 400, y: 120, width: 100, height: 80 },
    { number: 4, x: 550, y: 120, width: 100, height: 80 },
    

    // Row 2
    { number: 5, x: 700, y: 120, width: 100, height: 80 },
    { number: 6, x: 100, y: 250, width: 100, height: 80 },
    { number: 7, x: 250, y: 250, width: 100, height: 80 },
    { number: 8, x: 400, y: 250, width: 100, height: 80 },
    

    // Row 3
    { number: 9, x: 550, y: 250, width: 100, height: 80 },
    { number: 10, x: 700, y: 250, width: 100, height: 80 },
    { number: 11, x: 100, y: 380, width: 100, height: 80 },
    { number: 12, x: 250, y: 380, width: 100, height: 80 },
   

    // Row 4
    { number: 13, x: 400, y: 380, width: 100, height: 80 },
    { number: 14, x: 550, y: 380, width: 100, height: 80 },
    { number: 15, x: 700, y: 380, width: 100, height: 80 },
    { number: 16, x: 100, y: 510, width: 100, height: 80 },
    
  ],

  // 1Floor tables -
  [
    // Row 1
    { number: 17, x: 250, y: 510, width: 100, height: 80 },
    { number: 18, x: 100, y: 120, width: 100, height: 80 },
    { number: 19, x: 250, y: 120, width: 100, height: 80 },
    { number: 20, x: 400, y: 120, width: 100, height: 80 },
    { number: 21, x: 550, y: 120, width: 100, height: 80 },

    // Row 2
    { number: 22, x: 100, y: 250, width: 100, height: 80 },
    { number: 23, x: 250, y: 250, width: 100, height: 80 },
    { number: 24, x: 400, y: 250, width: 100, height: 80 },
    { number: 25, x: 550, y: 250, width: 100, height: 80 },
    { number: 26, x: 700, y: 250, width: 100, height: 80 },
  ],

  // Rooftop
  [
    // Row 1
    { number: 27, x: 150, y: 150, width: 100, height: 80 },
    { number: 28, x: 350, y: 150, width: 100, height: 80 },
    { number: 29, x: 550, y: 150, width: 100, height: 80 },
    { number: 30, x: 750, y: 150, width: 100, height: 80 },
  ],
]

export const tableCapacities: { [key: number]: number } = {
  1: 2,
  2: 4,
  3: 2,
  4: 4,
  5: 2,
  6: 6,
  7: 6,
  8: 8,
  9: 4,
  10: 4,
  11: 2,
  12: 6,
  13: 4,
  14: 4,
  15: 4,
  16: 2,
  17: 8,
  18: 4,
  19: 2,
  20: 6,
 
}

export const availableTimeSlots = [
  "11:30 AM",
  "12:00 PM",
  "12:30 PM",
  "1:00 PM",
  "1:30 PM",
  "5:30 PM",
  "6:00 PM",
  "6:30 PM",
  "7:00 PM",
  "7:30 PM",
  "8:00 PM",
  "8:30 PM",
]

export const reservationPolicies = [
  "Reservations are subject to availability",
  "Hold reservations for 15 minutes max",
  "For groups larger than 12, contact manager",
]
