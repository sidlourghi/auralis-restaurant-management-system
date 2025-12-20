"use client"

import { normalizeImagePath } from "../../lib/image-utils"

const FoodItemCard = ({ item, darkMode, addToCart }) => {
  const itemName = item.name
  const itemPrice = item.price || 0
  const fallbackImage = "/placeholder.svg?height=200&width=200"

  let itemImage = fallbackImage
  if (item.image_url) {
    itemImage = item.image_url
  } else if (item.image) {
    itemImage = item.image
  } else if (item.img) {
    itemImage = item.img
  }
  if (itemImage !== fallbackImage) {
    itemImage = normalizeImagePath(itemImage) || fallbackImage
  }

  return (
    <div
      className={`rounded-lg ${
        darkMode ? "bg-gray-800" : "bg-white"
      } overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 flex flex-col transform hover:scale-[1.02]`}
    >
      <div className="relative">
        <div className={`h-38 ${darkMode ? "bg-gray-700" : "bg-gray-100"} overflow-hidden relative`}>
          <img
            src={itemImage || fallbackImage}
            alt={itemName}
            className="w-full h-full object-contain"
            onError={(e) => {
              console.error(`Failed to load image: ${itemImage} for ${itemName}`)
              e.target.onerror = null
              e.target.src = fallbackImage
            }}
            style={{ objectFit: "cover", aspectRatio: "1/1", maxHeight: "170px" }}
          />
        </div>
      </div>
      <div className="p-4 flex-1 flex flex-col">
        <div className="flex justify-between items-start mb-2">
          <h3 className={`font-bold ${darkMode ? "text-white" : "text-gray-800"}`}>{itemName}</h3>
          <div className={`font-bold text-coral-500`}>DA{Number.parseFloat(itemPrice).toFixed(2)}</div>
        </div>
        <div className={`text-sm mb-4 flex-1 ${darkMode ? "text-gray-300" : "text-gray-700"}`}>
          {item.description || `Delicious ${itemName.toLowerCase()} with our special sauce`}
        </div>

        <button
          className="mt-3 py-2 px-4 bg-secondary text-white rounded-lg hover:bg-secondary-dark transition-all duration-300 w-full font-semibold shadow-sm hover:shadow-md transform hover:translate-y-[-1px]"
          onClick={() =>
            addToCart({
              id: item.dishID || item.id,
              name: itemName,
              price: Number.parseFloat(itemPrice),
              image: itemImage,
            })
          }
        >
          Add to Cart
        </button>
      </div>
    </div>
  )
}

export default FoodItemCard
