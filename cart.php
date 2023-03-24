<!-- connect php -->
<?php
include('./includes/connect.php');
include('./functions/common_functions.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA Compatible" content ="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <title>E_commerce website -Cart Details</title>
    <!-- bootstrap css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<!-- font awesome  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="style.css">
  <style>
    .cart_img{

width: 80px;
height: 80px; 
object-fit: contain;
}

   </style>
  </head>
  <body>
    <!--navbar -->
 
    <div class="container-fluid p-0">
    <!-- first child -->
       <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <img src="./images/logo.png" alt="" class="logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="display_all.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./users_area/user_registration.php">Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i><sup><?php cart_item(); ?></sup></a>
        </li>
      
        </ul>
          </div>
  </div>
</nav>

<!-- calling cart function  -->
<?php
cart();
?>
<!-- second child -->
<nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
  <ul class="navbar-nav me-auto">
  <?php
       
       if(!isset($_SESSION['user'])){
        echo "<li class='nav-item'>
        <a class='nav-link active' aria-current='page' href='#'>Welcome Guest</a>
      </li>";
         
    }else{
            echo "<li class='nav-item'>
            <a class='nav-link active' aria-current='page' href='#'>Welcome ".$_SESSION['user']."</a></li>";
          }  


        if(!isset($_SESSION['user'])){
      echo "<li class='nav-item'>
      <a class='nav-link'  href='./users_area/user_login.php'>Login</a>
    </li>";
       
  }else{
          echo "<li class='nav-item'>
          <a class='nav-link'  href='./users_area/logout.php'>Logout</a>
        </li>";
        }  
    ?>
  </ul>
</nav>

<!-- Third child -->
<div class="bg-light">
  <h3 class="text-center"> Coming Soon </h3>
  <p class="text-center"> Welcome to A Store</p>
</div>

<!-- fourth child_table -->
<div class="container">
<div class="row">
  <form action="" method="post">
  <table class="table table-bordered text-center">
    
      <!-- php code to display dynamic data -->
      <?php
       
       $get_ip_address = getIPAddress();
       $total_price=0;
       $cart_query="select * from cart_details where ip_address='$get_ip_address'";
       $result=mysqli_query($con, $cart_query);
       $result_count=mysqli_num_rows($result);
       if($result_count>0){
        echo "<thead>
        <tr>
          <th>Product Title</th>
          <th>Product Image</th>
          <th>Quantity</th>
          <th>Total Price</th>
          <th>Remove</th>
          <th colspan='2'>Operations</th>
  
        </tr>
      </thead>
      <tbody>";

       while($row=mysqli_fetch_array($result)){
         // fetching the product_id using mysqli_fetch_array
         $product_id=$row['product_id'];
         $select_products="select * from products where product_id=$product_id";
         $result_products=mysqli_query($con,  $select_products);
         while($row_product_price=mysqli_fetch_array($result_products)){
          $product_price= array($row_product_price['product_price']); //[9,8]
          // fetching price not as an array ,single price
          $price_table=$row_product_price['product_price'];
          $product_title=$row_product_price['product_title'];
          $product_image1=$row_product_price['product_image1'];

          $product_values= array_sum($product_price); //[17]
          $total_price+=$product_values; //17
   
      // you can concatenate or use double quote and curly brace to enclose entire string
      // echo "<tr>
        // <td>" . $product_title . "</td>
        // <td><img src='./admin/product_images/" . $product_image1 . "' alt='' class='cart_img'></td>
        // <td><input type='text' name='qty' id='' class='form-input w-50' ></td>";

          echo "<tr>
          <td>{$product_title}</td>
          <td><img src='./admin/product_images/{$product_image1}' alt='' class='cart_img'></td>
          <td><input type='text' name='qty' id='' class='form-input w-50' ></td>";
  
      $get_ip_address = getIPAddress();
      if(isset($_POST['update_cart'])){
        // whatever value input in a input field stores in $quantity
       $quant=$_POST['qty'];
       $select_cart="select * from cart_details where ip_address='$get_ip_address' and product_id=$product_id";
       $result_cart=mysqli_query($con,$select_cart);
       $row_cart=mysqli_fetch_array($result_cart);
       $current_quantity = $row_cart['quantity'];
       $current_price = $row_cart['product_price'];
       $new_price = $price_table * $quant;
       $update_cart="update cart_details set quantity='$quant', price=$new_price where ip_address='$get_ip_address' and product_id=$product_id";
       echo "SQL query: ".$update_cart; // Output the SQL query to the page
       $result_products_quantity=mysqli_query($con,$update_cart);
       if (!$result_products_quantity) {
           echo "Error: " . mysqli_error($con);
       } else {
           $total_price = $total_price - ($current_price * $current_quantity) + $new_price;
       }
   }


   


      echo "<td><p><span>$</span>{$price_table}</p></td>
        <td><input type='checkbox' name='remove[]' value='{$product_id}'></td>
        <td>

          <input type='submit' value='Update Cart' class='bg-info px-2 py-1 mx-2' name='update_cart'>
        
          <input type='submit' value='Remove Cart' class='bg-info px-2 py-1 mx-2' name='remove_cart'>
        </td>
      </tr>";

       }}
   
} else{
  echo "<h2 class='text-center text-danger'>cart is empty</h2>";
} 
?>
 
    </tbody>
  </table>


  <!-- subtotal -->
  <div class="d-flex mb-3">
    <?php
      
   $get_ip_address = getIPAddress();
   
   $cart_query="select * from cart_details where ip_address='$get_ip_address'";
   $result=mysqli_query($con, $cart_query);
   $result_count=mysqli_num_rows($result);
   if($result_count>0){
    echo "<h4 class='px-2 py-1'>Subtotal: <strong class='text-info'>$$total_price </strong></h4>
    <input type='submit' value='Continue Shopping' class='bg-info px-3 py-2 mx-3' name='continue_shopping'>
    <button class='p-2 py-2'><a href='./users_area/checkout.php' class='text-dark text-decoration-none'>Check Out</a></button>";
   }
   else{
    echo " <input type='submit' value='Continue Shopping' class='bg-info px-3 py-2 mx-3' name='continue_shopping'>";
   }
   if(isset($_POST['continue_shopping'])){
    echo "<script>window.open('index.php','_self')</script>";
   }
    ?>
  
</div>
</div>
</div>
</form>

<!-- function to remove item -->
<?php
function remove_cart_item(){
global $con;
if(isset($_POST['remove_cart'])){
  // remove items using name <input type="checkbox" name="remove[]
  foreach($_POST['remove'] as $remove_id){
  // echo $remove_id;
  $delete_q="Delete from cart_details where product_id='$remove_id'";
  $run_del=mysqli_query($con,$delete_q);
  if($run_del){
    echo "<script>window.open('cart.php','_self')</script>";
  }
  }
}
}
  echo $remove_item=remove_cart_item();


?>
<!-- last child -->
<!-- include footer -->
<?php
include('./includes/footer.php')
?>
    </div>


    <!-- bootstrap js  link  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  </body>
</html>




