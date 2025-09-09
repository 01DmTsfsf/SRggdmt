<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มสั่งอาหาร</title>
    <style>
        /* สไตล์ CSS ทั้งหมดของคุณจะอยู่ที่นี่ */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e0f7fa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #333;
            position: relative;
            /* เพิ่มโค้ดสำหรับพื้นหลังรูปภาพที่นี่ */
            background-image: url('Menu.png'); /* ระบุพาธของรูปภาพ */
            background-size: cover; /* ทำให้รูปภาพขยายเต็มพื้นที่และครอบคลุม */
            background-position: center; /* จัดตำแหน่งรูปภาพให้อยู่ตรงกลาง */
            background-attachment: fixed; /* ทำให้รูปภาพพื้นหลังคงที่เมื่อเลื่อนหน้าจอ */
            
        }

        /* เพิ่มโอเวอร์เลย์สีขาวจางๆ ทับรูปภาพพื้นหลัง */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7); /* สีขาวใส 70% */
            z-index: 0; /* ให้อยู่ด้านหลังเนื้อหาฟอร์ม */
        }

        .logo-container {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 100px;
            height: 100px;
            background-color: #ff8a80;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            z-index: 2; /* ให้อยู่ด้านบนสุด */
        }

        .logo-container img {
            max-width: 100%;
            max-height: 100%;
            display: block;
            object-fit: cover;
        }

        .menu-display {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 550px;
            box-sizing: border-box;
            border: 1px solid #cfd8dc;
            margin-bottom: 30px;
            text-align: center;
            z-index: 1; /* ให้อยู่ด้านบนโอเวอร์เลย์ */
        }

        .menu-display h2 {
            color: #00796b;
            margin-bottom: 20px;
            font-size: 2.2em;
            font-weight: 700;
        }

        .menu-display img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .menu-item-price {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }

        .menu-item-price:last-child {
            border-bottom: none;
        }

        .menu-item-price span:first-child {
            font-weight: bold;
            color: #333;
        }

        .menu-item-price span:last-child {
            color: #e53935;
            font-weight: bold;
        }

        form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 550px;
            box-sizing: border-box;
            border: 1px solid #cfd8dc;
            z-index: 1; /* ให้อยู่ด้านบนโอเวอร์เลย์ */
        }

        h1 {
            text-align: center;
            color: #00796b;
            margin-bottom: 25px;
            font-size: 2em;
            font-weight: 700;
            border-bottom: 2px solid #00acc1;
            padding-bottom: 8px;
        }

        p {
            margin-bottom: 12px;
            line-height: 1.5;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea,
        select {
            width: calc(100% - 20px);
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
            border: 1px solid #bdbdbd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 0.95em;
            transition: all 0.3s ease;
            background-color: #f5f5f5;
            color: #333;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        textarea:focus,
        select:focus {
            border-color: #00acc1;
            box-shadow: 0 0 0 0.2rem rgba(0, 172, 193, 0.25);
            outline: none;
        }

        input[type="radio"] {
            margin-right: 6px;
            transform: scale(1.1);
        }

        label {
            margin-right: 15px;
            font-weight: normal;
            display: inline-block;
            margin-bottom: 3px;
            color: #444;
        }

        .form-group {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background-color: #fcfcfc;
        }

        .button-container {
            display: flex;
            justify-content: space-around;
            margin-top: 25px;
        }

        input[type="submit"],
        input[type="reset"] {
            background-color: #4caf50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease, transform 0.2s ease;
            flex-grow: 1;
            margin: 0 8px;
        }

        input[type="submit"]:hover,
        input[type="reset"]:hover {
            background-color: #43a047;
            transform: translateY(-1px);
        }

        input[type="reset"] {
            background-color: #f44336;
        }

        input[type="reset"]:hover {
            background-color: #e53935;
        }

        strong {
            font-weight: 700;
            color: #00796b;
        }

        .section-title {
            font-size: 1.1em;
            font-weight: 700;
            margin-bottom: 12px;
            color: #00838f;
            border-bottom: 1px dashed #4dd0e1;
            padding-bottom: 4px;
        }

        /* สไตล์สำหรับ Quantity Selector (+/-) */
        .menu-item-selector {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            background-color: #ffffff;
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .menu-item-selector .menu-item-name {
            flex-grow: 1;
            font-weight: bold;
            color: #333;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .quantity-control button {
            background-color: #00acc1;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s ease;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .quantity-control button:hover {
            background-color: #0097a7;
        }

        .quantity-control input[type="text"] {
            width: 40px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 5px;
            font-size: 1em;
            background-color: #f0f0f0;
            color: #333;
            margin: 0;
        }

        /* Style for Total Price Display */
        .total-price-display {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            font-size: 1.3em;
            font-weight: bold;
            color: #2e7d32;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .total-price-display span {
            color: #d32f2f;
            margin-left: 10px;
        }

        /* สไตล์สำหรับซ่อน/แสดงช่องที่อยู่จัดส่ง */
        #delivery-address-group {
            display: none; /* ซ่อนไว้ตั้งแต่แรก */
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #e0e0e0;
        }
    </style>
</head>
<body>

<div class="logo-container">
    <img src="src.png" alt="โลโก้ร้านอาหาร">
</div>

<div class="menu-display">
    <h2>เมนูอาหาร</h2>
    <img src="Menu.png" alt="เมนูอาหารทั้งหมด">
    <div style="margin-top: 20px; text-align: left;">
        <div class="menu-item-price">
            <span>แกงเขียวหวาน และ ผัดกระเพราไก่</span>
            <span>129 บาท</span>
        </div>
        <div class="menu-item-price">
            <span>ไก่สะเต๊ะ</span>
            <span>80 บาท</span>
        </div>
        <div class="menu-item-price">
            <span>ผัดไทยกุ้งสด</span>
            <span>159 บาท</span>
        </div>
        <div class="menu-item-price">
            <span>ข้าวเหนียวมะม่วง</span>
            <span>119 บาท</span>
        </div>
    </div>
</div>

<form action="order_process.php" method="Post">
    <h1>แบบฟอร์มสั่งอาหาร</h1>

    <div class="form-group">
        <p class="section-title">ข้อมูลโต๊ะและลูกค้า</p>
        <p>
            <label for="table-row">แถวโต๊ะ:</label>
            <select id="table-row" name="table_row" required>
                <option value="">-- เลือกแถว --</option>
                <?php
                // สร้างตัวเลือกสำหรับแถว 1-9
                for ($i = 1; $i <= 9; $i++) {
                    echo "<option value=\"$i\">$i</option>";
                }
                ?>
            </select>
        </p>
        <p>
            <label for="table-number">หมายเลขโต๊ะ:</label>
            <select id="table-number" name="table_number" required>
                <option value="">-- เลือกโต๊ะ --</option>
                <?php
                // สร้างตัวเลือกสำหรับหมายเลขโต๊ะ 1-9
                for ($i = 1; $i <= 9; $i++) {
                    echo "<option value=\"$i\">$i</option>";
                }
                ?>
            </select>
        </p>
        <p>
            <label for="customer-count">จำนวนลูกค้า:</label>
            <input type="number" id="customer-count" name="customer_count" min="1" value="1" required>
        </p>
    </div>

    <div class="form-group">
        <p class="section-title">เลือกอาหารที่ต้องการสั่ง</p>
        
        <div class="menu-item-selector">
            <span class="menu-item-name">ข้าวผัดกะเพราไก่</span>
            <div class="quantity-control">
                <button type="button" onclick="updateQuantity('qty_thai_fried_rice', -1)">-</button>
                <input type="text" id="qty_thai_fried_rice" name="qty_thai_fried_rice" value="0" readonly onchange="calculateTotalPrice()">
                <button type="button" onclick="updateQuantity('qty_thai_fried_rice', 1)">+</button>
            </div>
        </div>
        
        <div class="menu-item-selector">
            <span class="menu-item-name">แกงเขียวหวานไก่</span>
            <div class="quantity-control">
                <button type="button" onclick="updateQuantity('qty_green_curry', -1)">-</button>
                <input type="text" id="qty_green_curry" name="qty_green_curry" value="0" readonly onchange="calculateTotalPrice()">
                <button type="button" onclick="updateQuantity('qty_green_curry', 1)">+</button>
            </div>
        </div>
        
        <div class="menu-item-selector">
            <span class="menu-item-name">ผัดไทยกุ้งสด</span>
            <div class="quantity-control">
                <button type="button" onclick="updateQuantity('qty_pad_thai', -1)">-</button>
                <input type="text" id="qty_pad_thai" name="qty_pad_thai" value="0" readonly onchange="calculateTotalPrice()">
                <button type="button" onclick="updateQuantity('qty_pad_thai', 1)">+</button>
            </div>
        </div>

        <div class="menu-item-selector">
            <span class="menu-item-name">ไก่สะเต๊ะ (ชุดเล็ก)</span>
            <div class="quantity-control">
                <button type="button" onclick="updateQuantity('qty_chicken_satay', -1)">-</button>
                <input type="text" id="qty_chicken_satay" name="qty_chicken_satay" value="0" readonly onchange="calculateTotalPrice()">
                <button type="button" onclick="updateQuantity('qty_chicken_satay', 1)">+</button>
            </div>
        </div>

        <div class="menu-item-selector">
            <span class="menu-item-name">ข้าวเหนียวมะม่วง</span>
            <div class="quantity-control">
                <button type="button" onclick="updateQuantity('qty_mango_sticky_rice', -1)">-</button>
                <input type="text" id="qty_mango_sticky_rice" name="qty_mango_sticky_rice" value="0" readonly onchange="calculateTotalPrice()">
                <button type="button" onclick="updateQuantity('qty_mango_sticky_rice', 1)">+</button>
            </div>
        </div>

    </div>

    <div class="total-price-display">
        ราคารวม: <span id="current-total-price">0.00 บาท</span>
    </div>

    <div class="form-group">
        <p class="section-title">ช่องทางการรับอาหาร:</p>
        <p>
            <label><input type="radio" name="delivery_method" value="pickup" required onclick="toggleDeliveryAddress(false)"> รับที่ร้าน</label><br>
            <label><input type="radio" name="delivery_method" value="delivery" onclick="toggleDeliveryAddress(true)"> จัดส่ง</label>
        </p>
        <div id="delivery-address-group">
            <label for="delivery-address">ที่อยู่จัดส่ง:</label>
            <textarea name="delivery_address" id="delivery-address" rows="3" placeholder="กรอกที่อยู่จัดส่งโดยละเอียด..."></textarea>
        </div>
    </div>

    <div class="form-group">
        <p class="section-title">ข้อความพิเศษ/คำแนะนำเพิ่มเติม:</p>
        <textarea name="special_requests" rows="4" placeholder="ระบุระดับความเผ็ด, ไม่ใส่ผัก, หรือคำขออื่นๆ..."></textarea>
    </div>

    <div class="button-container">
        <input type="submit" name="SubmitOrder" value="ยืนยันการสั่งซื้อ">
        <input type="reset" name="ClearForm" value="ล้างฟอร์ม" onclick="resetFormAndTotalPrice()">
    </div>
</form>

<script>
    // Define prices for each menu item (must match PHP for consistency)
    const MENU_PRICES = {
        'qty_thai_fried_rice': 129,
        'qty_green_curry': 129,
        'qty_pad_thai': 159,
        'qty_chicken_satay': 80,
        'qty_mango_sticky_rice': 119
    };
    const PROCESSING_FEE = 20; // Must match PHP for consistency

    function updateQuantity(inputId, change) {
        const inputElement = document.getElementById(inputId);
        let currentValue = parseInt(inputElement.value);
        currentValue += change;
        if (currentValue < 0) {
            currentValue = 0; // ไม่ให้ติดลบ
        }
        inputElement.value = currentValue;
        calculateTotalPrice(); // Call calculateTotalPrice after updating quantity
    }

    function calculateTotalPrice() {
        let subtotal = 0;

        // Get quantity from quantity selectors for all 5 items
        subtotal += parseInt(document.getElementById('qty_thai_fried_rice').value) * MENU_PRICES['qty_thai_fried_rice'];
        subtotal += parseInt(document.getElementById('qty_green_curry').value) * MENU_PRICES['qty_green_curry'];
        subtotal += parseInt(document.getElementById('qty_pad_thai').value) * MENU_PRICES['qty_pad_thai']; // เปลี่ยนจาก querySelector เป็น getElementById
        subtotal += parseInt(document.getElementById('qty_chicken_satay').value) * MENU_PRICES['qty_chicken_satay']; // เปลี่ยนจาก querySelector เป็น getElementById
        subtotal += parseInt(document.getElementById('qty_mango_sticky_rice').value) * MENU_PRICES['qty_mango_sticky_rice']; // เปลี่ยนจาก querySelector เป็น getElementById
        
        let grandTotal = subtotal + PROCESSING_FEE;

        // Display the total price
        document.getElementById('current-total-price').textContent = grandTotal.toFixed(2) + ' บาท';
    }

    function toggleDeliveryAddress(show) {
        const deliveryAddressGroup = document.getElementById('delivery-address-group');
        const deliveryAddressTextarea = document.getElementById('delivery-address');
        if (show) {
            deliveryAddressGroup.style.display = 'block';
            deliveryAddressTextarea.setAttribute('required', 'required'); // ทำให้ต้องกรอกเมื่อเลือกจัดส่ง
        } else {
            deliveryAddressGroup.style.display = 'none';
            deliveryAddressTextarea.removeAttribute('required'); // ไม่ต้องกรอกเมื่อเลือกรับที่ร้าน
            deliveryAddressTextarea.value = ''; // ล้างค่าเมื่อซ่อน
        }
    }

    function resetFormAndTotalPrice() {
        document.querySelector('form').reset(); // Reset the form fields
        // Reset all quantity inputs to 0 manually, as form.reset() might not trigger change event
        document.getElementById('qty_thai_fried_rice').value = "0";
        document.getElementById('qty_green_curry').value = "0";
        document.getElementById('qty_pad_thai').value = "0";
        document.getElementById('qty_chicken_satay').value = "0";
        document.getElementById('qty_mango_sticky_rice').value = "0";
        
        calculateTotalPrice(); // Recalculate and display 0.00 บาท
        toggleDeliveryAddress(false); // ซ่อนช่องที่อยู่จัดส่งกลับไป
    }

    // Call calculateTotalPrice initially when the page loads
    document.addEventListener('DOMContentLoaded', () => {
        calculateTotalPrice();
        toggleDeliveryAddress(false); // ซ่อนช่องที่อยู่จัดส่งตั้งแต่โหลดหน้า
    });
</script>

</body>
</html>