<?php 
session_start();

// --- Database Connection ---
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "carzone_db";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB connection failed: ".$e->getMessage());
}

// --- Sample buyer session ---
$buyer_id = "23";
$buyer_name = "Jerevin Rod";
$buyer_email = "rod@gmail.com";

// --- Handle AJAX Requests ---
if(isset($_POST['action'])){
    $action = $_POST['action'];

    if($action=="order"){
        $car_id = intval($_POST['car_id']);
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (buyerId, carId, orderDate) VALUES (?, ?, NOW())");
            $stmt->execute([$buyer_id, $car_id]);
            echo json_encode(["status"=>"success","message"=>"Order placed successfully!"]);
        } catch(PDOException $e){
            echo json_encode(["status"=>"error","message"=>"Order failed: ".$e->getMessage()]);
        }
        exit;
    }

    if($action=="sendMessage"){
        $car_id = intval($_POST['car_id']);
        $msg = trim($_POST['message']);
        $rating = trim($_POST['rating']);

        if($msg==""){ echo json_encode(["status"=>"error","message"=>"Message cannot be empty!"]); exit; }

        $stmtSeller = $pdo->prepare("SELECT sellerId FROM car WHERE carId=?");
        $stmtSeller->execute([$car_id]);
        $carData = $stmtSeller->fetch(PDO::FETCH_ASSOC);
        if(!$carData){ echo json_encode(["status"=>"error","message"=>"Car not found!"]); exit; }
        $seller_id = $carData['sellerId'];

        try {
            $stmt = $pdo->prepare("INSERT INTO messages (car_id,seller_id,buyer_id,buyer_name,buyer_email,message,ratings) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$car_id, $seller_id, $buyer_id, $buyer_name, $buyer_email, $msg, $rating]);
            echo json_encode(["status"=>"success","message"=>"Message sent!"]);
        } catch(PDOException $e){
            echo json_encode(["status"=>"error","message"=>"Failed to send message: ".$e->getMessage()]);
        }
        exit;
    }

    if($action=="logout"){
        session_destroy();
        echo json_encode(["status"=>"success","redirect"=>"http://localhost/finals/login.php"]);
        exit;
    }
}

// --- Fetch messages ---
if(isset($_GET['action']) && $_GET['action']=='fetchMessages'){
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE buyer_id=? ORDER BY id ASC");
    $stmt->execute([$buyer_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// --- Fetch notifications ---
if(isset($_GET['action']) && $_GET['action']=='fetchNotifications'){
    $stmt = $pdo->prepare("
        SELECT m.*, c.brand, c.carModel, u.firstName AS seller_first, u.lastName AS seller_last
        FROM messages m
        JOIN users u ON u.userId = m.seller_id
        JOIN car c ON c.carId = m.car_id
        WHERE m.buyer_id=? AND (m.reply IS NOT NULL)
        ORDER BY m.id ASC
    ");
    $stmt->execute([$buyer_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($rows);
    exit;
}

// --- Fetch cars ---
$cars = $pdo->query("SELECT * FROM car")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buyer Dashboard</title>
<style>
/* === Base Styles === */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f5f7fa;color:#333;}
.sidebar{position:fixed;left:0;top:0;width:230px;height:100vh;background:#1E2A38;color:#fff;padding:25px;box-shadow:2px 0 6px rgba(0,0,0,0.2);}
.sidebar h2{text-align:center;margin-bottom:25px;color:#00aaff;font-weight:600;}
.sidebar ul{list-style:none;}
.sidebar ul li{padding:12px 15px;margin:8px 0;border-radius:6px;cursor:pointer;transition:0.3s;}
.sidebar ul li:hover{background:#00aaff;}
.main{margin-left:230px;padding:25px;}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;background:#fff;padding:15px 20px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.05);}
.header button{padding:8px 14px;border:none;background:#00aaff;color:#fff;border-radius:6px;cursor:pointer;transition:0.3s;}
.header button:hover{background:#0088cc;}
.section{display:none;}
.section-title{font-size:18px;margin-bottom:15px;color:#1E2A38;}

/* === Car Browse Styles === */
.search-bar{display:flex;margin-bottom:20px;gap:10px;}
.search-bar input{flex:1;padding:10px 12px;border:1px solid #ccc;border-radius:8px;}
.search-bar button{padding:10px 15px;background:#00aaff;color:#fff;border:none;border-radius:8px;cursor:pointer;transition:0.3s;}
.search-bar button:hover{background:#0088cc;}
.car-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:25px;}
.car-card{background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 12px rgba(0,0,0,0.08);transition:transform 0.2s ease;}
.car-card:hover{transform:translateY(-3px);}
.car-card-content h3{margin-bottom:8px;color:#1E2A38;}
.car-card-content p{color:#666;margin-bottom:8px;}
.price{font-weight:bold;color:#00aaff;margin-bottom:10px;font-size:15px;}
.car-card-content button{padding:10px 15px;border:none;background:#00aaff;color:#fff;border-radius:6px;cursor:pointer;font-weight:500;transition:0.3s;}
.car-card-content button:hover{background:#0088cc;}
.message-input{display:flex;flex-wrap:wrap;margin-top:12px;gap:8px;}
.message-input input{flex:2;padding:8px;border:1px solid #ccc;border-radius:6px;}
.message-input select{flex:1;padding:8px;border:1px solid #ccc;border-radius:6px;}
.message-input button{background:#1E90FF;color:white;border:none;border-radius:6px;padding:8px 14px;cursor:pointer;font-weight:500;transition:0.3s;}
.message-input button:hover{background:#0066d6;}

/* === Messages & Notifications Clean Layout === */
.messages, .notifications{background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08); max-height:500px; overflow-y:auto;}
.message-item, .notification-item{margin-bottom:12px;display:flex;flex-direction:column;word-wrap:break-word;}
.message-item.buyer, .notification-bubble.buyer{background:#d1f0f8; align-self:flex-end; border-radius:12px 12px 0 12px; padding:10px;}
.message-item.seller, .notification-bubble.seller{background:#fff3cd; align-self:flex-start; border-radius:12px 12px 12px 0; padding:10px;}
.message-item .ratings, .notification-bubble .ratings{padding:3px 8px;border-radius:6px;font-size:12px;color:#fff;margin-top:5px;display:inline-block;}
.r-Excellent{background:#28a745;}
.r-Good{background:#17a2b8;}
.r-Fair{background:#ffc107;color:#000;}
.r-Poor{background:#dc3545;}
.notifications .reply-input-container{display:flex;gap:5px;margin-top:5px;}
.notifications .reply-input-container input{flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;}
.notifications .reply-input-container button{padding:6px 10px;background:#00aaff;color:white;border:none;border-radius:6px;cursor:pointer;}
.notifications .reply-input-container button:hover{background:#0066d6;}

/* === Mobile Responsive === */
@media(max-width:768px){
    .sidebar{width:100%;height:auto;position:relative;}
    .main{margin-left:0;padding:15px;}
    .search-bar{flex-direction:column;}
    .message-input{flex-direction:column;}
    .message-input input, .message-input select, .message-input button{width:100%;}
    .car-list{grid-template-columns:1fr;}
}
</style>
</head>
<body>
<div class="sidebar">
<h2>CarZone</h2>
<ul>
<li onclick="showSection('browse')">Browse Cars</li>
<li onclick="showSection('messages')">Your Messages</li>
<li onclick="showSection('notifications')">Notif from Seller</li>
</ul>
</div>

<div class="main">
<div class="header">
<h1>Buyer Dashboard</h1>
<button onclick="confirmLogout()">Logout</button>
</div>

<!-- Browse Cars -->
<div id="browse" class="section" style="display:block;">
<div class="search-bar">
<input type="text" id="searchInput" placeholder="Search cars...">
<button onclick="searchCars()">Search</button>
</div>
<div class="car-list">
<?php foreach($cars as $car): ?>
<div class="car-card">
<div class="car-card-content">
<h3><?= htmlspecialchars($car['carModel']) ?></h3>
<p><?= htmlspecialchars($car['brand']) ?> - Year <?= $car['year'] ?></p>
<div class="price">₱<?= number_format($car['price']) ?></div>
<button onclick="orderCar(<?= $car['carId'] ?>)">Order</button>
<div class="message-input">
<input type="text" id="msg_<?= $car['carId'] ?>" placeholder="Send message to seller">
<select id="rating_<?= $car['carId'] ?>">
<option value="">Select Rating</option>
<option value="Excellent">Excellent</option>
<option value="Good">Good</option>
<option value="Fair">Fair</option>
<option value="Poor">Poor</option>
</select>
<button onclick="sendMessage(<?= $car['carId'] ?>)">Send</button>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
</div>

<!-- Messages -->
<div id="messages" class="section">
<div class="section-title">Messages</div>
<div class="messages" id="messageContainer"></div>
</div>

<!-- Notifications -->
<div id="notifications" class="section">
<div class="section-title">Notifications</div>
<div class="notifications"></div>
</div>

<script>
function showSection(sec){document.querySelectorAll('.section').forEach(s=>s.style.display='none');document.getElementById(sec).style.display='block';}
function orderCar(id){fetch('Buyerdashboard.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`action=order&car_id=${id}`}).then(r=>r.json()).then(d=>alert(d.message));}
function sendMessage(car){
let msg=document.getElementById('msg_'+car).value.trim();
let rating=document.getElementById('rating_'+car).value;
if(msg===''){alert('Message cannot be empty!'); return;}
fetch('Buyerdashboard.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`action=sendMessage&car_id=${car}&message=${encodeURIComponent(msg)}&rating=${rating}`})
.then(r=>r.json()).then(d=>{
alert(d.message);
if(d.status==='success'){
document.getElementById('msg_'+car).value='';
document.getElementById('rating_'+car).value='';
fetchMessages();
fetchNotifications();
}
});
}
function searchCars(){const q=document.getElementById('searchInput').value.toLowerCase();document.querySelectorAll('.car-card').forEach(c=>{const m=c.querySelector('h3').innerText.toLowerCase();const b=c.querySelector('p').innerText.toLowerCase();c.style.display=(m.includes(q)||b.includes(q))?'flex':'none';});}
function confirmLogout(){if(confirm("Are you sure you want to logout?")){fetch('Buyerdashboard.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`action=logout`}).then(r=>r.json()).then(d=>{window.location.href=d.redirect;});}}

// --- Fetch Messages ---
function fetchMessages(){
    fetch('Buyerdashboard.php?action=fetchMessages')
    .then(r=>r.json())
    .then(data=>{
        const container=document.getElementById('messageContainer');
        container.innerHTML='';
        data.forEach(msg=>{
            const div=document.createElement('div');
            div.className='message-item '+(msg.buyer_id==<?= $buyer_id ?> ? 'buyer' : 'seller');
            div.innerHTML=`<strong>${msg.buyer_name}</strong><p>${msg.message}</p>`+(msg.ratings?`<span class="ratings r-${msg.ratings}">${msg.ratings}</span>`:'');
            container.appendChild(div);
        });
        container.scrollTop=container.scrollHeight;
    });
}

// --- Fetch Notifications ---
function fetchNotifications(){
    fetch('Buyerdashboard.php?action=fetchNotifications')
    .then(r=>r.json())
    .then(data=>{
        const container=document.querySelector('.notifications');
        container.innerHTML='';
        if(data.length===0){container.innerHTML='<p style="text-align:center;color:#666;">No replies yet.</p>'}
        else{
            data.forEach(note=>{
                const div=document.createElement('div');
                div.className='notification-item';
                div.innerHTML=`
                  <div class="notification-bubble seller">
                    <strong>${note.seller_first} ${note.seller_last}</strong> replied about <em>${note.brand} ${note.carModel}</em>
                    <p>${note.reply}</p>
                  </div>
                  <div class="reply-input-container">
                    <input type="text" id="reply_msg_${note.car_id}" placeholder="Type your reply">
                    <button onclick="sendNotificationReply(${note.car_id})">Send</button>
                  </div>
                `;
                container.appendChild(div);
            });
        }
    });
}
function sendNotificationReply(carId){
    const msg=document.getElementById(`reply_msg_${carId}`).value.trim();
    if(msg===''){alert('Message cannot be empty!'); return;}
    fetch('Buyerdashboard.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`action=sendMessage&car_id=${carId}&message=${encodeURIComponent(msg)}&rating=`
    }).then(r=>r.json()).then(d=>{
        alert(d.message);
        if(d.status==='success'){
            document.getElementById(`reply_msg_${carId}`).value='';
            fetchMessages();
            fetchNotifications();
        }
    });
}

// --- Auto-refresh every 15 seconds ---
setInterval(fetchMessages,15000);
setInterval(fetchNotifications,15000);
fetchMessages();
fetchNotifications();
</script>
</body>
</html>
