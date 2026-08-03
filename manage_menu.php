<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style>
    * {
        box-sizing: border-box;
    }

    html, body {
        height: 100%;
        margin: 0;
    }

    body {
        font-family: "Segoe UI", "Tahoma", sans-serif;
        background: #f2ebe1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        color: #4a3f35;
    }

    /* ===== Navbar ===== */
    .navbar {
        background: linear-gradient(135deg, #e0a878, #cf8a5f);
        padding: 16px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 12px rgba(150, 120, 90, 0.2);
    }

    .navbar .brand {
        color: #ffffff;
        font-size: 20px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .navbar .nav-links {
        display: flex;
        gap: 10px;
    }

    .navbar .nav-links a {
        text-decoration: none;
        color: #fff5ec;
        background: rgba(255, 255, 255, 0.15);
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .navbar .nav-links a:hover {
        background: rgba(255, 255, 255, 0.3);
        color: #ffffff;
    }

    .navbar .nav-links a.active {
        background: #ffffff;
        color: #b3654a;
    }

    /* ===== Content ===== */
    .content {
        flex: 1;
        padding: 30px;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #f0dcc9;
        padding-bottom: 16px;
    }

    .top-bar h1 {
        color: #b3654a;
        font-size: 26px;
        letter-spacing: 0.3px;
        margin: 0;
        font-weight: 700;
    }

    .top-bar h1::before {
        content: "🍽 ";
    }

    .add-btn {
        text-decoration: none;
        color: #fff;
        background: linear-gradient(135deg, #e0a878, #cf8a5f);
        padding: 10px 22px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 0.3px;
        box-shadow: 0 4px 12px rgba(207, 138, 95, 0.35);
        transition: all 0.2s;
    }

    .add-btn:hover {
        background: linear-gradient(135deg, #eab98a, #dc9a6c);
        box-shadow: 0 6px 16px rgba(207, 138, 95, 0.5);
        transform: translateY(-2px);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

    .menu-card {
        background-color: #ffffff;
        border: 1px solid #ead9c8;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(150, 120, 90, 0.15);
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 22px rgba(150, 120, 90, 0.25);
    }

    .menu-card .img-wrap {
        background-color: #fdfaf6;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 10px;
    }

    .menu-card img {
        width: 100%;
        height: 160px;
        object-fit: contain;
    }

    .menu-card .info {
        padding: 14px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .menu-card .menu-id {
        font-size: 12px;
        color: #b09880;
        margin-bottom: 4px;
    }

    .menu-card .menu-name {
        font-size: 17px;
        font-weight: bold;
        margin-bottom: 6px;
        color: #4a3f35;
    }

    .menu-card .menu-type {
        font-size: 12px;
        color: #fff;
        background-color: #cf8a5f;
        display: inline-block;
        padding: 3px 10px;
        border-radius: 10px;
        margin-bottom: 10px;
        width: fit-content;
        font-weight: 600;
    }

    .menu-card .menu-price {
        font-size: 20px;
        font-weight: bold;
        color: #b3654a;
        margin-top: auto;
        margin-bottom: 12px;
    }

    .menu-card .actions {
        display: flex;
        gap: 8px;
    }

    .menu-card .actions a {
        flex: 1;
        text-align: center;
        text-decoration: none;
        color: #fff;
        padding: 8px 0;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
        transition: background-color 0.2s;
    }

    .menu-card .actions a[href*="edit"] {
        background-color: #7ba7bc;
    }

    .menu-card .actions a[href*="edit"]:hover {
        background-color: #6390a6;
    }

    .menu-card .actions a[href*="delete"] {
        background-color: #cf8a5f;
    }

    .menu-card .actions a[href*="delete"]:hover {
        background-color: #b3714a;
    }

    /* ===== Footer ===== */
    .footer {
        background: #4a3f35;
        color: #f2ebe1;
        text-align: center;
        padding: 16px 20px;
        font-size: 14px;
        letter-spacing: 0.3px;
    }
</style>
</head>
<body>

<!-- ===== 1) Navbar ===== -->
<nav class="navbar">
    <div class="brand">🍽 Menu App</div>
    <div class="nav-links">
        <a href="index.php">รายการเมนู</a>
        <a href="manage_menu.php" class="active">จัดการเมนู</a>
    </div>
</nav>

<!-- ===== 2) เนื้อหา ===== -->
<div class="content">

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include "action/connect.php";

$sql = "SELECT * FROM menus";
$result = mysqli_query($con, $sql);
?>

<div class="top-bar">
    <h1>จัดการเมนูอาหาร</h1>
    <a href="add_menu.php" class="add-btn">+ เพิ่มเมนู</a>
</div>

<div class="menu-grid">
<?php
foreach($result as $menu){
?>
    <div class="menu-card">
        <div class="img-wrap">
            <img src="<?= $menu["menu_image"] ?>" alt="">
        </div>
        <div class="info">
            <div class="menu-id">รหัส #<?= $menu["menu_id"] ?></div>
            <div class="menu-name"><?= $menu["menu_name"] ?></div>
            <div class="menu-type">ประเภท: <?= $menu["type_id"] ?></div>
            <div class="menu-price"><?= number_format($menu["menu_price"], 2) ?> บาท</div>
            <div class="actions">
                <a href="edit_menu.php?id=<?= $menu["menu_id"]?>">แก้ไข</a>
                <a href="action/delete_menu.php?id=<?= $menu["menu_id"]?>">ลบ</a>
            </div>
        </div>
    </div>
<?php
}
?>
</div>

</div>

<!-- ===== 3) Footer ===== -->
<footer class="footer">
    Phitchaya Anthakhot
</footer>

</body>
</html>