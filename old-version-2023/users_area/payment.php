<?php
include('../includes/connect.php');
include('../functions/common_functions.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment page</title>
   <!-- bootstrap css link -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
   <link rel="stylesheet" href="/style.css">
   <style>
  .pay_img{
    width: 100%;
  }

  .profile_img{
  width: 90%;
  height: 100%; 
  display:block;
  margin:auto;
  
}
   </style>
</head>
<body>
   <!--navbar -->
 
   <div class="container-fluid p-0">
    <!-- first child -->
       <nav class="navbar navbar-expand-lg navbar-light bbg-light">
  <div class="container-fluid">
    
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="../index.php">Add More</a>
        </li>
                <li class="nav-item">
          <a class="nav-link" href="profile.php">My Info</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Help</a>
        </li>
         </ul>
         </div>
  </div>
</nav>

  <!-- php code to access user id -->
  <?php
  $users_ip=getIPAddress();
  $get_user="select * from user_table where user_ip='$users_ip'";
  $result=mysqli_query($con,$get_user);
  $row_query=mysqli_fetch_array($result);
  //$user_id=$run_query['user_id column name present inside database']
  $user_id=$row_query['user_id'];

  ?>
  <!-- container will not take 100% of width  -->
  <div class="container">
    <h2 class="text-center text-info mt-5" >Payment Options</h2>
    <!-- side by side option we create row -->
    <div class="row d-flex justify-content-center align-items-center
    mt-5 py-4">
      <!-- giving 6 column space for this image -->
      <div class="col-md-6">
      <a href="https://www.paypal.com" target="_blank"><img src="../images/payment-methods.jpeg" alt="" class="pay_img"></a>
      </div>
      <div class="col-md-6">
      <a href="order.php?user_id=<?php echo $user_id ?>" target="_blank"><h2 class="text-center">Pay Cash</h2></a>
      <!-- echo $user_id; -->
      </div>
    </div>
    
  </div>
</body>
</html>