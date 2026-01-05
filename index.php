<?php
// index.php
session_start();

// 1. 設定與連線 (SQLite)
$db_file = __DIR__ . '/database.sqlite';
try {
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // 初始化資料表 (如果不存在)
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (id INTEGER PRIMARY KEY AUTOINCREMENT, sku TEXT, name TEXT, price REAL, stock INTEGER)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (id INTEGER PRIMARY KEY AUTOINCREMENT, total REAL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    
    // 預設資料 (如果空的)
    $chk = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($chk == 0) {
        $pdo->exec("INSERT INTO products (sku, name, price, stock) VALUES ('P001', 'Demo Item', 100, 50)");
    }
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}

// 1.5 登入驗證
$valid_users = ['admin' => '123456']; // HR 帳密
$is_logged_in = isset($_SESSION['user']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (isset($valid_users[$username]) && $valid_users[$username] === $password) {
        $_SESSION['user'] = $username;
        $is_logged_in = true;
        header("Location: index.php");
        exit;
    } else {
        $login_error = "帳號或密碼錯誤";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// 2. 簡單路由
$page = $_GET['page'] ?? 'dashboard';

// 3. 如未登入，顯示登入頁面
if (!$is_logged_in) {
    include 'login.php';
    exit;
}

// 4. 處理 POST (新增/結帳)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($page == 'inventory' && isset($_POST['sku'])) {
        $stmt = $pdo->prepare("INSERT INTO products (sku, name, price, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['sku'], $_POST['name'], $_POST['price'], $_POST['stock']]);
    }
    elseif ($page == 'pos' && isset($_POST['pid'])) {
        $pid = $_POST['pid']; 
        $qty = $_POST['qty'];
        
        // 使用參數化查詢修復 SQL 注入漏洞
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $prod = $stmt->fetch();
        
        if ($prod && $prod['stock'] >= $qty) {
            // 扣庫存
            $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$qty, $pid]);
            // 記帳
            $total = $prod['price'] * $qty;
            $pdo->prepare("INSERT INTO orders (total) VALUES (?)")->execute([$total]);
        }
    }
    header("Location: index.php?page=$page");
    exit;
}

// 6. 讀取數據 (View Data)
$data = [];
if ($page == 'dashboard') {
    $data['sales'] = $pdo->query("SELECT SUM(total) FROM orders")->fetchColumn() ?: 0;
    $data['stock'] = $pdo->query("SELECT SUM(stock) FROM products")->fetchColumn() ?: 0;
    $data['orders'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
} elseif ($page == 'inventory' || $page == 'pos') {
    $data['products'] = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
}

// 7. 載入畫面
include 'layout.php';
?>