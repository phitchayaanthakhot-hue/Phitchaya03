<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: 'Sarabun', 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #fdf6e3 0%, #f7e9d7 100%);
            margin: 0;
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
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        thead {
            background: linear-gradient(135deg, #e67e22, #d35400);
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
            background-color: #fffaf3;
        }

        tbody tr:hover {
            background-color: #fdebd0;
            transform: scale(1.01);
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #f0e2cf;
            font-size: 15px;
            color: #4a3b2a;
            vertical-align: middle;
        }

        td img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .nav-buttons {
            width: 100%;
            max-width: 900px;
            margin: 0 auto 28px auto;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            padding: 8px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        .nav-buttons a {
            text-decoration: none;
            color: #a15a1a;
            background: #fdf1e0;
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .nav-buttons a:hover {
            background: #fdebd0;
            color: #d35400;
        }

        .nav-buttons a.active {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(211, 84, 0, 0.35);
        }
    </style>
</head>
<body>

    <div class="nav-buttons">
        <a href="index.php" class="active">รายการเมนู</a>
        <a href="menu_type.php">ประเภทเมนู</a>
    </div>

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
    </table>

</body>
</html>