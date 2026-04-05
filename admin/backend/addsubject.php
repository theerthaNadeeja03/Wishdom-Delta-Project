<?php
include 'db.php';

$subjectname = $_POST['subjectname'];

if($subjectname == ""){
   echo "required";
}else{
    $sql = "INSERT INTO subject (subject)VALUES('$subjectname')";
    if($conn->query($sql)===TRUE) {
        echo "New record created successfully";
    }else{
        echo "Error: ". $sql . "<br>" . $conn->error; 
    }
}
?>