<?php
include 'db.php';

$id = $_POST['id'];
$subject = $_POST['subject'];

//echo $id;
//echo $subjectname;
if ($subject == "") {
    echo "required";
} else {
    $sql = "UPDATE `wisdom`.`subject` SET `subject`='$subject' WHERE  `id`=$id;";
    if ($conn->query($sql) === TRUE) {
        echo "Subject edited successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
