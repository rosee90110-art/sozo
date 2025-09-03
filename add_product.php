<form method="POST" action="add_order.php" enctype="multipart/form-data">
  <input type="text" name="product_name" required>
  <input type="number" name="quantity" required>
  <input type="number" name="price" required>
  <input type="file" name="product_image" accept="sozo/*" required>
  <button type="submit">เพิ่มสินค้า</button>
</form>
