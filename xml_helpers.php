<?php
// دالة تقرأ ملف customers.xml
function loadCustomers() {
  $file = __DIR__ . "/customers.xml";
  $xml = simplexml_load_file($file, "SimpleXMLElement", LIBXML_NONET);
  // نتأكد ان الملف انقرأ صح
  if ($xml === false || $xml->getName() !== "customers") {
    die("Error reading customers.xml");
  }
  return $xml;
}

// دالة تحفظ التعديلات في الملف
function saveCustomers($xml) {
  $file = __DIR__ . "/customers.xml";
  if (!$xml->asXML($file)) {
    die("Could not save customers.xml");
  }
}

// دالة تعرض النص في الصفحة بشكل امن
function h($value) {
  return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
