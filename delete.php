<?php
require __DIR__ . "/xml_helpers.php";
// نقبل الطلب اللي جاي من زر الحذف بس
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  die("Use the Delete button in the customer list.");
}
$email = strtolower(trim($_POST["email"]));
// نفتح ملف XML وندور على العميل. i رقم العميل في القائمة
$xml = loadCustomers();
$i = 0;
foreach ($xml->customer as $customer) {
  // نقارن الايميل
  if ((string)$customer["email"] === $email) {
    // نحذف هذا العميل فقط
    unset($xml->customer[$i]);
    // نحفظ الباقي ونرجع للقائمة
    saveCustomers($xml);
    header("Location: game.php#list-customers");
    exit;
  }
  $i++;
}
// ما لقينا الايميل، فما يتغير شي
die("Customer not found.");
