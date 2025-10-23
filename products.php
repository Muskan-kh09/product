<?php
$product_nameErr = $stockErr = $priceErr = "";
$product_name = $stock = $price = "";
error_reporting(0);
if ($_REQUEST['submit'] != ''){
    if(empty($_REQUEST["product_name"])){
      $product_nameErr = "* Product_name is required";
    }
    else{
      $product_name = ($_REQUEST["product_name"]);
      if (!preg_match("/^[a-zA-Z-' ]*$/",$product_name)) {
      $product_nameErr = "Only letters and white space allowed";
    }
    }

    if(empty($_REQUEST["stock"])){
      $stockErr = "* Please select your stock";
    }
    else{
      $stock= $_REQUEST["stock"];
    }

    if(empty($_REQUEST["price"])){
      $priceErr = "* Please select your price";
    }
    else{
      $price= $_REQUEST["price"];
    }


    $servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "products";




$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

  $sql = "INSERT INTO `products`(`product_name`, `product_date`, `stock`, `price`) VALUES ('product nmme','".date("Y-m-d")."','98','22')";
  if (mysqli_query($conn, $sql)) {
    echo "New record created successfully!";
  } else {
    echo "Error: " . mysqli_error($conn);
  }

  mysqli_close($conn);
  exit;

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>SQL</title>
    <style>
      .error {color: #FF0000;}
    </style>
</head>
<body>
    <div class="container">
        <form method="post">
        <div class="mt-3">
            <label for="product_name">Product Name</label>
            <input class="form-control" type="text" id="product_name" class="product_name" Required name="product_name" value="<?php echo $product_name; ?>">
            <span class="error"><?php echo $product_nameErr;?></span>
        </div>
        <div class="mt-3">
            <label for="stock">stock</label>
            <input class="form-control" type="number" id="stock" class="stock" Required name="stock" value="<?php echo $stock; ?>">
            <span class="error"><?php echo $stockErr;?></span>
        </div>
        <div class="mt-3">
            <label for="price">Price</label>
            <input class="form-control" type="number" id="price" class="price" Required name="price" value="<?php echo $price; ?>">
            <span class="error"><?php echo $priceErr;?></span>
        </div>
        <div class="mt-3">
            <button class="btn btn-success" type="submit" name="submit" value="submit">
            Submit
        </button>
        </div>
    </form>
    </div>
</body>
</html>