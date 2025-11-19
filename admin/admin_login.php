<?php

include '../components/connect.php';

session_start();

if (isset($_SESSION['admin_id'])) {
   header('location:dashboard.php');
   exit;
}

if (isset($_POST['submit'])) {

   $username = $_POST['username'];
   $username = filter_var($username, FILTER_SANITIZE_STRING);

   $pass = $_POST['pass'];
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   // ĐĂNG NHẬP ĐÚNG THEO CSDL CỦA BẠN
   $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE username = ? AND password = ?");
   $select_admin->execute([$username, $pass]);

   if ($select_admin->rowCount() > 0) {
      $fetch_admin = $select_admin->fetch(PDO::FETCH_ASSOC);

      $_SESSION['admin_id'] = $fetch_admin['id'];
      header('location:dashboard.php');
   } else {
      $message[] = 'Sai tài khoản hoặc mật khẩu!';
   }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Login</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/custom_login.css">

</head>

<body>

<?php
if (isset($message)) {
   foreach ($message as $msg) {
      echo '
      <div class="message">
         <span>' . $msg . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<section class="box">

   <form action="" method="POST">
      <h1>Đăng nhập Admin</h1>
      <ul>
         <li><label>Tên đăng nhập</label></li>
         <li><input type="text" name="username" maxlength="50" required placeholder="Nhập username"></li>

         <li><label>Mật khẩu</label></li>
         <li><input type="password" name="pass" maxlength="50" required placeholder="Nhập mật khẩu"></li>
      </ul>

      <input type="submit" value="Đăng nhập" name="submit" class="button">
   </form>

</section>

</body>

</html>
