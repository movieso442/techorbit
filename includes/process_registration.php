 <?php 

include '../includes/db_connection.php';

include '../includes/db_connection.php';

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $role = mysqli_real_escape_string($conn, $_POST['role']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
   $currentDate = date('Y-m-d');

   $select = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');


   if(Empty( $name) || Empty( $email) || Empty( $role) || Empty( $pass ) || Empty( $cpass)){
    $message[] = 'All fields required';
   }elseif($pass!=$cpass){
    $message[] = 'password does not match';
   }
   elseif(mysqli_num_rows($select) > 0){
      $message[] = 'user already exist!';
   }else{
      mysqli_query($conn, "INSERT INTO `users`(name, email, password, role, created_at) VALUES('$name', '$email', '$pass','$role', '$currentDate')") or die('query failed');
      $message[] = 'registered successfully!';
      header('location:../pages/login.php');
   }

}

?>