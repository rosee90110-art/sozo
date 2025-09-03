<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>หน้าร้านค้า</title>
</head>
<style>
  /* ... (style เหมือนของคุณเดิม ยกเว้นแก้ตรง body ต้นทาง) ... */
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #111;
    color: white;
  }
  header {
    background: #000;
    padding: 20px;
    text-align: center;
    font-size: 25px;
    font-weight: bold;
  }
  .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 40px;
  }
  .product-card {
    background: #1c1c1c;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.4);
    text-align: center;
    transition: transform 0.3s;
    position: relative;
  }
  .product-card:hover {
    transform: translateY(-5px);
  }
  .product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }
  .product-card h3 {
    font-size: 20px;
    margin: 15px 0 5px;
  }
  .product-card p {
    font-size: 14px;
    color: #ccc;
    margin-bottom: 10px;
  }
  .product-card form button {
    margin-bottom: 20px;
    padding: 10px 20px;
    background: #0071e3;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s;
  }
  .product-card form button:hover {
    background: #0059ff;
  }
  .containerShR { position: absolute; top: 0; right: 0; padding: 10px; }
  .containerShL { position: absolute; top: 0; left: 1%; padding: 10px; }
  .containerShC { position: absolute; top: 0; left: 46%; padding: 15px; }
</style>

<body>
  <header>
    <a href="orders.php" class="containerShR">🛒</a>
    <div><h9>___</h9></div>
    <a class="containerShC">สินค้าใหม่</a>
    <a href="index.php" class="containerShL">🏠</a>
  </header>

  <section class="heroNew"></section>

  <section class="product-grid">
    <!-- สินค้า 1 -->
    <div class="product-card">
      <img src="product_image\k1.1.png" alt="Product 1" />
      <h3>NIKE x1</h3>
      <p>ราคา 500 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="NIKE x1">
        <input type="hidden" name="price" value="500">
        <input type="hidden" name="product_im" value="k1.1.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>

    <!-- สินค้า 2 -->
    <div class="product-card">
      <img src="product_image\k1.2.png" alt="Product 2" />
      <h3>NIKE x2</h3>
      <p>ราคา 650 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="NIKE x2">
        <input type="hidden" name="price" value="650">
        <input type="hidden" name="product_im" value="k1.2.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>

    <!-- สินค้า 3 -->
    <div class="product-card">
      <img src="product_image\k1.3.png" alt="Product 3" />
      <h3>NIKE x2x</h3>
      <p>ราคา 620 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="NIKE x2x">
        <input type="hidden" name="price" value="620">
        <input type="hidden" name="product_im" value="k1.3.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>

    <div class="product-card">
      <img src="product_image\k2.1.png" alt="Product 3" />
      <h3>PURMA a1</h3>
      <p>ราคา 600 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="PURMA a1">
        <input type="hidden" name="price" value="600">
        <input type="hidden" name="product_im" value="k2.1.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k2.2.png" alt="Product 3" />
      <h3>PURMA a2</h3>
      <p>ราคา 930 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="PURMA a2">
        <input type="hidden" name="price" value="930">
        <input type="hidden" name="product_im" value="k2.2.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k2.3.png" alt="Product 3" />
      <h3>PURMA a3</h3>
      <p>ราคา 980 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="PURMA a3">
        <input type="hidden" name="price" value="980">
        <input type="hidden" name="product_im" value="k2.3.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k3.1.png" alt="Product 3" />
      <h3>ADIDAS g1</h3>
      <p>ราคา 900 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="ADIDAS g1">
        <input type="hidden" name="price" value="900">
        <input type="hidden" name="product_im" value="k3.1.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k3.2.png" alt="Product 3" />
      <h3>ADIDAS g2</h3>
      <p>ราคา 600 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="ADIDAS g2">
        <input type="hidden" name="price" value="600">
        <input type="hidden" name="product_im" value="k3.2.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k3.3.png" alt="Product 3" />
      <h3>ADIDAS g3</h3>
      <p>ราคา 750 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="ADIDAS g3">
        <input type="hidden" name="price" value="750">
        <input type="hidden" name="product_im" value="k3.3.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k4.1.png" alt="Product 3" />
      <h3>ADIDAS gs1</h3>
      <p>ราคา 1000 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="ADIDAS gs1">
        <input type="hidden" name="price" value="1000">
        <input type="hidden" name="product_im" value="k4.1.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k4.2.png" alt="Product 3" />
      <h3>ADIDAS gs2</h3>
      <p>ราคา 1100 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="ADIDAS gs2">
        <input type="hidden" name="price" value="1100">
        <input type="hidden" name="product_im" value="k4.2.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>


    <div class="product-card">
      <img src="product_image\k4.3.png" alt="Product 3" />
      <h3>ADIDAS gs3</h3>
      <p>ราคา 1200 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="ADIDAS gs3">
        <input type="hidden" name="price" value="1200">
        <input type="hidden" name="product_im" value="k4.3.png"> <!-- ใส่เพิ่ม เพื่อให้แสดงรูปได้ -->
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>

      </form>
    </div>
  </section>
</body>
</html>
