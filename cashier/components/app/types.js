/**
 * @typedef {Object} MenuItem
 * @property {number} id - Unique identifier for the menu item
 * @property {string} name - Name of the menu item
 * @property {number} price - Price of the menu item
 * @property {string} image - URL to the image of the menu item
 * @property {number} [quantity] - Quantity of the item in cart 
 */

/**
 * @typedef {Object} Category
 * @property {string} id - Unique identifier for the category
 * @property {string} name - Display name of the category
 * @property {React.ReactNode} icon - Icon component for the category
 * @property {number} count - Number of items in the category
 */

/**
 * @typedef {Object} Order
 * @property {string} id - Unique identifier for the order
 * @property {string} date - ISO date string when the order was created
 * @property {Array<MenuItem>} items - Items in the order
 * @property {string} subtotal - Subtotal amount as string
 * @property {string} discountAmount - Discount amount as string
 * @property {string} tax - Tax amount as string
 * @property {string} total - Total amount as string
 * @property {string} paymentMethod - Method of payment
 * @property {string} [discountType] - Type of discount applied
 * @property {number} [discountValue] - Value of discount applied
 * @property {boolean} [isServed] - Whether the order has been served
 * @property {boolean} [isPaid] - Whether the order has been paid for
 */

/**
 * @typedef {Object} KitchenOrder
 * @property {string} id - Unique identifier for the order
 * @property {string} date - ISO date string when the order was created
 * @property {Array<MenuItem>} items - Items in the order
 * @property {string} subtotal - Subtotal amount as string
 * @property {string} discountAmount - Discount amount as string
 * @property {string} tax - Tax amount as string
 * @property {string} total - Total amount as string
 * @property {string} paymentMethod - Method of payment
 * @property {string} [discountType] - Type of discount applied
 * @property {number} [discountValue] - Value of discount applied
 * @property {boolean} [isServed] - Whether the order has been served
 * @property {boolean} [isPaid] - Whether the order has been paid for
 * @property {string} status - Status of the order 
 * @property {string} timeOrdered - ISO date string when the order was placed
 * @property {string} [timeUpdated] - ISO date string when the order was last updated
 */

/**
 * @typedef {Object} Transaction
 * @property {string} id - Unique identifier for the transaction
 * @property {string} type - Type of transaction 
 * @property {number} amount - Amount of the transaction
 * @property {string} date - ISO date string when the transaction occurred
 * @property {string} description - Description of the transaction
 */

/**
 * @typedef {Object} CashierInfo
 * @property {string} name - Name of the cashier
 * @property {string} id - ID of the cashier
 * @property {string} role - Role of the cashier
 * @property {string} startTime - Time the cashier started their shift
 * @property {number} dailyTarget - Daily sales target for the cashier
 * @property {number} currentSales - Current sales for the cashier
 */

/**
 * @typedef {Object} RegisterSettings
 * @property {boolean} cashPayments - Whether cash payments are enabled
 * @property {boolean} cardPayments - Whether card payments are enabled
 * @property {boolean} qrPayments - Whether QR payments are enabled
 */

/**
 * @typedef {Object} UserData
 * @property {string} [name] - Name of the user
 * @property {string} [id] - ID of the user
 * @property {string} [role] - Role of the user
 */

/**
 * @typedef {Object} DatabaseOrder
 * @property {number} id - Unique identifier for the order
 * @property {number} userID - ID of the user who placed the order
 * @property {string} name - Name of the customer
 * @property {string} phone - Phone number of the customer
 * @property {number} price - Total price of the order
 * @property {string} paymethode - Method of payment
 * @property {string} adress - Delivery address
 * @property {string} order_type - Type of order (delivery or table)
 * @property {string} state - Current state of the order
 * @property {string} timestamp - When the order was created
 * @property {Array<DatabaseOrderItem>} items - Items in the order
 */

/**
 * @typedef {Object} DatabaseOrderItem
 * @property {number} id - Unique identifier for the order item
 * @property {number} order_id - ID of the parent order
 * @property {number} t_number - Table number 
 * @property {string} item_name - Name of the item
 * @property {number} quantity - Quantity of the item
 * @property {string} item_image - URL to the image of the item
 * @property {string} created_at - When the item was added
 */
