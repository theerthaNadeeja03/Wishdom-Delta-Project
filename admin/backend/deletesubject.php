<?php
include 'db.php';
$id = $_POST['id'];
//echo $id;

$sql = "DELETE FROM subject WHERE id = $id";
if ($conn->query($sql) === TRUE){
    echo "sucess";
}else{
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>