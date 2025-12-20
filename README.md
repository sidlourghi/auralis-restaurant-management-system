# 🍽️ AURALIS – Restaurant Management System

A full-stack restaurant & fast-food management system that covers staff, orders, stock, finance, reservations, and delivery, with both web and mobile applications. [file:75]

---

## 🌟 Overview

AURALIS is a client–server application designed as a final-year project for managing a modern restaurant. It improves workflow for managers, staff, and clients by providing intuitive tools and user-friendly interfaces. [file:75]

**Main capabilities:**

- Staff & roles management (manager, chef, cashier, waiter, delivery, client). [file:75]
- Online and in-person client orders. [file:75]
- Reservation and table management. [file:75]
- Stock and inventory tracking with reports. [file:75]
- Finance overview (income, expenses, profits). [file:75]
- Delivery management for online orders. [file:75]

---

## 🧱 Architecture

- **Backend:** PHP + MySQL (XAMPP) – REST-like server, database access, and business logic. [file:75]
- **Web Frontend:** HTML, CSS, JavaScript, React, Next.js, Tailwind CSS. [file:75]
- **Mobile App:** Flutter + Dart for cross-platform client ordering. [file:75]
- **DBMS:** MySQL with a relational schema derived from UML/ER diagrams. [file:75]

Recommended repo structure (matches your `project` folder):

project/
backend-php/ # PHP + MySQL backend (XAMPP)
web-frontend/ # React/Next.js + Tailwind CSS
mobile-app/ # Flutter application
docs/
report.pdf # Project report (this file)
uml/ # UML, ERD, etc. (optional exports)
README.md
---

## 👥 Roles & Features

### Manager [file:75]
- Manage employees (add, modify, remove, salaries, roles).
- Manage stock (add/remove/modify items, view reports).
- Manage menus (dishes, prices, categories).
- View finance analytics and global statistics.

### Head Chef [file:75]
- Receive and distribute orders to sub-chefs.
- Update order status (pending, preparing, ready, cancelled).
- Manage dishes and menus based on stock.

### Cashier [file:75]
- Handle payments (cash, card).
- Manage reservations (create, update, cancel).
- Forward orders to the kitchen.

### Waiter [file:75]
- Handle table service and in-person orders.
- Check reservations and table availability.
- Track order status for clients.

### Delivery Guy [file:75]
- View assigned deliveries and addresses.
- Update delivery status.
- Collect payments from clients. [file:75]

### Client [file:75]
- Mobile app for online orders.
- Account creation, login, viewing menu, placing orders.

---

## 🗃️ Data Model

Modeled using UML and ER diagrams, then transformed into a relational schema. [file:75]

Main tables include: [file:75]

- `user(userID, email, password, role, ...)`
- `employee(employeeID, userID, emploName, hireDate, salary, image)`
- `client(clientID, userID, name, phone, address, image_url)`
- `orders(id, userID, name, phone, price, paymethod, address, order_type, state, timestamp)`
- `order_items(id, order_id, t_number, item_name, quantity, item_image, created_at)`
- `dish(dishID, name, description, price, category, image_url)`
- `stock_items(id, name, category, quantity, unit, last_updated, price, price_total)`
- `reservation(reservationID, name, email, date, time, number, request, tableNumber)`
- `restaurant_table(Number, capacity, status)`
- `delivery(deliveryID, name, phone, price, address, status)`  

---

## 🛠️ Tech Stack

- **Frontend Web:** React, Next.js, Tailwind CSS, HTML, CSS, JavaScript. [file:75]
- **Backend:** PHP 8+, XAMPP (Apache + MySQL). [file:75]
- **Mobile:** Flutter + Dart. [file:75]
- **Tools:** VS Code, Figma, dbdiagram.io. [file:75]

---

## 🚀 Running the Project

### Backend (PHP + MySQL)

1. Install **XAMPP** and start **Apache** + **MySQL**. [file:75]
2. Copy the backend folder into `xampp/htdocs/auralis` (or similar).
3. Import the SQL schema into MySQL (from your DB export).
4. Update connection settings in your PHP config (`host`, `db`, `user`, `password`).
5. Access via:  
   `http://localhost/auralis`

### Web Frontend (React/Next.js)

1. Go to the web frontend folder:

cd web-frontend
npm install
npm run dev
2. Open `http://localhost:3000`

### Mobile App (Flutter)

1. Go to the mobile app folder:

cd mobile-app
flutter pub get
flutter run


## 🎓 Academic Context

Developed as a final-year application development project at the **University of Jijel, Computer Science Department**, by: [file:75]

- Hafsaoui Aymen  
- Grine Abdenour  
- Khen Achref  
- Gheribi Hakim  
- Lounnas Mehdi  
- Lourghi Sid Ahmed  

Supervised by **Dr. El Hillali Kerkouche**. 

---

## 📄 License

Educational project. Not intended for production use without further hardening.
