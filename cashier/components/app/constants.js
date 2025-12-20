import {
  BeefIcon as Burger,
  Pizza,
  FishIcon as Sushi,
  BirdIcon as ChickenLeg,
  Salad,
  IceCream,
  Coffee,
  Croissant,
  Menu,
  Wallet,
  CreditCard,
  QrCode,
  PercentIcon,
  Sandwich,
  Utensils,
  Dessert,
  Beef,
  Drumstick,
  Soup,
  ChevronsUpIcon as Cheese,
  CroissantIcon as Bread,
  Wine,
  Beer,
  CoffeeIcon as Cocktail,
  SoupIcon as Noodles,
  TurtleIcon as TacoIcon,
  Fish,
  FishIcon as Shrimp,
  Flame,
  CitrusIcon as Lemon,
  Grape,
} from "lucide-react"


export const fallbackImage =
  "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23f0f0f0'/%3E%3Ctext x='50' y='50' fontFamily='Arial' fontSize='12' textAnchor='middle' alignmentBaseline='middle' fill='%23888888'%3EImage%3C/text%3E%3C/svg%3E"


export const paymentMethods = [
  { id: "Cash on delivery", name: "Cash", icon: <Wallet size={20} /> },
  { id: "Credit_Card", name: "Credit/Debit Card", icon: <CreditCard size={20} /> },
  { id: "credit card", name: "QR Code", icon: <QrCode size={20} /> },
]


export const discountTypes = [
  { id: "percent", name: "Percentage", icon: <PercentIcon size={20} /> },
  { id: "amount", name: "Fixed Amount", icon: <CreditCard size={20} /> },
  { id: "employee", name: "Employee", icon: <Wallet size={20} /> },
]

export const themes = {
  light: {
    background: "bg-white",
    text: "text-gray-900",
    secondaryText: "text-gray-600",
    cardBackground: "bg-white",
    borderColor: "border-gray-200",
    hoverBackground: "hover:bg-gray-50",
    iconBackground: "bg-gray-100",
    menuBackground: "bg-white",
    sidebarBackground: "bg-white", 
    headerBackground: "bg-white",
  },
  dark: {
    background: "bg-gray-900",
    text: "text-gray-100",
    secondaryText: "text-gray-300",
    cardBackground: "bg-gray-800",
    borderColor: "border-gray-700",
    hoverBackground: "hover:bg-gray-700",
    iconBackground: "bg-gray-700",
    menuBackground: "bg-gray-800",
    sidebarBackground: "bg-gray-800",
    headerBackground: "bg-gray-800",
  },
}


export const categoryIcons = {

  Burger: <Burger size={24} />,
  Pizza: <Pizza size={24} />,
  Salad: <Salad size={24} />,
  Sandwich: <Sandwich size={24} />,
  "French Fries": <Utensils size={24} />,
  "Ice Cream": <IceCream size={24} />,
  Beverages: <Coffee size={24} />,
  Taco: <TacoIcon size={24} />,
  "Chicken Wings": <ChickenLeg size={24} />,
  Steak: <Beef size={24} />,
  Donut: <Dessert size={24} />,
  Donuts: <Dessert size={24} />,
  Pasta: <Noodles size={24} />,
  All: <Menu size={24} />,
  Lunch: <Utensils size={24} />,
  Dinner: <Utensils size={24} />,
  Appetizers: <Cheese size={24} />,
  Soups: <Soup size={24} />,
  Seafood: <Fish size={24} />,

 
  "Hot Dog": <Sandwich size={24} />,
  
}

// Fallback
export const categories = [
  {
    id: "all",
    name: "All",
    icon: <Menu size={24} />,
    count: 0,
  },
  {
    id: "breakfast",
    name: "Breakfast",
    icon: <Croissant size={24} />,
    count: 0,
  },
  {
    id: "burger",
    name: "Burgers",
    icon: <Burger size={24} />,
    count: 0,
  },
  {
    id: "pizza",
    name: "Pizza",
    icon: <Pizza size={24} />,
    count: 0,
  },
  {
    id: "sushi",
    name: "Sushi",
    icon: <Sushi size={24} />,
    count: 0,
  },
  {
    id: "chicken",
    name: "Main Course",
    icon: <ChickenLeg size={24} />,
    count: 0,
  },
  {
    id: "salad",
    name: "Salad",
    icon: <Salad size={24} />,
    count: 0,
  },
  {
    id: "dessert",
    name: "Dessert",
    icon: <IceCream size={24} />,
    count: 0,
  },
  {
    id: "drinks",
    name: "Drinks",
    icon: <Coffee size={24} />,
    count: 0,
  },
]

export const hamburgerItems = [
  { id: 1, name: "Big Mac", price: 1.99, image: "/placeholder.svg?height=200&width=200" },

]

export const pizzaItems = [
  { id: 101, name: "Margherita", price: 8.99, image: "/placeholder.svg?height=200&width=200" },
 
]

export const sushiItems = [
  { id: 201, name: "California Roll", price: 7.99, image: "/placeholder.svg?height=200&width=200" },
  
]

export const chickenItems = [
  { id: 301, name: "Fried Chicken", price: 8.99, image: "/placeholder.svg?height=200&width=200" },
  
]

export const saladItems = [
  { id: 401, name: "Caesar Salad", price: 6.99, image: "/placeholder.svg?height=200&width=200" },
  
]

export const dessertItems = [
  { id: 501, name: "Chocolate Cake", price: 5.99, image: "/placeholder.svg?height=200&width=200" },
  
]

export const drinksItems = [
  { id: 601, name: "Soda", price: 1.99, image: "/placeholder.svg?height=200&width=200" },
]

export const breakfastItems = [
  { id: 701, name: "Pancakes", price: 6.99, image: "/placeholder.svg?height=200&width=200" },

]


export async function loadCategoriesFromDB() {
  try {
    const response = await fetch("/api/menu")

    if (!response.ok) {
      throw new Error(`Failed to fetch menu data: ${response.status}`)
    }

    const data = await response.json()
    console.log("Menu data for categories:", data)


    if (data.dishes && data.dishes.length > 0) {
      const categoryMap = {}

      data.dishes.forEach((dish) => {
        const categoryName = dish.category
        if (!categoryMap[categoryName]) {
          categoryMap[categoryName] = {
            name: categoryName,
            count: 0,
            id: categoryName.toLowerCase().replace(/\s+/g, "-"),
          }
        }
        categoryMap[categoryName].count++
      })

  
      const dbCategories = Object.values(categoryMap).map((category) => {
       
        let icon
        const lowerCaseName = category.name.toLowerCase()

        
        if (categoryIcons[category.name]) {
          icon = categoryIcons[category.name]
        } else if (lowerCaseName.includes("burger")) {
          icon = <Burger size={24} />
        } else if (lowerCaseName.includes("pizza")) {
          icon = <Pizza size={24} />
        } else if (lowerCaseName.includes("salad")) {
          icon = <Salad size={24} />
        } else if (lowerCaseName.includes("sandwich") || lowerCaseName.includes("wrap")) {
          icon = <Sandwich size={24} />
        } else if (lowerCaseName.includes("chicken") || lowerCaseName.includes("meat")) {
          icon = <ChickenLeg size={24} />
        } else if (lowerCaseName.includes("dessert") || lowerCaseName.includes("cake")) {
          icon = <Dessert size={24} />
        } else if (lowerCaseName.includes("drink") || lowerCaseName.includes("beverage")) {
          icon = <Coffee size={24} />
        } else if (lowerCaseName.includes("breakfast")) {
          icon = <Croissant size={24} />
        } else if (lowerCaseName.includes("sushi")) {
          icon = <Sushi size={24} />
        } else if (lowerCaseName.includes("taco")) {
          icon = <TacoIcon size={24} />
        } else if (lowerCaseName.includes("donut")) {
          icon = <Dessert size={24} />
        } else if (lowerCaseName.includes("pasta")) {
          icon = <Noodles size={24} />
        } else if (lowerCaseName.includes("steak")) {
          icon = <Beef size={24} />
        } else if (lowerCaseName.includes("fries") || lowerCaseName.includes("french")) {
          icon = <Utensils size={24} />
        } else if (lowerCaseName.includes("ice") || lowerCaseName.includes("cream")) {
          icon = <IceCream size={24} />
        } else {
          icon = <Utensils size={24} />
        }

        return {
          id: category.id,
          name: category.name,
          icon,
          count: category.count,
        }
      })

      console.log("Generated categories with counts:", dbCategories)
      const allCategory = {
        id: "all",
        name: "All",
        icon: <Menu size={24} />,
        count: data.dishes.length,
      }

      return {
        categories: [allCategory, ...dbCategories],
        dishes: data.dishes,
      }
    }
    return { categories: [], dishes: [] }
  } catch (error) {
    console.error("errorr loading categories from DB:", error)
    return { categories: [], dishes: [] }
  }
}
