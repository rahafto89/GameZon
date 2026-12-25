<?php
require __DIR__ . "/xml_helpers.php";
// نقبل البيانات اللي جاية من فورم الاضافة بس
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  die("Use the Add Customer form.");
}
// ناخذ القيم من الفورم. trim تشيل المسافات، و strtolower تخلي الايميل حروف صغيرة
$email = strtolower(trim($_POST["email"]));
$name = trim($_POST["name"]);
$phone = trim($_POST["phone"]);
// الايميل لازم فيه @
if (strpos($email, "@") === false) {
  die("The email must contain @.");
}
// الاسم مو فاضي، والجوال 10 ارقام
if ($name === "" || !preg_match("/^[0-9]{10}$/", $phone)) {
  die("Enter a valid name and a 10-digit phone.");
}
// نفتح ملف XML ونتأكد ان الايميل مو مكرر
$xml = loadCustomers();
foreach ($xml->customer as $customer) {
  if ((string)$customer["email"] === $email) {
    die("This email already exists.");
  }
}
// نضيف عميل جديد، والايميل هو المعرف حقه
$customer = $xml->addChild("customer");
$customer->addAttribute("email", $email);
// نحمي الرموز الخاصة، وبعدها نضيف الاسم والجوال
$customer->addChild("name", htmlspecialchars($name, ENT_XML1, "UTF-8"));
$customer->addChild("phone", htmlspecialchars($phone, ENT_XML1, "UTF-8"));
// نحفظ الملف ونرجع لقائمة العملاء
saveCustomers($xml);
header("Location: game.php#list-customers");
exit;
