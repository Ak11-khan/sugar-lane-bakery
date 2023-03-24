<?php


$con=mysqli_connect('localhost','root','','Mystore');


if (mysqli_connect_error()) {
  die('fail');
} else {
echo 'success';
}

?>