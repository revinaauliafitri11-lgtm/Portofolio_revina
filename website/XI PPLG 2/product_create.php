<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="product.php" enctype="multipart/form-data">
    <input type="text" name="name" id="name" placeholder="input product name....">
    <input type="number" name="category_id" id="category_id" placeholder="input category_id....">
    <input type="text" name="description" id="description" placeholder="input product description....">
    <input type="number" name="price" id="price" placeholder="input product price....">
    <input type="file" name="image" id="image" placeholder="input product image....">
    <button type = "sumbit">Add product</button>
    </form>
</body>
</html>