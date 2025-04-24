<?php
include "partials/db_connect.php";
session_start();

if (isset($_GET['thread_id'])) {
    $thread_id = $_GET['thread_id'];
    $user_id = $_SESSION['sno'];

    $sql = "DELETE FROM `threads` WHERE thread_id='$thread_id' AND thread_user_id='$user_id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        echo "Failed to delete the thread.";
    }
}
?>
