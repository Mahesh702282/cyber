<?php
$conn = mysqli_connect("localhost","root","","cyber",3308);

if(isset($_POST['reset'])){
    $username = $_POST['username'];
    $newpass = $_POST['newpass'];

    $sql = "UPDATE users SET password='$newpass' WHERE username='$username'";
    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Password Reset Successfully'); window.location='index.php';</script>";
    } else {
        echo "Error";
    }
}
?>

<form method="post">
    <h2>Forgot Password</h2>
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="newpass" placeholder="Enter New Password" required><br><br>
    <button type="submit" name="reset">Reset Password</button>
</form>