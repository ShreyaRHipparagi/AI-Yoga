<?php
require('acc/db.php'); 
$err = false;
$success = false;

if(isset($_POST['signup'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    
    // Check if username or email already exists
    $checkSql = "SELECT COUNT(*) FROM user WHERE username = '$username' OR email = '$email'";
    $checkRes = mysqli_query($conn, $checkSql);
    $count = mysqli_fetch_array($checkRes)[0];
    
    if($count > 0){
        $err = "Username or Email already exists!";
    } else {
        $defaultProfile = "https://api.earnprotector.com/adminhai/profile/sc_connect.png";
        $defaultBio = "Hii I Am New Here...";
        
        $sql = "INSERT INTO user(name, username, email, password, type, bio, proflie, user_status) 
                VALUES ('$name', '$username', '$email', '$pass', '$type', '$defaultBio', '$defaultProfile', 'ok')";
        $res = mysqli_query($conn, $sql);
        
        if($res){
            $success = true;
        } else {
            $err = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - YogaAI</title>
    <link rel="stylesheet" type="text/css" href="src/login/css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <link rel="stylesheet" href="src/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
</head>
<body>
<?php
session_start();
require('includes/nav.php');
?>
<main>
<?php
if($err){
    echo '<div class="alert alert-danger alert-dismissible fade show my-4 m-4" role="alert">
    <strong>Error!</strong> '.$err.'
  </div>';
}
if($success){
    echo '<div class="alert alert-success alert-dismissible fade show my-4 m-4" role="alert">
    <strong>Success!</strong> Account created successfully! <a href="login.php">Login here</a>
  </div>';
}
?>
    <div class="container">
        <div class="img">
            <lottie-player src="https://assets8.lottiefiles.com/packages/lf20_yupefrh2.json" background="transparent" speed="1" loop autoplay></lottie-player>
        </div>
        <div class="login-content">
            <form method="post" action="singup.php">
                <img src="src/images/user.svg">
                <h2 class="title">Create Account</h2>
                
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <h5>Full Name</h5>
                        <input class="input" name="name" type="text" required/>
                    </div>
                </div>
                
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-at"></i>
                    </div>
                    <div class="div">
                        <h5>Username</h5>
                        <input class="input" name="username" type="text" required/>
                    </div>
                </div>
                
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="div">
                        <h5>Email</h5>
                        <input class="input" name="email" type="email" required/>
                    </div>
                </div>
                
                <div class="input-div pass">
                    <div class="i"> 
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Password</h5>
                        <input class="input" name="password" type="password" required/>
                    </div>
                </div>
                
                <div class="form-group mt-4">
                    <label style="color: #000; font-weight: 600;">Account Type:</label>
                    <div class="mt-2">
                        <input type="radio" name="type" value="user" id="user" checked>
                        <label for="user">Student</label>
                        &nbsp;&nbsp;
                        <input type="radio" name="type" value="teacher" id="teacher">
                        <label for="teacher">Teacher</label>
                    </div>
                </div>
                
                <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                    <input class="btn btn-primary" style="background: linear-gradient(-45deg, #cf11da 0%, #3482fd 100%);
                    border:none" type="submit" name="signup" value="Sign Up">
                </div>
                <p> <a style="color: #0d6efd;text-decoration: none;font-weight: 700;" href="login.php">Already Have Account? Login Here...</a></p>
            </form>
        </div>
    </div>
</main>
<script type="text/javascript" src="src/login/js/main.js"></script>

<?php
require('includes/footer.php');
?>
