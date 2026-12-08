<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตัวอย่างพื้นฐานภาษา PHP</title>
</head>
<body>
    <h1>สวัสดีชาวโลก</h1>
    <p>นี่คือหน้าเว็บตัวอย่างที่ใช้ภาษา PHP</p>

    <?php
    // ==========================================
    // ส่วนประกาศฟังก์ชัน (Functions)
    // ==========================================

    function showTitle(string $title): void
    {
        echo "<h1>$title</h1>";
    }

    function showTitle2(string $title): string
    {
        return "<h1>$title</h1>";
    }

    // แปลงองศาเซลเซียสเป็นฟาเรนไฮต์
    function celsiusToFahrenheit(float $celsius): float
    {
        return ($celsius * 9 / 5) + 32;
    }

    // แปลงองศาฟาเรนไฮต์เป็นเซลเซียส
    function fahrenheitToCelsius(float $fahrenheit): float
    {
        $celsius = ($fahrenheit - 32) * 5 / 9;
        return round($celsius, 2);
    }

    // ==========================================
    // ส่วนประมวลผลและแสดงผล (Main Output)
    // ==========================================

    // 1. แสดงวันที่ปัจจุบัน
    echo "<p>วันนี้วันที่: " . date("d/m/Y") . "</p>";

    // 2. ข้อมูลสินค้าและการต่อข้อความ
    $productName = 'Keyboard';
    $price = 650;
    echo '<p>ชื่อสินค้า: ' . $productName . '</p>';
    echo '<p>ราคาสินค้า: ' . $price . ' Baht</p>';

    // 3. ความแตกต่างของ Single Quote ('') และ Double Quote ("")
    $name = 'Mouse';
    echo '$name';
    echo '<br>';
    echo "$name";
    echo '<br>';
    echo 'Product: ' . $name;

    // 4. รูปแบบการแทรกตัวแปรในข้อความ
    $name = "สมชาย";
    echo "<p>สวัสดีคุณ $name</p>";
    echo '<p>สวัสดีคุณ ' . $name . '</p>';
    echo "<p>สวัสดีคุณ {$name}</p>";
    echo "<p>สวัสดีคุณ " . $name . "</p>";

    // 5. การเปลี่ยนชนิดข้อมูลและตรวจสอบด้วย var_dump / gettype
    $value = 100;
    var_dump($value);
    echo '<br>';

    $value = 99.50;
    var_dump($value);
    echo '<br>';
    echo gettype($value);
    echo '<br>';

    $value = 'PHP';
    var_dump($value);
    echo '<br>';

    // 6. การเปรียบเทียบค่าและชนิดข้อมูล (== กับ ===)
    var_dump(5 == 5);
    echo '<br>';
    var_dump(5 === '5');
    echo '<br>';

    // 7. การจัดการข้อมูลอาร์เรย์ (Array)
    $products = ['Keyboard', 'Mouse'];
    $products[] = 'Monitor';
    $products[1] = 'Wireless Mouse';

    echo '<pre>';
    print_r($products);
    echo '</pre>';

    // 8. การเรียกใช้ฟังก์ชันแปลงอุณหภูมิ
    $tempC = 25;
    $tempF = 77;

    echo '<hr>';
    echo "<p>อุณหภูมิในหน่วยเซลเซียส: {$tempC} &deg;C</p>";
    echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: " . celsiusToFahrenheit($tempC) . " &deg;F</p>";
    echo "<p>อุณหภูมิในหน่วยเซลเซียส (จาก {$tempF} &deg;F): " . fahrenheitToCelsius($tempF) . " &deg;C</p>";
    echo '<hr>';

    // 9. การเรียกใช้ฟังก์ชันแสดงหัวข้อ (แบบ echo ในตัว vs แบบ return ค่า)
    showTitle('แมวบองบางประโอน');
    showTitle('สวัสดีพี่น้องชาสครีเอเตอร์มือใหม่');
    showTitle('สวัสดีชาวต่างอวกาศ');

    echo showTitle2('กิจกรรมล่าสุดจากทางเรา');
    echo showTitle2('ขอบใจหลายๆ ที่ติดตามผลงานของเรา');
    ?>
</body>
</html>