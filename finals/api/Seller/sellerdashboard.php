<?php 
session_start();

// --- Database connection ---
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "carzone_db";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}

// Simulate logged-in seller for testing
if (!isset($_SESSION['seller_id'])) $_SESSION['seller_id'] = 4; // <-- change to your actual seller_id
$sellerId = $_SESSION['seller_id'];

// --- Logout handler ---
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: ../../login.php");
  exit;
}

// --- Handle AJAX requests ---
if (isset($_GET['action'])) {
  header("Content-Type: application/json");

  // Add Car
  if ($_GET['action'] == "add_car") {
    $stmt = $pdo->prepare("INSERT INTO car (sellerId, carModel, brand, price, year, status, description, datePosted)
                           VALUES (?,?,?,?,?,?,?,NOW())");
    $stmt->execute([
      $sellerId,
      $_POST['carModel'],
      $_POST['brand'],
      $_POST['price'],
      $_POST['year'],
      $_POST['status'],
      $_POST['description']
    ]);
    echo json_encode(["message" => "✅ Car posted successfully!"]);
    exit;
  }

  // Update Car
  if ($_GET['action'] == "update_car") {
    $stmt = $pdo->prepare("UPDATE car SET carModel=?, brand=?, price=?, year=?, status=?, description=? WHERE carId=? AND sellerId=?");
    $stmt->execute([
      $_POST['carModel'],
      $_POST['brand'],
      $_POST['price'],
      $_POST['year'],
      $_POST['status'],
      $_POST['description'],
      $_POST['carId'],
      $sellerId
    ]);
    echo json_encode(["message" => "✅ Car updated successfully!"]);
    exit;
  }

  // Read Cars
  if ($_GET['action'] == "fetch_cars") {
    $stmt = $pdo->prepare("SELECT * FROM car WHERE sellerId=? ORDER BY carId DESC");
    $stmt->execute([$sellerId]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
  }

  // Delete Car
  if ($_GET['action'] == "delete_car") {
    $stmt = $pdo->prepare("DELETE FROM car WHERE carId=? AND sellerId=?");
    $stmt->execute([$_GET['id'], $sellerId]);
    echo json_encode(["message" => "🗑️ Car deleted successfully!"]);
    exit;
  }

  // Get Stats
  if ($_GET['action'] == "get_stats") {
    $total = $pdo->query("SELECT COUNT(*) FROM car WHERE sellerId=$sellerId")->fetchColumn();
    $available = $pdo->query("SELECT COUNT(*) FROM car WHERE sellerId=$sellerId AND status='available'")->fetchColumn();
    $sold = $pdo->query("SELECT COUNT(*) FROM car WHERE sellerId=$sellerId AND status='sold'")->fetchColumn();
    echo json_encode(["total"=>$total, "available"=>$available, "sold"=>$sold]);
    exit;
  }

  // Fetch Messages
  if ($_GET['action'] == "fetch_messages") {
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE seller_id=? ORDER BY id DESC");
    $stmt->execute([$sellerId]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
  }

  // Reply to Message
  if ($_GET['action'] == "reply_message") {
    $stmt = $pdo->prepare("UPDATE messages SET reply=? WHERE id=? AND seller_id=?");
    $stmt->execute([$_POST['reply'], $_POST['message_id'], $sellerId]);
    echo json_encode(["message" => "💬 Reply sent successfully!"]);
    exit;
  }

  // Simple New Message Notification
  if ($_GET['action'] == "check_notifications") {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE seller_id=? AND reply IS NULL");
    $stmt->execute([$sellerId]);
    $count = $stmt->fetchColumn();
    echo json_encode(["unread" => $count]);
    exit;
  }

  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Seller Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
    body { display: flex; background: #f4f6f9; color: #333; height: 100vh; }
    header {
      width: 100%;
      background: #002b80;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 100;
    }
    header h1 { font-size: 1.3rem; }
    .nav-buttons { display: flex; align-items: center; gap: 15px; }
    .nav-buttons button {
      background: #0044cc; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer;
    }
    .nav-buttons button:hover { background: #003399; }

    .sidebar {
      width: 230px; background: #002b80; color: white; padding: 1.5rem; display: flex; flex-direction: column;
      margin-top: 70px;
    }
    .sidebar h2 { margin-bottom: 2rem; }
    .sidebar ul { list-style: none; flex-grow: 1; }
    .sidebar li { padding: 0.75rem; margin-bottom: 0.5rem; border-radius: 8px; cursor: pointer; transition: 0.3s; }
    .sidebar li.active, .sidebar li:hover { background: #0044cc; }
    .main-content { flex: 1; padding: 2rem; overflow-y: auto; margin-top: 70px; }
    section { display: none; }
    section.active { display: block; }
    .cards { display: flex; gap: 1rem; margin-top: 1rem; }
    .card { flex: 1; background: #fff; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align:center; }
    .charts { margin-top: 2rem; background: white; padding: 1rem; border-radius: 8px; text-align:center; }
    #carsChart { max-width: 250px; margin: auto; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; background: white; }
    th, td { border: 1px solid #ddd; padding: 0.8rem; text-align: center; }
    button { background: #0044cc; color: white; padding: 0.6rem 1.2rem; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #003399; }
    .message-box { background: white; margin: 10px 0; padding: 10px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .reply-container { margin-top: 10px; border-top: 1px solid #ddd; padding-top: 8px; }
    form input, form select, form textarea { display: block; width: 100%; padding: 0.5rem; margin-bottom: 0.8rem; border-radius: 5px; border: 1px solid #ccc; }
    #notificationDot {
      background: red; width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-left: 8px; visibility: hidden;
    }
  </style>
</head>
<body>
  <header>
    <h1>CarZone Seller Panel</h1>
    <div class="nav-buttons">
      <button onclick="showSection('messages')">🔔 Notifications <span id='headerNotificationDot' style='width:10px;height:10px;background:red;border-radius:50%;display:inline-block;visibility:hidden;'></span></button>
      <button onclick="confirmLogout()">🚪 Logout</button>
    </div>
  </header>

  <aside class="sidebar">
    <h2>Seller Dashboard</h2>
    <ul>
      <li class="active" onclick="showSection('dashboard', this)">Dashboard</li>
      <li onclick="showSection('messages', this)">Messages <span id="notificationDot"></span></li>
      <li onclick="showSection('postCar', this)">Post Car</li>
      <li onclick="showSection('listings', this)">My Listings</li>
    </ul>
  </aside>

  <main class="main-content">
    <section id="dashboard" class="active">
      <h1>Dashboard Overview</h1>
      <div class="cards">
        <div class="card"><h3>Total Cars</h3><p id="totalCars">0</p></div>
        <div class="card"><h3>Available</h3><p id="availableCars">0</p></div>
        <div class="card"><h3>Sold</h3><p id="soldCars">0</p></div>
      </div>
      <div class="charts">
        <canvas id="carsChart"></canvas>
      </div>
    </section>

    <section id="postCar">
      <h1>Post a Car</h1>
      <form id="postCarForm">
        <input type="text" name="carModel" placeholder="Car Model" required />
        <input type="text" name="brand" placeholder="Brand" required />
        <input type="number" name="price" placeholder="Price" required />
        <input type="number" name="year" placeholder="Year" required />
        <select name="status" required>
          <option value="available">Available</option>
          <option value="sold">Sold</option>
        </select>
        <textarea name="description" placeholder="Description"></textarea>
        <button type="submit">Post Car</button>
      </form>
    </section>

    <section id="listings">
      <h1>My Listings</h1>
      <table id="carTable">
        <thead>
          <tr>
            <th>Car Model</th><th>Brand</th><th>Price</th><th>Year</th><th>Status</th><th>Description</th><th>Actions</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </section>

    <section id="messages">
      <h1>Messages</h1>
      <div id="messageList"></div>
    </section>
  </main>

<script>
let chart;
let updateMode = false;
let updateCarId = null;

document.addEventListener("DOMContentLoaded", () => {
  loadDashboard();
  loadCars();
  loadMessages();
  checkNotifications();
  setInterval(checkNotifications, 10000);
});

function confirmLogout() {
  if (confirm("Are you sure you want to logout?")) {
    window.location.href = "?logout=true";
  }
}

function showSection(id, el) {
  document.querySelectorAll("section").forEach(sec => sec.classList.remove("active"));
  document.getElementById(id).classList.add("active");
  document.querySelectorAll(".sidebar li").forEach(li => li.classList.remove("active"));
  if (el) el.classList.add("active");
}

async function loadDashboard() {
  const res = await fetch("?action=get_stats");
  const data = await res.json();
  document.getElementById("totalCars").innerText = data.total;
  document.getElementById("availableCars").innerText = data.available;
  document.getElementById("soldCars").innerText = data.sold;

  if (chart) chart.destroy();
  const ctx = document.getElementById("carsChart");
  chart = new Chart(ctx, {
    type: "pie",
    data: {
      labels: ["Available", "Sold"],
      datasets: [{
        data: [data.available, data.sold],
        backgroundColor: ["#4caf50", "#f44336"]
      }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
  });
}

async function loadCars() {
  const res = await fetch("?action=fetch_cars");
  const data = await res.json();
  const tbody = document.querySelector("#carTable tbody");
  tbody.innerHTML = "";
  data.forEach(car => {
    tbody.innerHTML += `
      <tr>
        <td>${car.carModel}</td>
        <td>${car.brand}</td>
        <td>${car.price}</td>
        <td>${car.year}</td>
        <td>${car.status}</td>
        <td>${car.description}</td>
        <td>
          <button onclick="editCar(${car.carId}, '${car.carModel}', '${car.brand}', ${car.price}, ${car.year}, '${car.status}', \`${car.description}\`)">Update</button>
          <button onclick="deleteCar(${car.carId})">Delete</button>
        </td>
      </tr>`;
  });
}

function editCar(id, model, brand, price, year, status, description) {
  showSection("postCar");
  const form = document.getElementById("postCarForm");
  form.carModel.value = model;
  form.brand.value = brand;
  form.price.value = price;
  form.year.value = year;
  form.status.value = status;
  form.description.value = description;

  updateMode = true;
  updateCarId = id;
  form.querySelector("button[type='submit']").textContent = "Update Car";
}

document.getElementById("postCarForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const formData = new FormData(e.target);

  if (updateMode) {
    formData.append("carId", updateCarId);
    const res = await fetch("?action=update_car", { method: "POST", body: formData });
    const data = await res.json();
    alert(data.message);
    updateMode = false;
    updateCarId = null;
    e.target.reset();
    e.target.querySelector("button[type='submit']").textContent = "Post Car";
    loadCars();
    loadDashboard();
    showSection("listings");
  } else {
    const res = await fetch("?action=add_car", { method: "POST", body: formData });
    const data = await res.json();
    alert(data.message);
    e.target.reset();
    loadCars();
    loadDashboard();
    showSection("listings");
  }
});

async function deleteCar(id) {
  if (!confirm("Are you sure you want to delete this car?")) return;
  const res = await fetch("?action=delete_car&id=" + id);
  const data = await res.json();
  alert(data.message);
  loadCars(); loadDashboard();
}

async function loadMessages() {
  const res = await fetch("?action=fetch_messages");
  const data = await res.json();
  const list = document.getElementById("messageList");
  list.innerHTML = "";
  data.forEach(msg => {
    const div = document.createElement("div");
    div.classList.add("message-box");
    div.innerHTML = `
      <p><strong>${msg.buyer_name || "Buyer"}</strong>: ${msg.message}</p>
      <div class="reply-container">
        <p><em>Seller Reply:</em> ${msg.reply ? msg.reply : "<span style='color:gray'>No reply yet</span>"}</p>
        <textarea id="reply_${msg.id}" placeholder="Type your reply..." style="width:100%;padding:5px;margin-top:5px;"></textarea>
        <button onclick="sendReply(${msg.id})">Send Reply</button>
      </div>
    `;
    list.appendChild(div);
  });
}

async function sendReply(id) {
  const replyText = document.getElementById("reply_" + id).value.trim();
  if (replyText === "") return alert("Please type a reply first!");
  const formData = new FormData();
  formData.append("message_id", id);
  formData.append("reply", replyText);
  const res = await fetch("?action=reply_message", { method: "POST", body: formData });
  const data = await res.json();
  alert(data.message);
  loadMessages();
  checkNotifications();
}

async function checkNotifications() {
  const res = await fetch("?action=check_notifications");
  const data = await res.json();
  const dot = document.getElementById("notificationDot");
  const headerDot = document.getElementById("headerNotificationDot");
  const visible = data.unread > 0 ? "visible" : "hidden";
  dot.style.visibility = visible;
  headerDot.style.visibility = visible;
}
</script>
</body>
</html>