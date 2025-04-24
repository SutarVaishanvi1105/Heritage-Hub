<?php
include "partials/db_connect.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $thread_id = $_POST['thread_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $user_id = $_SESSION['sno'];

    $sql = "UPDATE `threads` SET thread_title='$title', thread_description='$description' WHERE thread_id='$thread_id' AND thread_user_id='$user_id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        echo "Failed to update the thread.";
    }
}
?>
