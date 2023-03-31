<?php
include('../includes/connect.php');
include('../functions/common_functions.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA Compatible" content ="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <title>Admin Area</title>
 <!-- bootstrap css link -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
 <!-- font awesome  -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="../style.css">
<style>
@media (max-width: 768){

  
}
.image_pro{

width: 50px;
height: 50px; 
}
.image_peo{

width: 60px;
height: 60px; 
}
.admin_image{
  width: 100px;
  object-fit: contain;
}
.img1
{
  width: 50px;
height: 50px;  
}

</style>
</head>
<body>
<!-- navbar -->
<div class="container-fluid p-0" >
  <!-- first child -->
  <nav class="navbar navbar-expand-lg navbar-light bg-info" >
    <div class="container-fluid">
      <img src="../images/logo.png" alt="" class="logo">
      <nav class="navbar navbar-expand-lg" >
        <ul class="navbar-nav">
          <li class="nav-item">
           <a href="" class="nav-link">Welcome Admin</a>
          </li>
        </ul>
      </nav>
    </div>
  </nav>
  <!-- second child -->
  <div class="bg-light">
       <h3 class="text-center p-2">Manage Items</h3>
</div>

<!-- third child -->
<div class="row">
  <div class="col md-12 bg-secondary p-1 d-flex align-items-center">
   <div class="p-3">
    <a href="#"><img src="../images/Orangejuice.jpeg" alt="" class="admin_image"></a>
    <p class="text-light text-center">Admin</p>
   </div>
   <!-- button*10>a.nav-link.text-light.bg-info.my-1 -->
   <div class="button text-center">
    <button><a href="insert_products.php" class="nav-link text-light bg-info my-1">Insert Product</a></button>
    <button><a href="index.php?view_products" class="nav-link text-light bg-info my-1">View Products</a></button>
    <!-- get variable index.php?insert_categories -->
    <button><a href="index.php?insert_categories" class="nav-link text-light bg-info my-1">Insert categories</a></button>
    <button><a href="index.php?view_categories" class="nav-link text-light bg-info my-1">View categories</a></button>
    <button><a href="index.php?insert_brand" class="nav-link text-light bg-info my-1">Insert Brand</a></button>
    <button><a href="index.php?view_brands" class="nav-link text-light bg-info my-1">View Brand</a></button>
    <button><a href="index.php?list_orders" class="nav-link text-light bg-info my-1">All Orders</a></button>
    <button><a href="index.php?list_payments" class="nav-link text-light bg-info my-1">All payments</a></button>
    <button><a href="index.php?list_users" class="nav-link text-light bg-info my-1">List users</a></button>
    <button><a href="../users_area/logout.php" class="nav-link text-light bg-info my-1">Logout</a></button>
   </div>
  </div>
</div>
</div>

<!-- Fourth child -->

<div class="container my-3">

<?php
if(isset($_GET['insert_categories'])){
  include('insert_categories.php');
}
if(isset($_GET['insert_brand'])){
  include('insert_brand.php');
}
if(isset($_GET['view_products'])){
  include('view_products.php');
}
if(isset($_GET['edit_products'])){
  include('edit_products.php');
}
if(isset($_GET['del_product'])){
  include('delete_product.php');
  // echo "file exist";
}

if(isset($_GET['view_categories'])){
  include('view_categories.php');
  // echo "file exist";
}
if(isset($_GET['view_brands'])){
  include('view_brands.php');
  }
  if(isset($_GET['edit_category'])){
    include('edit_category.php');
    }
    if(isset($_GET['edit_brands'])){
      include('edit_brands.php');
      }
      if(isset($_GET['edit_brands'])){
        include('edit_brands.php');
        }
        if(isset($_GET['delete_category'])){
          include('delete_category.php');
          }
          if(isset($_GET['delete_brands'])){
            include('delete_brands.php');
            }
            if(isset($_GET['list_orders'])){
              include('list_orders.php');
              }
              if(isset($_GET['list_payments'])){
                include('list_payments.php');
                }
                if(isset($_GET['list_users'])){
                  include('list_users.php');
                  }
                  if(isset($_GET['delete_order'])){
                    include('delete_order.php');
                    }
                  
                    
?>
</div>





<!-- last child -->
<div class="bg-info p-1 text-center footer">
<?php
include('../includes/footer.php');
?>
</div>

 <!-- bootstrap js  link  -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>


</html>