<?php
 
$conn = mysqli_connect('localhost','root','1234','wisdom',3307);
if(!$conn){
    die('Connection error: ' .mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');


?>