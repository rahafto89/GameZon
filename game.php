<?php
require __DIR__ . "/xml_helpers.php";
// نقرأ بيانات العملاء من ملف customers.xml
$xml = loadCustomers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GameZone | Sky Quest</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- رأس الصفحة: الشعار واسم المتجر -->
  <header>
    <img src="images/logo.svg" alt="GameZone logo" width="60" height="60">
    <h1>GameZone</h1>
  </header>

  <!-- القائمة العلوية -->
  <nav>
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="index.html#faqs">FAQs</a></li>
      <li><a href="index.html#enquiry">Enquiry Form</a></li>
      <li><a href="index.html#contact">Contact Us</a></li>
    </ul>
  </nav>

  <main>
    <!-- معلومات اللعبة: غيري الاسم والصورة والمواصفات والسعر من هنا -->
    <section class="box">
      <h2>Sky Quest</h2>
      <div class="details">
        <img src="images/game1.svg" alt="Cover of Sky Quest">
        <table>
          <caption>Game Specifications</caption>
          <tbody>
            <tr><th scope="row">Genre</th><td>Adventure</td></tr>
            <tr><th scope="row">Platform</th><td>PS5</td></tr>
            <tr><th scope="row">Format</th><td>Digital / Physical</td></tr>
            <tr><th scope="row">Price</th><td>199 SAR</td></tr>
          </tbody>
        </table>
      </div>
      <p class="info">Explore floating islands, solve challenges and collect rewards.</p>
    </section>

    <section class="box">
      <!-- فورم الطلب: الاسم والايميل والكمية (من 1 الى 10). حاليا ما يحفظ في MySQL -->
      <h2>Order Now</h2>
      <form class="order" action="#" method="post">
        <div>
          <label for="name">Name</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div>
          <label for="quantity">Quantity</label>
          <input type="number" id="quantity" name="quantity" min="1" max="10" value="1" required>
        </div>
        <div>
          <button type="submit">Place Order</button>
        </div>
      </form>
    </section>

    <!-- قسم العملاء: اضافة وعرض وحذف -->
    <section id="customer-management" class="box">
      <h2>Customer Interest</h2>
      <nav class="submenu">
        <a href="#add-customer">Add Customer</a> |
        <a href="#list-customers">List and Delete Customers</a>
      </nav>

      <h3 id="add-customer">Add Customer</h3>
      <!-- فورم الاضافة: يرسل البيانات الى add.php -->
      <form action="add.php" method="post">
        <p>
          <label for="cust-email">Email (must contain @):</label>
          <input type="email" id="cust-email" name="email" required>
        </p>
        <p>
          <label for="cust-name">Full Name:</label>
          <input type="text" id="cust-name" name="name" required>
        </p>
        <p>
          <label for="cust-phone">Phone (10 digits):</label>
          <input type="tel" id="cust-phone" name="phone" pattern="[0-9]{10}" required>
        </p>
        <button type="submit">Add Customer</button>
      </form>

      <!-- جدول العملاء -->
      <h3 id="list-customers">List Customers</h3>
      <p>Selected game: <?php echo h($xml["game"]); ?></p>
      <table>
        <thead>
          <tr>
            <th scope="col">Email</th>
            <th scope="col">Full Name</th>
            <th scope="col">Phone</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <!-- يتكرر صف لكل عميل موجود في ملف XML -->
          <?php foreach ($xml->customer as $customer) { ?>
          <tr>
            <td><?php echo h($customer["email"]); ?></td>
            <td><?php echo h($customer->name); ?></td>
            <td><?php echo h($customer->phone); ?></td>
            <td>
              <!-- كل صف له زر حذف خاص فيه -->
              <form action="delete.php" method="post" onsubmit="return confirm('Press OK to delete this customer');">
                <input type="hidden" name="email" value="<?php echo h($customer["email"]); ?>">
                <button type="submit">Delete</button>
              </form>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      <p>Total customers: <?php echo count($xml->customer); ?></p>
    </section>

    <!-- زر الرجوع للصفحة الرئيسية: href هو الصفحة اللي يروح لها -->
    <div class="back">
      <a class="button" href="index.html">Back to Home</a>
    </div>
  </main>

  <!-- اسفل الصفحة: الايميل وروابط التواصل -->
  <footer>
    <p>Contact us: <a href="mailto:info@gamezone.example">info@gamezone.example</a></p>
    <p>
      <a href="https://discord.com/">Discord</a> |
      <a href="https://www.instagram.com/">Instagram</a> |
      <a href="https://x.com/">X</a>
    </p>
  </footer>
</body>
</html>
