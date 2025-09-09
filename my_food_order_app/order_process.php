<?php
// ตั้งค่า Zone Time เป็น Asia/Bangkok สำหรับเวลาปัจจุบันที่ถูกต้องในประเทศไทย
date_default_timezone_set('Asia/Bangkok');

// --- 1. ตรวจสอบว่ามีการส่งข้อมูลแบบ POST มาหรือไม่ ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 2. รับข้อมูลจากฟอร์มและทำความสะอาดข้อมูล (Sanitize) ---
    // การทำความสะอาดข้อมูลช่วยป้องกัน Cross-Site Scripting (XSS)
    // และปัญหาด้านความปลอดภัยอื่นๆ

    // ข้อมูลโต๊ะและลูกค้า
    // รับค่าแถวและแปลงเป็น integer เพื่อความชัวร์ (ถ้าใช้ในเชิงคณิต)
    // แต่ถ้าแค่แสดงผล ก็ไม่จำเป็นต้องแปลงก็ได้
    $table_row = (int)($_POST['table_row'] ?? 0); 
    $table_number = (int)($_POST['table_number'] ?? 0); // รับค่าหมายเลขโต๊ะเป็น integer
    $customer_count = (int)($_POST['customer_count'] ?? 0); // รับจำนวนลูกค้าเป็น integer

    // ข้อมูลการสั่งอาหาร
    $order_items = [];
    // กำหนดราคาของแต่ละเมนู (ควรตรงกับที่กำหนดใน JavaScript ใน index.php)
    $menu_prices = [
        'qty_thai_fried_rice' => 129,     // ราคาข้าวผัดกะเพราไก่
        'qty_green_curry' => 129,        // ราคาแกงเขียวหวานไก่
        'qty_pad_thai' => 159,           // ราคาผัดไทยกุ้งสด
        'qty_chicken_satay' => 80,       // ราคาไก่สะเต๊ะ (ชุดเล็ก)
        'qty_mango_sticky_rice' => 119   // ราคาข้าวเหนียวมะม่วง
    ];

    // Map ชื่อ field ในฟอร์มกับชื่อเมนูที่แสดง
    $menu_map_display_name = [
        'qty_thai_fried_rice' => 'ข้าวผัดกะเพราไก่',
        'qty_green_curry' => 'แกงเขียวหวานไก่',
        'qty_pad_thai' => 'ผัดไทยกุ้งสด',
        'qty_chicken_satay' => 'ไก่สะเต๊ะ (ชุดเล็ก)',
        'qty_mango_sticky_rice' => 'ข้าวเหนียวมะม่วง'
    ];

    $subtotal = 0; // เริ่มต้นราคารวมของอาหารเป็น 0

    // วนลูปเพื่อดึงข้อมูลจำนวนและคำนวณราคารวม
    foreach ($menu_prices as $item_field_name => $price) {
        $quantity = (int)($_POST[$item_field_name] ?? 0); // ดึงค่าจำนวนมาเสมอ

        // ถ้าปริมาณที่ส่งมามีค่ามากกว่า 0 ถือว่ามีการสั่งรายการนั้น
        if ($quantity > 0) {
            $item_total = $quantity * $price;
            $order_items[] = [
                'name' => $menu_map_display_name[$item_field_name],
                'quantity' => $quantity,
                'price' => $price,
                'item_total' => $item_total
            ];
            $subtotal += $item_total; // เพิ่มราคารวมของแต่ละรายการเข้าใน subtotal
        }
    }

    // กำหนดค่าธรรมเนียมการประมวลผล (ควรตรงกับที่กำหนดใน JavaScript ใน index.php)
    $processing_fee = 20; // สมมติค่าธรรมเนียม 20 บาท

    // คำนวณราคารวมทั้งหมด
    $grand_total = $subtotal + $processing_fee;

    // ข้อความพิเศษ
    $special_requests = htmlspecialchars(trim($_POST['special_requests'] ?? ''));

    // --- 3. สร้างข้อมูลสรุปการสั่งซื้อ ---
    $order_summary = "<h2>สรุปการสั่งซื้อของคุณ</h2>";
    $order_summary .= "<p><strong>วันที่และเวลาที่สั่ง:</strong> " . date('Y-m-d H:i:s') . "</p>";
    $order_summary .= "<hr>";

    $order_summary .= "<h3>ข้อมูลโต๊ะ:</h3>";
    $order_summary .= "<p><strong>แถวโต๊ะ:</strong> " . ($table_row > 0 ? $table_row : 'ไม่ได้ระบุ') . "</p>"; // แสดงแถวโต๊ะ
    $order_summary .= "<p><strong>หมายเลขโต๊ะ:</strong> " . ($table_number > 0 ? $table_number : 'ไม่ได้ระบุ') . "</p>";
    $order_summary .= "<p><strong>จำนวนลูกค้า:</strong> " . ($customer_count > 0 ? $customer_count . ' ท่าน' : 'ไม่ได้ระบุ') . "</p>";
    $order_summary .= "<hr>";

    $order_summary .= "<h3>รายการอาหารที่สั่ง:</h3>";
    if (!empty($order_items)) {
        $order_summary .= "<table style='width:100%; border-collapse: collapse; margin-bottom: 15px;'>";
        $order_summary .= "<thead><tr><th style='border: 1px solid #ddd; padding: 8px; text-align: left; background-color: #f2f2f2;'>รายการ</th><th style='border: 1px solid #ddd; padding: 8px; text-align: center; background-color: #f2f2f2;'>จำนวน</th><th style='border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #f2f2f2;'>ราคาต่อหน่วย</th><th style='border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #f2f2f2;'>รวม</th></tr></thead>";
        $order_summary .= "<tbody>";
        foreach ($order_items as $item) {
            $order_summary .= "<tr>";
            $order_summary .= "<td style='border: 1px solid #ddd; padding: 8px; text-align: left;'>" . $item['name'] . "</td>";
            $order_summary .= "<td style='border: 1px solid #ddd; padding: 8px; text-align: center;'>" . $item['quantity'] . "</td>";
            $order_summary .= "<td style='border: 1px solid #ddd; padding: 8px; text-align: right;'>" . number_format($item['price'], 2) . " บาท</td>";
            $order_summary .= "<td style='border: 1px solid #ddd; padding: 8px; text-align: right;'>" . number_format($item['item_total'], 2) . " บาท</td>";
            $order_summary .= "</tr>";
        }
        $order_summary .= "</tbody></table>";
    } else {
        $order_summary .= "<p><em>ไม่มีรายการอาหารใดๆ ที่ถูกเลือกในแบบฟอร์มเลย หรือเลือกเป็น 0 ทั้งหมด</em></p>";
    }
    $order_summary .= "<hr>";

    // แสดงราคารวมและค่าธรรมเนียม
    $order_summary .= "<h3>สรุปยอดชำระ:</h3>";
    $order_summary .= "<p><strong>ยอดรวมค่าอาหาร:</strong> " . number_format($subtotal, 2) . " บาท</p>";
    $order_summary .= "<p><strong>ค่าธรรมเนียมการประมวลผล:</strong> " . number_format($processing_fee, 2) . " บาท</p>";
    $order_summary .= "<p style='font-size: 1.2em; font-weight: bold; color: #d32f2f;'><strong>ยอดชำระทั้งหมด:</strong> " . number_format($grand_total, 2) . " บาท</p>";
    $order_summary .= "<hr>";
    
    if (!empty($special_requests)) {
        $order_summary .= "<h3>ข้อความพิเศษ/คำแนะนำเพิ่มเติม:</h3>";
        $order_summary .= "<p>" . $special_requests . "</p>";
        $order_summary .= "<hr>";
    }

    // --- 4. แสดงผลสรุปการสั่งซื้อให้ลูกค้าเห็น ---
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยืนยันการสั่งซื้อ</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e0f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #333;
            background-image: url('Menu.jpg'); /* กำหนดรูปภาพ Menu.jpg เป็นพื้นหลัง */
            background-size: cover; /* ทำให้รูปภาพครอบคลุมพื้นที่ทั้งหมดของ body */
            background-position: center; /* จัดตำแหน่งรูปภาพให้อยู่ตรงกลาง */
            background-attachment: fixed; /* ทำให้รูปภาพพื้นหลังคงที่เมื่อ scroll หน้าจอ */
             background-image: url('Menu.png'); /* ระบุพาธของรูปภาพ */
            background-size: cover; /* ทำให้รูปภาพขยายเต็มพื้นที่และครอบคลุม */
            background-position: center; /* จัดตำแหน่งรูปภาพให้อยู่ตรงกลาง */
            background-attachment: fixed; /* ทำให้รูปภาพพื้นหลังคงที่เมื่อเลื่อนหน้าจอ */
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 550px;
            box-sizing: border-box;
            border: 1px solid #cfd8dc;
            text-align: left;
        }
        h2 {
            text-align: center;
            color: #00796b;
            margin-bottom: 25px;
            font-size: 2.2em;
            font-weight: 700;
        }
        h3 {
            color: #00838f;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 1px dashed #4dd0e1;
            padding-bottom: 5px;
        }
        p {
            margin-bottom: 10px;
            color: #555;
        }
        strong {
            color: #00796b;
        }
        ul {
            list-style-type: disc;
            padding-left: 25px;
        }
        li {
            margin-bottom: 8px;
            color: #333;
        }
        hr {
            border: none;
            border-top: 1px dashed #cfd8dc;
            margin: 25px 0;
        }
        .back-button {
            display: block;
            width: fit-content;
            margin: 30px auto 0;
            padding: 12px 30px;
            background-color: #4caf50;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            transition: background-color 0.3s ease;
        }
        .back-button:hover {
            background-color: #43a047;
        }

        .footer-logo-container {
            text-align: center;
            margin-top: 30px;
        }

        .footer-logo-container img {
            max-width: 150px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <?php echo $order_summary; ?>
        
        <div class="footer-logo-container">
            <img src="src.png" alt="โลโก้ร้านอาหาร">
            <p style="color: #666; font-size: 0.9em; margin-top: 10px;">ขอบคุณที่ใช้บริการครับ!</p>
        </div>

        <a href="index.php" class="back-button">กลับสู่หน้าสั่งอาหาร</a>
    </div>
</body>
</html>

<?php
} else {
    // หากเข้าถึงไฟล์นี้โดยตรงโดยไม่มีการส่งข้อมูลแบบ POST
    echo "<h1>เกิดข้อผิดพลาด: ไม่มีการส่งข้อมูลฟอร์ม</h1>";
    echo "<p>กรุณาเข้าถึงหน้านี้ผ่านแบบฟอร์มสั่งอาหาร</p>";
    echo '<p><a href="index.php">กลับสู่หน้าสั่งอาหาร</a></p>';
}
?>