<!-- two buttons edit and update forst see what edit button action is perform -->
<?php
if(isset($_GET['edit_products'])){
  // edit id from url you can get and store ,fetch data from url
  $edit_product_id=$_GET['edit_products'];
 
$get_product="select * from products where product_id=$edit_product_id";
$result_query=mysqli_query($con,$get_product);
// we already fetch data from table in view_products 
// edit is for particular id so only fetch one time
 $row_q=mysqli_fetch_assoc($result_query);
$product_title=$row_q['product_title'];
$product_description=$row_q['product_description'];
$product_keywords=$row_q['product_keywords'];
$brand_id=$row_q['brand_id'];
$product_image1=$row_q['product_image1'];
$product_image2=$row_q['product_image2'];
$product_image3=$row_q['product_image3'];
$product_price=$row_q['product_price'];
//  echo $product_description;



}
?>

<body>
<div class="container mt-5">
 <h2 class="text-center ">Edit Product</h2>
<form action="" method="post" enctype="multipart/form-data">

<div class="form-outline w-50 m-auto mb-4">
  <label for="product_title" class="form-label">Product Title</label>
  <!-- id for label name for php -->
  <input type="text" id="product_title" name="product_title"
  value="<?php echo $product_title; ?>" class="form-control" required>
</div>

<div class="form-outline w-50 m-auto mb-4">
  <label for="product_decs" class="form-label">Product Description</label>
  <input type="textarea" id="product_decs" name="product_decs" 
  value="<?php echo $product_description; ?>" class="form-control" required>
</div>

<div class="form-outline w-50 m-auto mb-4">
  <label for="product_kw" class="form-label">Product Keywords</label>
  <input type="text" id="product_kw" name="product_kw" 
  value="<?php echo $product_keywords; ?>" class="form-control" required>
</div>

<div class="form-outline w-50 m-auto mb-4">
<label for="product_c" class="form-label">Product Categories</label>
<select class="form-select" id="product_c" name="product_category">
  <option value="Select Categories">Select Categories </option>
  <?php
            $select_query="select * from categories";
            $result_query=mysqli_query($con,$select_query);
            while($row=mysqli_fetch_assoc($result_query)){
            $category_title=$row['category_title'];
            $category_id=$row['category_id'];
            echo "<option value='$category_id'>$category_title</option>";
            }
       ?>
</select>
</div>

<div class="form-outline w-50 m-auto mb-4">
<label for="product_b" class="form-label">Product Brands</label>
<select class="form-select" id="product_b" name="product_brands">
<option value="Select Brands">Select Brands </option>
<?php  
$select_brand="select * from brand";
$result_b=mysqli_query($con,$select_brand);
 while($row_b=mysqli_fetch_assoc($result_b)){
  $brand_title=$row_b['brand_title'];
  $brand_id=$row_b['brand_id'];

  echo "<option value='$brand_id'>$brand_title</option>";

 }

?>
</select>
</div>

<div class="form-outline w-50 m-auto mb-4">
  <label for="product_img1" class="form-label">Product Image1</label>
  <div class="d-flex">
  <input type="file" id="product_img1" name="product_img1" 
  class="form-control w-90 m-auto" required>
  <img src="./product_images/<?php echo $product_image1; ?>" alt="" class=img1>
  </div>
</div>

<div class="form-outline w-50 m-auto mb-4">
  <label for="product_img2" class="form-label">Product Image2</label>
  <div class="d-flex">
  <input type="file" id="product_img2" name="product_img2" class="form-control w-90 m-auto" required>
  <img src="./product_images/<?php echo $product_image2; ?>" alt="" class=img1>
  </div>
  </div>

  <div class="form-outline w-50 m-auto mb-4">
  <label for="product_img3" class="form-label">Product Image3</label>
  <div class="d-flex">
  <input type="file" id="product_img3" name="product_img3" class="form-control w-90 m-auto" required>
  <img src="./product_images/<?php echo $product_image3; ?>" alt="" class=img1>
  </div>
  </div>

  <div class="form-outline w-50 m-auto mb-4">
  <label for="product_p" class="form-label">Product Price</label>
  <input type="text" id="product_p" name="product_p" 
  value="<?php echo $product_price; ?>" class="form-control" required>
</div>

<div class="text-center mb-4">
  <input type="submit" name="edit_pro" value="Update Product" class="btn btn-info px-3 mb-3">
</div>

<p>
  grwrgnjrlghwrhgbjwrgnbwirghwrl
  rwgbjwbgjwbglwjbhwljhbwljhbwlhjb
</p>

</form>
</div>

</body>
