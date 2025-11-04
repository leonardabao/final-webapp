# CarZone:A Web-Based Car Trading Management System

## Short Description

CarZone is a web-based car trading platform that allows buyers to browse and order cars, communicate with sellers, and provide ratings and reviews. Sellers can manage car listings, view and respond to messages and orders, and monitor performance using dynamic dashboards and charts. Admins can manage users by viewing registered accounts and deleting inactive users, ensuring the platform stays organized and secure. The system offers real-time notifications, interactive interfaces, and a seamless environment for car transactions.

---

## Features Implemented

### Buyer Features

* Browse available cars with details
* Send messages to sellers
* Place car orders

### Seller Features

* Post, update, and delete car listings
* View all car listings with status (available/sold)
* Dashboard with total cars, available, sold, and a chart
* View messages and reply to buyers
* View orders and mark them as processed
* Real-time notifications for new messages and pending orders

### General Features

* Responsive design using Bootstrap
* Dynamic charts using Chart.js
* Secure PHP backend with PDO database access

---

## Setup Instructions (Run Locally)

1. **Clone or download the repository**

   ```bash
   git clone https://github.com/yourusername/yourfilename.git
   

2. **Set up local server**

   * Install XAMPP/WAMP/LAMP
   * Place project in `htdocs` (XAMPP) or equivalent server root

3. **Create the database**

   * Open phpMyAdmin or MySQL terminal
   * Create a database:

     ```sql
     CREATE DATABASE carzone_db;
     ```
   * Import your `carzone_db.sql` file (provided in project)

4. **Configure database connection**

   * Edit `db.php` or wherever PDO connection is set:

     ```php
     $host = "localhost";
     $user = "root";
     $pass = "";
     $dbname = "carzone_db";
     ```

5. **Run the project**

   * Start Apache & MySQL in XAMPP
   * Navigate to `http://localhost/carzone/`

---

## Database Structure

### Tables

#### `car`

| Column      | Type         | Description           |
| ----------- | ------------ | --------------------- |
| carId       | INT AUTO_INC | Primary Key           |
| sellerId    | INT          | Seller's ID           |
| carModel    | VARCHAR      | Car model name        |
| brand       | VARCHAR      | Car brand             |
| price       | DECIMAL      | Price of the car      |
| year        | INT          | Manufacturing year    |
| status      | ENUM         | `available` or `sold` |
| description | TEXT         | Car description       |
| datePosted  | DATETIME     | Date posted           |

#### `messages`

| Column     | Type         | Description          |
| ---------- | ------------ | -------------------- |
| id         | INT AUTO_INC | Primary Key          |
| seller_id  | INT          | Seller ID            |
| buyer_name | VARCHAR      | Buyer's name         |
| message    | TEXT         | Message content      |
| reply      | TEXT         | Seller reply         |
| date_sent  | DATETIME     | Timestamp of message |
| ratings    | VARCHAR      | Buyer's rating (excellent, good, fair, poor)|

#### `orders`

| Column       | Type         | Description              |
| ------------ | ------------ | ------------------------ |
| order_id     | INT AUTO_INC | Primary Key              |
| seller_id    | INT          | Seller ID                |
| buyer_name   | VARCHAR      | Buyer name               |
| carModel     | VARCHAR      | Car ordered              |
| quantity     | INT          | Quantity ordered         |
| status       | ENUM         | `pending` or `processed` |
| date_ordered | DATETIME     | Timestamp of order       |

---

## PHP Functions and Purpose

| Function                  | Purpose                                             |
| ------------------------- | --------------------------------------------------- |
| `add_car()`               | Adds a new car to seller listings                   |
| `update_car()`            | Updates an existing car record                      |
| `fetch_cars()`            | Retrieves all cars for the seller                   |
| `delete_car()`            | Deletes a car record from seller listings           |
| `get_stats()`             | Returns dashboard stats (total, available, sold)    |
| `fetch_messages_orders()` | Retrieves messages and orders for the seller        |
| `reply_message()`         | Saves seller reply to a buyer message               |
| `process_order()`         | Marks an order as processed                         |
| `check_notifications()`   | Returns count of unread messages and pending orders |

---

## API Endpoints

| Endpoint                        | Method | Parameters / Body                                          | Description                                      |
| ------------------------------- | ------ | ---------------------------------------------------------- | ------------------------------------------------ |
| `?action=add_car`               | POST   | `carModel, brand, price, year, status, description`        | Adds a new car for the seller                    |
| `?action=update_car`            | POST   | `carId, carModel, brand, price, year, status, description` | Updates an existing car                          |
| `?action=fetch_cars`            | GET    | N/A                                                        | Fetches all cars of the logged-in seller         |
| `?action=delete_car&id={carId}` | GET    | `id`                                                       | Deletes a car by ID                              |
| `?action=get_stats`             | GET    | N/A                                                        | Returns dashboard stats (total, available, sold) |
| `?action=fetch_messages_orders` | GET    | N/A                                                        | Fetches all messages and orders for the seller   |
| `?action=reply_message`         | POST   | `message_id, reply`                                        | Sends reply to a buyer message                   |
| `?action=process_order`         | POST   | `order_id`                                                 | Marks a buyer order as processed                 |
| `?action=check_notifications`   | GET    | N/A                                                        | Returns unread messages + pending orders count   |
