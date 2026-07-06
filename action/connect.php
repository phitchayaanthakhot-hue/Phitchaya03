<?php
//  ที่อยู่ฐานม ชื่อผู้ใช้ , รหัส,ชื่อฐาน
$con = mysqli_connect("localhost","root","","kfc_db");

// ทดสอบการเชื่อมต่อ
// $con = true
// $con = false

if(!$con){
    die("เชื่อมต่อไม่สำเร็จ");
}
//echo "เชื่อมต่อสำเร็จ";