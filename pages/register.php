 <?php 

include '../includes/db_connection.php';

include '../includes/db_connection.php';

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $role = mysqli_real_escape_string($conn, $_POST['role']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

   $select = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

    if(mysqli_num_rows($select) > 0){
      $message[] = 'user already exist!';
    }elseif(Empty( $name) || Empty( $email) || Empty( $role) || Empty( $pass ) || Empty( $cpass)){
    $message[] = 'All fields required';
   }elseif($pass!=$cpass){
    $message[] = 'password does not match';
   }
   else{
      mysqli_query($conn, "INSERT INTO `users`(name, email, password, role) VALUES('$name', '$email', '$pass','$role')") or die('query failed');
      $message[] = 'registered successfully!';
      header('location:login.php');
   }

}
include '../components/header.php';
 include '../components/navbar.php';
?>
    <div class="container">
        <div class="intro-panel">
            <div class="intro-content">
                <div class="logo-container">
                    <img src="https://via.placeholder.com/80x80.png" alt="Company Logo" class="logo">
                </div>
                <h2>Company Name</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio, rerum.</p>
                <a href="#" class="btn-get-started">Get Started</a>
            </div>
            <div class="copyright">
                <p>&copy; 2045 Company</p>
            </div>
        </div>

        <div class="form-panel">
            <div class="form-wrapper">
                <?php
                 if(isset($message)){
                 foreach($message as $message){
                    echo '<div class="message" onclick="this.remove();">'.$message.'</div>';
              }
            }
           ?>

                <div id="register-form" class="form-container">
                    <h1 class="form-title">Welcome!</h1>
                    <p class="form-instruction">Let's get you signed up!</p>
                    <form action="" method="post" novalidate>
                        <div class="form-group">
                            <label for="name-register">Name</label>
                            <input type="text" id="name-register" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email-register">Email</label>
                            <input type="email" id="email-register" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="role-register">Account Type</label>
                            <select name="role" id="">
                              <option value="admin">Admin</option>
                              <option value="organizer">Organizer</option>
                              <option value="attendee">Attendee</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="password-register">Password</label>
                            <input type="password" id="password-register" name="password" >
                        </div>
                        <div class="form-group">
                            <label for="confirm-password">Confirm Password</label>
                            <input type="password" id="confirm-password" name="cpassword">
                            
                        </div>
                        <button type="submit" class="btn-submit" name="submit">Register</button>
                    </form>
                    <p class="terms-notice">By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</p>
                    <div class="toggle-link">
                        <span>Already a member? <a href="login.php" id="show-login">Login</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <?php include '../components/footer.php'?>