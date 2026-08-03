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
            color: #4a3f35;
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
            justify-content: center;
        }

        form {
            width: 100%;
            max-width: 480px;
            background-color: #ffffff;
            border: 1px solid #ead9c8;
            border-radius: 18px;
            padding: 32px 28px;
            box-shadow: 0 8px 24px rgba(150, 120, 90, 0.15);
            height: fit-content;
        }

        form::before {
            content: "🍽 แก้ไขเมนู";
            display: block;
            font-size: 22px;
            font-weight: 700;
            color: #b3654a;
            letter-spacing: 0.3px;
            border-bottom: 2px solid #f0dcc9;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #a67c58;
            margin-bottom: 6px;
            margin-top: 18px;
            letter-spacing: 0.3px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e6dcd0;
            background-color: #fdfaf6;
            color: #4a3f35;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus {
            border-color: #d8a888;
            box-shadow: 0 0 0 3px rgba(216, 168, 136, 0.2);
        }

        select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e6dcd0;
            background-color: #fdfaf6;
            color: #4a3f35;
            font-size: 15px;
            outline: none;
        }

        select:focus {
            border-color: #d8a888;
            box-shadow: 0 0 0 3px rgba(216, 168, 136, 0.2);
        }

        br {
            display: none;
        }

        button {
            width: 100%;
            margin-top: 28px;
            padding: 14px 0;
            border: none;
            border-radius: 30px;
            background: linear-gradient(135deg, #e0a878, #cf8a5f);
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.3px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(207, 138, 95, 0.35);
            transition: all 0.2s;
        }

        button:hover {
            background: linear-gradient(135deg, #eab98a, #dc9a6c);
            box-shadow: 0 6px 16px rgba(207, 138, 95, 0.5);
            transform: translateY(-2px);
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
            <a href="manage_menu.php">จัดการเมนู</a>
        </div>
    </nav>

    <!-- ===== 2) เนื้อหา ===== -->
    <div class="content">

        <?php
        $id = $_GET['id'];
        include "action/connect.php";
        $sql = "SELECT * FROM menus Where menu_id = '$id' ";
        $result = mysqli_query($con, $sql);

        $menu = mysqli_fetch_assoc($result);

        //var_dump($menu);
        ?>

        <form action="action/update_menu.php" method="post">

            <label for="">รหัสเมนู</label>
            <input type="text" name="menu_id" value="<?= $menu ['menu_id'] ?>"> <br>

            <label for="">ชื่อเมนู</label>
            <input type="text" name="menu_name"value="<?= $menu ['menu_name'] ?>"> <br>

            <label for="">ราคา</label>
            <input type="text" name="menu_price"value="<?= $menu ['menu_price'] ?>"> <br>

            <label for="">ภาพ</label>
            <input type="text" name="menu_image"value="<?= $menu ['menu_image'] ?>"> <br>

            <?php 
                include "action/connect.php";
                $sql = "SELECT * FROM manu_types";
                $result = mysqli_query($con,$sql);
            ?>

            <label for="">ประเภทเมนู</label>
            <select name="type_id">
                <?php 
                    foreach($result as $type){
                        ?>
                            <option value="<?= $type["type_id"] ?>" <?= $type["type_id"] == $menu["type_id"] ? "selected" : '' ?> >
                                 <?= $type["type_name"] ?> 
                            </option>
                        <?php
                    }
                ?>
            </select>
            <br>

            <button>บันทึก</button>
        </form>
    </div>

    <!-- ===== 3) Footer ===== -->
    <footer class="footer">
        Phitchaya Anthakhot
    </footer>

</body>
</html>