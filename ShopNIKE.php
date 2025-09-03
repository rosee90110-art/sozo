<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>หน้าร้านค้า</title>
  <style>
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
      position: relative;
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
      cursor: pointer;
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

    /* MODAL STYLES */
    .modal {
      display: none;
      position: fixed;
      z-index: 99;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.8);
    }
    .modal-content {
      background-color: #222;
      margin: 10% auto;
      padding: 20px;
      border-radius: 10px;
      width: 80%;
      max-width: 500px;
      color: white;
      text-align: center;
      position: relative;
    }
    .modal-content img {
      width: 100%;
      border-radius: 8px;
      margin-bottom: 15px;
      transition: transform 0.3s ease;
      cursor: zoom-in;
    }
    .modal-content img:hover {
      transform: scale(1.5);
      cursor: zoom-out;
    }
    .close {
      color: #aaa;
      position: absolute;
      right: 15px;
      top: 10px;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }
    .close:hover {
      color: white;
    }
    /* ปุ่มเลื่อนใน modal */
    #prevBtn, #nextBtn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(0,0,0,0.5);
      border: none;
      color: white;
      font-size: 100px;
      cursor: pointer;
      border-radius: 1000%;
      width: 70px;
      height: 70px;
      user-select: none;
      z-index: 1000;
    }

    #prevBtn {
      left: -390px;  /* ปรับเลื่อนปุ่มให้อยู่ข้าง modal */
    }

    #nextBtn {
      right: -390px;
    }
  </style>
</head>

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
      <img src="product_image/k1.1.png" alt="Product 1"
           onclick="showProductDetail('product_image/k1.1.png')" />
      <h3>NIKE x1</h3>
      <p>ราคา 500 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="NIKE x1">
        <input type="hidden" name="price" value="500">
        <input type="hidden" name="product_im" value="k1.1.png">
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>

    <!-- สินค้า 2 -->
    <div class="product-card">
      <img src="product_image/k1.2.png" alt="Product 2"
           onclick="showProductDetail('product_image/k1.2.png')" />
      <h3>NIKE x2</h3>
      <p>ราคา 650 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="NIKE x2">
        <input type="hidden" name="price" value="650">
        <input type="hidden" name="product_im" value="k1.2.png">
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>

    <!-- สินค้า 3 -->
    <div class="product-card">
      <img src="product_image/k1.3.png" alt="Product 3"
           onclick="showProductDetail('product_image/k1.3.png')" />
      <h3>NIKE x2x</h3>
      <p>ราคา 620 บาท</p>
      <form method="POST" action="add_order.php">
        <input type="hidden" name="product_name" value="NIKE x2x">
        <input type="hidden" name="price" value="620">
        <input type="hidden" name="product_im" value="k1.3.png">
        <button type="submit">เพิ่มลงคำสั่งซื้อ</button>
      </form>
    </div>
  </section>

  <!-- MODAL -->
  <div id="productModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>

      <!-- ปุ่มเลื่อนซ้าย -->
      <button id="prevBtn">&#10094;</button>

      <img id="modalImage" src="" alt="Product Image" />

      <!-- ปุ่มเลื่อนขวา -->
      <button id="nextBtn">&#10095;</button>

      <h2 id="modalTitle"></h2>
      <p id="modalPrice"></p>
      <p id="modalDesc"></p>

      <form method="POST" action="add_order.php">
        <input type="hidden" id="formProductName" name="product_name" />
        <input type="hidden" id="formProductPrice" name="price" />
        <input type="hidden" id="formProductImage" name="product_im" />

        <label for="size">เลือกขนาด:</label>
        <select name="size" required style="margin: 10px 0; padding: 8px; border-radius: 5px;">
          <option value="">-- กรุณาเลือกขนาด --</option>
          <option value="38">38</option>
          <option value="39">39</option>
          <option value="40">40</option>
          <option value="41">41</option>
          <option value="42">42</option>
        </select>
        <br />
        <button type="submit" style="margin-top: 10px; padding: 10px 20px; background-color: #0071e3; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
          เพิ่มลงคำสั่งซื้อ
        </button>
      </form>
    </div>
  </div>

  <script>
    const modal = document.getElementById("productModal");
    const modalImage = document.getElementById("modalImage");
    const modalTitle = document.getElementById("modalTitle");
    const modalPrice = document.getElementById("modalPrice");
    const modalDesc = document.getElementById("modalDesc");
    const closeBtn = document.querySelector(".close");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    // ฟอร์ม input ซ่อน
    const formProductName = document.getElementById("formProductName");
    const formProductPrice = document.getElementById("formProductPrice");
    const formProductImage = document.getElementById("formProductImage");

    // รายการสินค้าเก็บเป็น array ของ object แต่ละสินค้าเก็บ array ของรูปแบบสีต่าง ๆ
    const products = [
      {
  title: "NIKE x1",
  price: "ราคา 500 บาท",
  priceValue: "500",
  description: "รองเท้ารุ่นใหม่ ใส่สบาย เหมาะสำหรับวิ่งและใส่เที่ยว",
  images: [
    "product_image/k1.1.png",         // สีหลัก
     "product_image/k2.1.png",  // สีที่ 2
     "product_image/k3.1.png",   // สีที่ 3
  ],
  imageFileNames: [
    "k1.1.png",
    "k2.1.png",
    "k3.1.png",
  ]
},

      {
  title: "NIKE x2",
  price: "ราคา 650 บาท",
  priceValue: "650",
  description: "วัสดุคุณภาพดี ทนทาน ใช้งานได้นาน",
  images: [
    "product_image/k1.2.png",
    "product_image/k1.2.png",
    "product_image/k1.2.png",
    
  ],
  imageFileNames: [
    "k1.2.png",
    "k1.2.png",
    "k1.2.png",
  ]
},

      {
  title: "NIKE x2x",
  price: "ราคา 620 บาท",
  priceValue: "620",
  description: "รองเท้าแฟชั่นสไตล์สตรีท สำหรับสายชิค",
  images: [
    "product_image/k1.3.png",
    "product_image/k1.3.png",
    "product_image/k1.3.png",
    
  ],
  imageFileNames: [
    "k1.3.png",
    "k1.3.png",
    "k1.3.png",
  ]
},

    ];

    // ตัวแปรเก็บ index สินค้าปัจจุบันใน modal และ index รูปแบบสีปัจจุบัน
    let currentIndex = 0;
    let currentImageIndex = 0;

    // แสดงรายละเอียดสินค้าใน modal ตาม index และรูปแบบสี (เริ่มที่รูปแรก)
    function showProductByIndex(index) {
      currentIndex = index;
      currentImageIndex = 0;

      const product = products[currentIndex];
      modalImage.src = product.images[currentImageIndex];
      modalTitle.textContent = product.title;
      modalPrice.textContent = product.price;
      modalDesc.textContent = product.description;

      formProductName.value = product.title;
      formProductPrice.value = product.priceValue;
      formProductImage.value = product.imageFileNames[currentImageIndex];

      modal.style.display = "block";
    }

    // ฟังก์ชันที่เรียกจาก onclick ของรูปสินค้าใน grid
    function showProductDetail(image) {
      const imageFile = image.split("/").pop();
      const index = products.findIndex(p => p.imageFileNames.includes(imageFile));
      if (index !== -1) {
        showProductByIndex(index);
      }
    }

    // ปิด modal
    closeBtn.onclick = function () {
      modal.style.display = "none";
    };

    // ปิด modal เมื่อคลิกนอก modal-content
    window.onclick = function (event) {
      if (event.target === modal) {
        modal.style.display = "none";
      }
    };

    // ปุ่มเลื่อนซ้าย (เปลี่ยนรูปแบบสีในสินค้าปัจจุบัน)
    prevBtn.onclick = function () {
      const product = products[currentIndex];
      currentImageIndex = (currentImageIndex - 1 + product.images.length) % product.images.length;
      modalImage.src = product.images[currentImageIndex];
      formProductImage.value = product.imageFileNames[currentImageIndex];
    };

    // ปุ่มเลื่อนขวา (เปลี่ยนรูปแบบสีในสินค้าปัจจุบัน)
    nextBtn.onclick = function () {
      const product = products[currentIndex];
      currentImageIndex = (currentImageIndex + 1) % product.images.length;
      modalImage.src = product.images[currentImageIndex];
      formProductImage.value = product.imageFileNames[currentImageIndex];
    };
  </script>
</body>
</html>
