<!-- connect php -->
<?php
include('../includes/connect.php');
include('../functions/common_functions.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA Compatible" content ="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <title>Welcome <?php echo $_SESSION['user']; ?></title>
    <!-- bootstrap css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<!-- font awesome  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style.css">
  <style>
.logo{
width:5%;
height:5%;
}
.profile_img{
  width: 90%;
  height: 100%; 
  display:block;
  margin:auto;
  
}
.edit_img{
  width: 100px;
  height: 100px; 
  object-fit:contain;
}


  </style>
  </head>
  <body>
    <!--navbar -->
 
    <div class="container-fluid p-0">
    <!-- first child -->
       <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <img src="../images/logo.png" alt="" class="logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../display_all.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="profile.php">My account</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../cart.php"><i class="fas fa-shopping-cart"></i><sup><?php cart_item(); ?></sup></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Subtotal: $<?php total_cart_price(); ?></a>
        </li>
        </ul>
      <form class="d-flex" role="search" action="../search_product.php"  method="get">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" 
        name="search_data">
        <input type="submit" value="search" class="btn btn-outline-light" name="search_data_p">
      </form>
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
      <a class='nav-link'  href='user_login.php'>Login</a>
    </li>";
       
  }else{
          echo "<li class='nav-item'>
          <a class='nav-link'  href='logout.php'>Logout</a>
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

<!-- fourth child -->
<div class="row">

<div class="col-md-2">
<ul class="navbar-nav bg-secondary text-center">
<li class="nav-item bg-info">
          <a class="nav-link text-light" href="#"><h4>Your profile</h4></a>
        </li>
        <?php
        // not wrapping inside while loop
       $username = $_SESSION['user'];
       $user_image="select * from user_table where username='$username' ";
       $result_query=mysqli_query($con,$user_image);
      //  fetch and save in fetch
       $fetch=mysqli_fetch_array($result_query);
      // the image that is fetched image and save in $user_image
      // from its column
       $user_image=$fetch['user_image'];

       echo "<li class='nav-item p-3'>
       <img src='user_images/$user_image' class='profile_img my-4' alt=''>
     </li>";
      
        ?>
        
        <li class="nav-item">
          <a class="nav-link text-light" href="profile.php">Pending Orders</a>
        </li>
        <li class="nav-item">
          <!-- creating variable edit_account get variable-->
          <a class="nav-link text-light" href="profile.php?edit_account">Edit Account</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="profile.php?my_orders">My Orders</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="profile.php?delete_orders">Delete Account</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="logout.php">Logout</a>
        </li>
</ul>
</div>
<div class="col-md-10 text-center">


<?php
 $username = $_SESSION['user'];
get_user_details();

if(isset($_GET['edit_account'])){
 include('./edit_account.php');
}
if(isset($_GET['my_orders'])){
  include('./user_order.php');
 }
 if(isset($_GET['delete_orders'])){
  include('./delete_account.php');
 }
?>



</div>


</div>


<!-- last child -->
<!-- include footer -->
<?php
include('../includes/footer.php')
?>
    </div>


    <!-- bootstrap js  link  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  </body>
</html>




