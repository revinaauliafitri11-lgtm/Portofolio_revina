<?php 
require_once 'db.php';
//ambil dari  id dari url
$getproductid = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1px solid">
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Product description</th>
            <th>Product Price</th>
            <th>Product image</th>
            <th>Action</th>
        </tr>

        <?php 
        while ($products = $results->fetch_assoc())
            ?>
            <tr>
                <td><?= $products['id']?></td>
                 <td><?= $products['name']?></td>
                  <td><?= $products['description']?></td>
                   <td><?= $products['price']?></td>
                    <td>
                        <img src="uploads/<?= $products['image']?>" alt="" width="20%">
                    </td>
                     <td>
                        <a href="edit_product_form.php?id=<?= $products['id'] ?>">Edit</a>
                        <a href="delete_product.php?= $products ['id'] ?>">Delete</a>
                     </td>
            </tr>
        

    </table>
</body>
</html>