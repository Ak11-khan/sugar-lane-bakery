<?php
// include('./includes/connect.php');

// getting products
function get_product(){
  global $con;
  // condition to check isset or not
if(!isset($_GET['categories'])){
  if(!isset($_GET['brands'])){

    // selecting by random order with limit 
$select_query="select * from products order by rand() limit 0,5";
$result_query=mysqli_query($con,$select_query);
// for fetching single data) 
// $row=mysqli_fetch_assoc($result_query);
// echo $row['product_title'];

while($row=mysqli_fetch_assoc($result_query)){
  $product_id=$row['product_id'];
  $product_title=$row['product_title'];
  $product_description=$row['product_description'];
  $product_image1=$row['product_image1'];
  $product_price=$row['product_price'];
  $categories_id=$row['categories_id'];
  $brand_id=$row['brand_id'];
  echo "<div class='col-md-4 mb-2' >

  <div class='card' style='width: 18rem;'>
         <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
         <div class='card-body'>
           <h5 class='card-title'>$product_title</h5>
           <p class='card-text'>$product_description.</p>
           <p class='card-text'>$$product_price</p>
           <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
           <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
        </div>
  </div>
</div>";
  }
}
}
}

// getting all products for product home button
function get_all_products(){
  global $con;
  // condition to check isset or not
if(!isset($_GET['categories'])){
  if(!isset($_GET['brands'])){

    // selecting by random order with limit 
$select_query="select * from products order by rand()";
$result_query=mysqli_query($con,$select_query);
// for fetching single data) 
// $row=mysqli_fetch_assoc($result_query);
// echo $row['product_title'];

while($row=mysqli_fetch_assoc($result_query)){
  $product_id=$row['product_id'];
  $product_title=$row['product_title'];
  $product_description=$row['product_description'];
  $product_image1=$row['product_image1'];
  $product_price=$row['product_price'];
  $categories_id=$row['categories_id'];
  $brand_id=$row['brand_id'];
  echo "<div class='col-md-4 mb-2' >

  <div class='card' style='width: 18rem;'>
         <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
         <div class='card-body'>
           <h5 class='card-title'>$product_title</h5>
           <p class='card-text'>$product_description.</p>
           <p class='card-text'>$$product_price</p>
           <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
           <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
        </div>
  </div>
</div>";
  }
}
}
}
// getting unique categories to show results using id value
function get_unique_categories(){

  global $con;
  // condition to check isset or not
if(isset($_GET['categories'])){
  $categories_id=$_GET['categories'];
$select_query="select * from products where categories_id=$categories_id";
$result_query=mysqli_query($con,$select_query);
$num_of_row=mysqli_num_rows($result_query);
if($num_of_row==0){
  echo "<h2 class='text-center text-danger'> No stock for this category</h2>";
}
while($row=mysqli_fetch_assoc($result_query)){
  $product_id=$row['product_id'];
  $product_title=$row['product_title'];
  $product_description=$row['product_description'];
  $product_image1=$row['product_image1'];
  $product_price=$row['product_price'];
  $categories_id=$row['categories_id'];
  $brand_id=$row['brand_id'];
  echo "<div class='col-md-4 mb-2' >

  <div class='card' style='width: 18rem;'>
         <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
         <div class='card-body'>
           <h5 class='card-title'>$product_title</h5>
           <p class='card-text'>$product_description.</p>
           <p class='card-text'>$$product_price</p>
           <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
           <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
        </div>
  </div>
</div>";
  }
}
}

// getting unique brands
function get_unique_brands(){

  global $con;
  // condition to check isset or not
if(isset($_GET['brands'])){
  $brand_id=$_GET['brands'];
$select_query="select * from products where brand_id=$brand_id";
$result_query=mysqli_query($con,$select_query);
$num_of_row=mysqli_num_rows($result_query);
if($num_of_row==0){
  echo "<h2 class='text-center text-danger'> This Brand is not available for service  </h2>";
}

while($row=mysqli_fetch_assoc($result_query)){
  $product_id=$row['product_id'];
  $product_title=$row['product_title'];
  $product_description=$row['product_description'];
  $product_image1=$row['product_image1'];
  $product_price=$row['product_price'];
  $categories_id=$row['categories_id'];
  $brand_id=$row['brand_id'];
  echo "<div class='col-md-4 mb-2' >

  <div class='card' style='width: 18rem;'>
         <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
         <div class='card-body'>
           <h5 class='card-title'>$product_title</h5>
           <p class='card-text'>$product_description.</p>
           <p class='card-text'>$$product_price</p>
           <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
           <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
        </div>
  </div>
</div>";
  }
}
}
 // displaying brands in sidenav
function get_brands(){
  global $con;
  $select_brands="select * from brands";
 $result_brands=mysqli_query($con,$select_brands);

//  It is only fetching 1 record from database 
//  $row_data=mysqli_fetch_assoc($result_brands);
//  echo $row_data['brand_title'];

while($row_data=mysqli_fetch_assoc($result_brands)){
// brand title for fetching brands
  $brand_title=$row_data['brand_title'];
  $brand_id=$row_data['brand_id'];
  echo " <li class='nav-item' >
  <a href='index.php?brands=$brand_id' class='nav-link text-light'>$brand_title</a>
</li>";
  }
}
// displaying categories in sidenav

function get_category(){
  global $con;
$select_categories="select * from categories";
 $result_categories=mysqli_query($con,$select_categories);

//  It is only fetching 1 record from database 
//  $row_data=mysqli_fetch_assoc($result_categories);
//  echo $row_data['category_title'];

while($row_data=mysqli_fetch_assoc($result_categories)){
// cate title for fetching categories
  $cat_title=$row_data['category_title'];
  $cat_id=$row_data['category_id'];
  echo " <li class='nav-item' >
  <a href='index.php?categories=$cat_id' class='nav-link text-light'>$cat_title</a>
</li>";
  }
}
// searching product

function search_product(){
  global $con;
  if(isset($_GET['search_data_p'])){
    $search_data_value=$_GET['search_data'];
   $search_query="select * from products where product_keywords like '%$search_data_value%'";
$result_query=mysqli_query($con,$search_query);
$num_of_row=mysqli_num_rows($result_query);
if($num_of_row==0){
  echo "<h2 class='text-center text-danger'> No results match. No products found on this category!  </h2>";
}
while($row=mysqli_fetch_assoc($result_query)){
  $product_id=$row['product_id'];
  $product_title=$row['product_title'];
  $product_description=$row['product_description'];
  $product_image1=$row['product_image1'];
  $product_price=$row['product_price'];
  $categories_id=$row['categories_id'];
  $brand_id=$row['brand_id'];
  echo "<div class='col-md-4 mb-2' >

  <div class='card' style='width: 18rem;'>
         <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
         <div class='card-body'>
           <h5 class='card-title'>$product_title</h5>
           <p class='card-text'>$product_description.</p>
           <p class='card-text'>$$product_price</p>
           <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
           <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
        </div>
  </div>
</div>";
  }
}}
// view details functions
function view_details(){
  global $con;
  // condition to check isset or not
  if(isset($_GET['product_id'])){
if(!isset($_GET['categories'])){
  if(!isset($_GET['brands'])){
    // getting id from url
   $product_id=$_GET['product_id'];
    // selecting by random order with limit 
$select_query="select * from products where product_id= $product_id";
$result_query=mysqli_query($con,$select_query);
while($row=mysqli_fetch_assoc($result_query)){
  $product_id=$row['product_id'];
  $product_title=$row['product_title'];
  $product_description=$row['product_description'];
  $product_image1=$row['product_image1'];
  $product_image2=$row['product_image2'];
  $product_image3=$row['product_image3'];
  $product_price=$row['product_price'];
  $categories_id=$row['categories_id'];
  $brand_id=$row['brand_id'];
  echo "<div class='col-md-4 mb-2' >

  <div class='card' style='width: 18rem;'>
         <img src='./admin/product_images/$product_image1' class='card-img-top' alt='$product_title'>
         <div class='card-body'>
           <h5 class='card-title'>$product_title</h5>
           <p class='card-text'>$product_description.</p>
           <p class='card-text'>$$product_price</p>
           <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
           <a href='index.php' class='btn btn-secondary'>Go Home</a>
        </div>
  </div>
</div>



<div class='col-md-8'>
<!-- related images -->
<div class='row'>
 
<div class='col-md-12'>
  <h4 class='text-center text-info mb-5'>Related Products</h4>
</div>
<div class='col-md-6'>
<img src='./admin/product_images/$product_image2' class='card-img-top' alt='$product_title'>
</div>
<div class='col-md-6'>
<img src='./admin/product_images/$product_image3' class='card-img-top' alt='$product_title'>
</div>
</div>
  </div>
   ";
  }
}
}
  }
}

//  get ip address function

function getIPAddress() {  
  //whether ip is from the share internet  
   if(!empty($_SERVER['HTTP_CLIENT_IP'])) {  
              $ip = $_SERVER['HTTP_CLIENT_IP'];  
      }  
  //whether ip is from the proxy  
  elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {  
              $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];  
   }  
//whether ip is from the remote address  
  else{  
           $ip = $_SERVER['REMOTE_ADDR'];  
   }  
   return $ip;  
}  
// $ip = getIPAddress();  
// echo 'User Real IP Address - '.$ip;  


// cart function for selecting and inserting in cart using ip and id 

function cart(){
if(isset($_GET['add_to_cart'])){
global $con;
$get_ip_address = getIPAddress();
$get_product_id=$_GET['add_to_cart'];
$select_query="select * from cart_details where ip_address='$get_ip_address' and product_id=$get_product_id";
$result_query=mysqli_query($con,$select_query);
$num_of_row=mysqli_num_rows($result_query);
if($num_of_row>0){
  echo "<script>alert('This item is already present in cart')</script>";

  echo "<script>window.open('index.php','_self')</script>";
}else{
  $insert_query="insert into cart_details (product_id,ip_address,quantity)
  values ($get_product_id,'$get_ip_address','0')";
  $result_query=mysqli_query($con,$insert_query);
  echo "<script>alert('Item is added successfully')</script>";
  echo "<script>window.open('index.php','_self')</script>";
}
}
}
// function to get cart item numbers

function cart_item(){
  if(isset($_GET['add_to_cart'])){
    global $con;
    $get_ip_address = getIPAddress();
    
    $select_query="select * from cart_details where ip_address='$get_ip_address'";
    $result_query=mysqli_query($con,$select_query);
    $count_cart_item=mysqli_num_rows($result_query);
    
    }else{
      global $con;
      $get_ip_address = getIPAddress();
      
      $select_query="select * from cart_details where ip_address='$get_ip_address'";
      $result_query=mysqli_query($con,$select_query);
      $count_cart_item=mysqli_num_rows($result_query);
      
    }
    echo $count_cart_item;
    }

    // Total price function

    function total_cart_price(){
      global $con;
      $get_ip_address = getIPAddress();
      $total_price=0;
      $cart_query="select * from cart_details where ip_address='$get_ip_address'";
      $result=mysqli_query($con, $cart_query);
      while($row=mysqli_fetch_array($result)){
        // fetching the product_id using mysqli_fetch_array
        $product_id=$row['product_id'];
        $select_products="select * from products where product_id='$product_id'";
        $result_products=mysqli_query($con,  $select_products);
        while($row_product_price=mysqli_fetch_array($result_products)){
         $product_price= array($row_product_price['product_price']); //[9,8]
         $product_values= array_sum($product_price); //[17]
         $total_price+=$product_values; //17
    }
  }
  echo $total_price;
}

// get user order details

function get_user_details(){
 global $con;
 $username = $_SESSION['user'];
 $get_details="select * from user_table where username='$username'";
 $result_query=mysqli_query($con, $get_details);
 while($row_order=mysqli_f){

 }


}




?>
