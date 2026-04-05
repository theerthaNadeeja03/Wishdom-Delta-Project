<?php
// include __DIR__ . '/db.php'; 
include 'db.php'; 
if (isset($_POST['user_id'], $_POST['status_id'])) {

    $user_id = intval($_POST['user_id']);
    $status_id = intval($_POST['status_id']);

    $sql = "UPDATE user SET status_id = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $status_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        echo "success";
    } else {
        echo "Failed to update";
    }
}
