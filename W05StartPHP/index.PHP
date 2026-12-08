
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PHP Example</title>
</head>
<body>

    <h1>สวัสดีชาวโลก</h1>
    <p>นี่คือหน้าเว็บตัวอย่างที่ใช้ภาษา PHP</p>

    <?php

        // 1. แสดงวันที่
        echo "<p>วันนี้วันที่: " . date("d/m/Y") . "</p>";


        // 2. ข้อมูลสินค้า
        $productsName = "กาแฟเย็น";
        $productsPrice = 50;

        echo "<p>ชื่อสินค้า: $productsName</p>";
        echo "<p>ราคาสินค้า: $productsPrice บาท</p>";


        // 3. ตรวจสอบชนิดข้อมูล
        $value = 100;
        var_dump($value);
        echo '<br>';

        $value = 99.50;
        var_dump($value);
        echo '<br>';

        $value = 'PHP';
        var_dump($value);
        echo '<br>';


        // 4. เปรียบเทียบค่า
        var_dump(5 == '5');
        echo '<br>';

        var_dump(5 === '5');
        echo '<br>';


        // 5. Array สินค้า
        $products[] = 'Monitor';
        $products[1] = 'Wireless Mouse';

        echo '<pre>';
        print_r($products);
        echo '</pre>';


        // 6. การแสดงข้อความด้วยตัวแปร
        $name = "สมชาย";

        echo "<p>สวัสดีคุณ $name</p>";
        echo '<p>สวัสดีคุณ ' . $name . '</p>';
        echo "<p>สวัสดีคุณ {$name}</p>";
        echo "<p>สวัสดีคุณ" . $name . "</p>";


        // 7. เรียกใช้ฟังก์ชัน showTitle
        showTitle("ยินดีต้อนรับสู่เว็บไซต์ของเรา");
        showTitle("โปรโมชั่นพิเศษวันนี้");
        showTitle("สินค้าขายดีประจำเดือน");
        showTitle("สอบถามได้นะคร้าบบบ!");


        // 8. สร้างฟังก์ชัน showTitle
        function showTitle(string $title) {
            echo "<h1>$title</h1>";
        }


        // 9. เรียกใช้ฟังก์ชัน showTitle2
        echo showTitle2("ข่าวสารและกิจกรรมล่าสุด");
        echo showTitle2("ติดต่อเรา");
        echo showTitle2("250");


        // 10. สร้างฟังก์ชัน showTitle2
        function showTitle2(string $title): string {
            return "<h1>$title</h1>";
        }


        // 11. แสดงผลการแปลงอุณหภูมิ
        echo "<p>--------------------</p>";


        echo "<p>อุณหภูมิในหน่วยเซลเซียส: 50°C</p>";

        echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: "
            . celsiusToFahrenheit(50) . "°F</p>";

        echo "<p>--------------------</p>";

        echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: 77°F</p>";

        echo "<p>อุณหภูมิในหน่วยเซลเซียส: "
            . fahrenheitToCelsius(77) . "°C</p>";


        // 12. ฟังก์ชันเซลเซียสเป็นฟาเรนไฮต์
        function celsiusToFahrenheit(float $celsius): float {
            return ($celsius * 9/5) + 32;
        }


        // 13. ฟังก์ชันฟาเรนไฮต์เป็นเซลเซียส
        function fahrenheitToCelsius(float $fahrenheit): float {
            return ($fahrenheit - 32) * 5/9;
        }

    ?>

</body>
</html>
