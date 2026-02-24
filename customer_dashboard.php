<?php
session_start();
include 'db.php';

// --- LOGIC Y'URURIMI ---
if (isset($_GET['lang'])) { $_SESSION['lang'] = $_GET['lang']; }
$lang = $_SESSION['lang'] ?? 'rw';

$texts = [
    'rw' => [
        'home' => 'Irembo', 'store' => 'Gura Imiti', 'orders' => 'Amagura yanjye', 
        'upload' => 'Ohereza urupapuro', 'cart' => 'Igitebo', 'welcome' => 'Kaze neza',
        'search' => 'Shaka umuti...', 'checkout' => 'Ishyura ubu', 'empty' => 'Igitebo kirimo ubusa',
        'points' => 'Amanota', 'delivery' => 'Igeza mu rugo', 'total' => 'Hose hamwe',
        'logout' => 'Sohoka' // Iri jambo naryo ryari ribura
    ],
    'en' => [
        'home' => 'Home', 'store' => 'Pharmacy Store', 'orders' => 'My Orders', 
        'upload' => 'Upload Prescription', 'cart' => 'Cart', 'welcome' => 'Welcome back',
        'search' => 'Search medicine...', 'checkout' => 'Checkout Now', 'empty' => 'Your cart is empty',
        'points' => 'Loyalty Points', 'delivery' => 'Delivery Status', 'total' => 'Grand Total',
        'logout' => 'Logout' // Iri jambo naryo ryari ribura
    ]
];

$t = $texts[$lang];

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php"); exit();
}

$user_id = $_SESSION['user_id'];
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>Customer Pro Dashboard</title>
    <!-- Offline Assets -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/all.min.css"> 
    <style>
        html { scroll-behavior: smooth; }
        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .active-tab { display: block; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .cart-badge { background: #e74c3c; color: white; padding: 2px 8px; border-radius: 50%; font-size: 12px; }
        .nav-link { cursor: pointer; display: flex; align-items: center; justify-content: space-between; padding: 12px; color: white; text-decoration: none; transition: 0.3s; }
        .nav-link:hover { background: rgba(255,255,255,0.1); border-radius: 8px; }
        
        .med-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .med-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 style="color: #2ecc71;"><i class="fas fa-heartbeat"></i> PATIENT PRO</h2>
    
    <div style="font-size: 12px; margin-bottom: 20px; background: rgba(255,255,255,0.1); padding: 10px; border-radius: 8px;">
        <i class="fas fa-language"></i> Language:<br>
        <a href="?lang=rw" style="color:<?php echo $lang=='rw'?'#2ecc71':'white';?>; text-decoration:none;">RW</a> | 
        <a href="?lang=en" style="color:<?php echo $lang=='en'?'#2ecc71':'white';?>; text-decoration:none;">EN</a>
    </div>

    <p><i class="fas fa-user-circle"></i> <?php echo $_SESSION['username']; ?></p>
    <hr style="border: 0.1px solid rgba(255,255,255,0.1);">
    
    <a class="nav-link" onclick="showTab('home')"><span><i class="fas fa-home"></i> <?php echo $t['home']; ?></span></a>
    <a class="nav-link" onclick="showTab('store')"><span><i class="fas fa-store"></i> <?php echo $t['store']; ?></span></a>
    <a class="nav-link" onclick="showTab('cart-view')">
        <span><i class="fas fa-shopping-cart"></i> <?php echo $t['cart']; ?></span>
        <span class="cart-badge"><?php echo $cart_count; ?></span>
    </a>
    <a class="nav-link" onclick="showTab('orders')"><span><i class="fas fa-receipt"></i> <?php echo $t['orders']; ?></span></a>
    <a class="nav-link" onclick="showTab('upload')"><span><i class="fas fa-file-upload"></i> <?php echo $t['upload']; ?></span></a>
    
    <hr style="border: 0.1px solid rgba(255,255,255,0.1);">
    <a href="logout.php" style="color: #ff7675; text-decoration:none;"><i class="fas fa-power-off"></i> <?php echo $t['logout']; ?></a>
</div>

<div class="main-content">

    <!-- 1. IREMBO (HOME) -->
    <div id="home" class="tab-content active-tab card">
        <h1 style="color: #27ae60;"><?php echo $t['welcome']; ?>, <?php echo $_SESSION['username']; ?>!</h1>
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; background: #e3fcef; padding: 20px; border-radius: 10px; min-width: 200px;">
                <h3><i class="fas fa-star"></i> <?php echo $t['points']; ?></h3>
                <p style="font-size: 24px; font-weight: bold; color: #27ae60;">480 PTS</p>
            </div>
            <div style="flex: 1; background: #f0f7ff; padding: 20px; border-radius: 10px; min-width: 200px;">
                <h3><i class="fas fa-truck"></i> <?php echo $t['delivery']; ?></h3>
                <p>Nta kintu kiri mu nzira ubu.</p>
            </div>
        </div>
    </div>

    <!-- 2. GURA IMITI (STORE) -->
    <div id="store" class="tab-content card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3><i class="fas fa-pills"></i> <?php echo $t['store']; ?></h3>
            <input type="text" id="medSearch" onkeyup="searchMedicine()" placeholder="<?php echo $t['search']; ?>" style="width: 300px; padding: 10px; border-radius: 20px; border: 1px solid #ddd;">
        </div>
        <div class="med-grid">
            <?php
            $med_res = mysqli_query($conn, "SELECT * FROM medicines WHERE stock_qty > 0");
            while($med = mysqli_fetch_assoc($med_res)):
            ?>
            <div class="med-card card" style="text-align: center; border: 1px solid #eee;">
                <i class="fas fa-capsules" style="font-size: 40px; color: #2ecc71;"></i>
                <h4><?php echo $med['name']; ?></h4>
                <p style="font-weight: bold; color: #27ae60;"><?php echo number_format($med['price']); ?> RWF</p>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="med_id" value="<?php echo $med['id']; ?>">
                    <input type="hidden" name="med_name" value="<?php echo $med['name']; ?>">
                    <input type="hidden" name="med_price" value="<?php echo $med['price']; ?>">
                    <button type="submit" name="add_to_cart" class="btn" style="width: 100%;"><i class="fas fa-cart-plus"></i> Ongeramo</button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- 3. IGITEBO (CART VIEW) - KOKOSOYE -->
    <div id="cart-view" class="tab-content card">
        <h3><i class="fas fa-shopping-basket"></i> <?php echo $t['cart']; ?></h3>
        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
            <table>
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th>Umuti / Item</th>
                        <th>Igiciro / Price</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_to_pay = 0;
                    foreach($_SESSION['cart'] as $item): 
                        $total_to_pay += $item['price'];
                    ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo number_format($item['price']); ?> RWF</td>
                        <td style="text-align: center;">
                            <a href="cart.php?action=delete&id=<?php echo $item['id']; ?>" style="color: #e74c3c;"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="margin-top: 20px; text-align: right; padding: 20px; background: #f9f9f9; border-radius: 8px;">
                <h4 style="margin: 0 0 10px 0;"><?php echo $t['total']; ?>: <span style="color: #27ae60;"><?php echo number_format($total_to_pay); ?> RWF</span></h4>
                <a href="process_checkout.php" class="btn" style="background: #27ae60; text-decoration: none; padding: 12px 25px; display: inline-block;">
                    <i class="fas fa-check-circle"></i> <?php echo $t['checkout']; ?>
                </a>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 50px;">
                <i class="fas fa-shopping-cart fa-3x" style="color: #ddd; margin-bottom: 15px;"></i>
                <p style="color: #999;"><?php echo $t['empty']; ?></p><br>
                <button onclick="showTab('store')" class="btn">Jya mu duka</button>
            </div>
        <?php endif; ?>
    </div>

    <!-- 4. AMAGURA YANJYE (ORDERS) -->
    <div id="orders" class="tab-content card">
        <h3><i class="fas fa-history"></i> <?php echo $t['orders']; ?></h3>
        <table>
            <tr style="background: #f8f9fa;">
                <th>Order ID</th><th>Date</th><th>Total</th><th>Status</th><th>Invoice</th>
            </tr>
            <?php
            $order_res = mysqli_query($conn, "SELECT * FROM orders WHERE customer_id = $user_id ORDER BY id DESC");
            while($o = mysqli_fetch_assoc($order_res)):
            ?>
            <tr>
                <td>#INV-<?php echo $o['id']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($o['order_date'])); ?></td>
                <td style="font-weight: bold;"><?php echo number_format($o['total_price']); ?> RWF</td>
                <td><span class="status <?php echo $o['status']; ?>" style="padding: 4px 8px; border-radius: 20px; font-size: 11px;"><?php echo strtoupper($o['status']); ?></span></td>
                <td><a href="invoice.php?order_id=<?php echo $o['id']; ?>" style="color: #27ae60;"><i class="fas fa-file-pdf"></i></a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- 5. OHEREZA URUPAPURO -->
    <div id="upload" class="tab-content card">
        <h3><i class="fas fa-file-upload"></i> <?php echo $t['upload']; ?></h3>
        <form action="uploads.php" method="POST" enctype="multipart/form-data">
            <p>Upload a photo of your doctor's prescription:</p>
            <input type="file" name="prescription" required style="margin-bottom: 20px;"><br>
            <button type="submit" class="btn">Ohereza Urupapuro</button>
        </form>
    </div>

</div>

<script>
function showTab(tabId) {
    let contents = document.getElementsByClassName('tab-content');
    for (let content of contents) { content.classList.remove('active-tab'); }
    document.getElementById(tabId).classList.add('active-tab');
    localStorage.setItem('lastTab', tabId);
}

window.onload = function() {
    let lastTab = localStorage.getItem('lastTab') || 'home';
    showTab(lastTab);
}

function searchMedicine() {
    let input = document.getElementById('medSearch').value.toLowerCase();
    let cards = document.getElementsByClassName('med-card');
    for (let i = 0; i < cards.length; i++) {
        let name = cards[i].getElementsByTagName('h4')[0].innerText.toLowerCase();
        cards[i].style.display = name.includes(input) ? "" : "none";
    }
}
</script>
</body>
</html>
