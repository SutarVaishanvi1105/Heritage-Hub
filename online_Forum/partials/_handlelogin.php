<?php
// session_start(); // Start session at the beginning
// $showError = "false";  // Default value
// if($_SERVER["REQUEST_METHOD"]=="POST"){
//     include "db_connect.php";

//     $email=$_POST['loginUserName'];
//     $password=$_POST['loginPassword'];

//     $existsql = "SELECT * FROM `iforum_login` WHERE user_email='$email'";
//     $result = mysqli_query($conn, $existsql);
//     $numRows = mysqli_num_rows($result);
//     if($numRows==1){
//         while($row=mysqli_fetch_assoc($result)){
//             if(password_verify($password,$row['user_password'])){
//                 session_start();
//                 $_SESSION['loggedin']=true;
//                 $_SESSION['sno']=$row['sno'];
//                 $_SESSION['useremail']=$email;
//                 echo "logged in:".$email;      
//             }
//             else{
//                 $showError = "Invalid Password";
//                 // echo "unable to login";
//                 header("Location: /php_practice/online_Forum/OForum.php?login=false&error=$showError");
//             }
//         }
//         header("Location: /php_practice/online_Forum/OForum.php");
//     }
// }
?>


<?php
session_start(); // Start session at the beginning
$showError = "false";  // Default value

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "db_connect.php";

    $email = $_POST['loginUserName'];
    $password = $_POST['loginPassword'];

    $existsql = "SELECT * FROM `iforum_login` WHERE user_email = ?";
    $stmt = mysqli_prepare($conn, $existsql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $numRows = mysqli_num_rows($result); // Fix: Check the number of rows

    if ($numRows == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['user_password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['sno'] = $row['sno'];
            $_SESSION['useremail'] = $email; // Fix: Assign the email to the session
            header("Location: /php_practice/online_Forum/OForum.php");
            exit;
        } else {
            $showError = "Invalid Password";
            header("Location: /php_practice/online_Forum/OForum.php?login=false&error=$showError");
            exit;
        }
    } else {
        $showError = "User not found";
        header("Location: /php_practice/online_Forum/OForum.php?login=false&error=$showError");
        exit;
    }
}
?>
