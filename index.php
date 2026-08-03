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
            font-family: 'Sarabun', 'Segoe UI', Tahoma, sans-serif;
            background: #f2ebe1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(150, 120, 90, 0.15);
            border: 1px solid #ead9c8;
        }

        thead {
            background: linear-gradient(135deg, #e0a878, #cf8a5f);
        }

        thead th {
            color: #ffffff;
            padding: 16px 12px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            border: none;
        }

        tbody tr {
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        tbody tr:nth-child(even) {
            background-color: #fdfaf6;
        }

        tbody tr:hover {
            background-color: #f6e9db;
            transform: scale(1.01);
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #f0e2cf;
            font-size: 15px;
            color: #4a3f35;
            vertical-align: middle;
        }

        td img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(150, 120, 90, 0.2);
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
            <a href="index.php" class="active">รายการเมนู</a>
            <a href="add_menu.php">ประเภทเมนู</a>
        </div>
    </nav>

    <!-- ===== 2) เนื้อหา ===== -->
    <div class="content">

        <?php 
        //แสดง error

// Report all PHP errors
error_reporting(E_ALL);

// Force errors to be displayed on the screen
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
            include "action/connect.php";
            $sql = "SELECT * FROM menus";

            $result = mysqli_query($con,$sql);

           // var_dump($result)
        ?>

        <table border=1>
            <thead >
                <th>รหัสเมนู</th>
                <th>ชื่อเมนู</th>
                <th>ราคา</th>
                <th>ภาพ</th>
                <th>ประเภท</th>
            </thead>

            <?php 
                foreach($result as $menu){
                    ?>
                        <tr>
                            <td><?=$menu["menu_id"] ?></td>
                            <td><?=$menu["menu_name"] ?></td>
                            <td><?=$menu["menu_price"] ?></td>
                            <td>
                                <img
                                src="<?= $menu["menu_image"] ?>"
                                alt=""   
                                <style="width: 200px;">

                                </td>
                            <td><?=$menu["type_id"] ?></td>
                        </tr>
                    <?php
                }
            ?>

            <a href="manage_menu.php" style="
      display: inline-block;
      padding: 8px 16px;
      background-color: #cf8a5f;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-family: sans-serif;
    ">ไปหน้า manage </a>

        </table>

    </div>

    <!-- ===== 3) Footer ===== -->
    <footer class="footer">
        Phitchaya Anthakhot
    </footer>

</body>
</html>