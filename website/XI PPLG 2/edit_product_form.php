<?php 
require_once 'db.php';
//ambil dari id dari url
$getproductid = $_GET['id'];
//query data product berdasarkan id
$sql = "SELECT * FROM product WHERE id = $getproductid";
$result = $conn ->query($sql);
//ubah data ke array
$products = $result ->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="edit_product.php?id=<?= $getproductid ?>" method="POST" enctype="multipart/form-data">
        <label for="name">product name</label> <br>
        <input type="text" name="name" id = "name" value="<?= $products['name'] ?>"><br><br>

          <label for ="description">product description</label> <br>
        <textarea name ="description" name="description" id = "description" value="<?= $products['description'] ?>"><br><br>
        
          <label for="price">product price</label> <br>
        <input type="number" name="price" id = "price" value="<?= $products['price'] ?>"><br><br>
        
          <label for="image">product image</label> <br>
        <input type="file" name="image" id = "image"><br><br>
        <img src="uploads/<?= $products['image']?>" alt="" width="20%"><br><br>
        
    </form>
</body>
</html>