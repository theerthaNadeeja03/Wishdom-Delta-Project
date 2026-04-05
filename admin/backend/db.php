<?php
 
$conn = mysqli_connect('localhost','root','nadeejaA123','wisdom',3306);
if(!$conn){
    die('Connection error: ' .mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');


?>