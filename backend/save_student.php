<?php
include '../admin/backend/db.php';
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$address = $_POST['address'];
$telephone = $_POST['telephone'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$grade = $_POST['grade'];
$subjects = $_POST['subjects'];

//echo $first_name ;
//echo $last_name ;
//echo $email ;
//echo $username ;
//echo $password ;
//echo $address ;
//echo $telephone ;
//echo $dob ;
//echo $grade ;
//echo $gender ;



if ($first_name == "" || $last_name == "" ) {
    echo "required";
    
}else {
    $sql = "INSERT INTO user(first_name,last_name,email,username,password,address,phone,dob,gender,status_id,grade_id,reg_date)
VALUES('$first_name','$last_name','$email','$username','$password','$address','$telephone','$dob','$gender',3,'$grade',NOW())";

    if ($conn->query($sql) === TRUE) {

        $student_id = $conn->insert_id;
        foreach ($subjects as $subject_id) {
            $conn->query("INSERT INTO user_has_subject(user_id,subject_id)VALUES('$student_id','$subject_id')");
        }
        echo "success";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
/*
$birthdayDate = DateTime::createFromFormat('Y-m-d', $dob);
$today = new DateTime();
if (!$birthdayDate || $birthdayDate > $today) {
    echo "invalid bday";
    exit();
}
if (!ctype_digit($telephone)) {
    echo "only numbers";
    exit();
}
if (strlen($telephone) != 10) {
    echo "invalid phone";
    exit();
}*/ 
