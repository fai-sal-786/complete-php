<?php
 $login = false;
 $showError = false;
 if($_SERVER["REQUEST_METHOD"] == "POST"){
 include 'partials/_dbConnect.php';
 $username= $_POST["username"];
 $password= $_POST["password"];

 
    $sql ="select * from users where username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result);
    if($num == 1){
       $login = true;
       session_start();
       $_SESSION['loggedin'] = true;
       $_SESSION['username'] = $username;
       header("location: welcome.php");
    }
  
  else{
     $showError = "Invalid Credientials";
  }
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login.Php</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
     <?php require'partials/_nav.php' ?>
     <?php
      if($login){
     echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
     <strong>success!</strong>You can logged-in
     <button type="button" class="close" date-dismiss="alert" aria-label="close">
     <span arial-hidden="true">$times;</span>
     </button>
    </div> ';
       } 
       if($showError){
     echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
     <strong>ERROR!</strong>'.$showError.'
     <button type="button" class="close" date-dismiss="alert" aria-label="close">
      <span arial-hidden="true">$times;</span>
     </button>
    </div> ';
       } 
      ?>
    
    <div class="container my-5">
    <h1 class="text-centre">Login to  Our Website</h1>
    <form action="/LOGIN-SYSTERM/login.php" method="post">
  <div class="my-5">
    <label for="username" class="form-label">Username</label>
    <input type="text" name="username" class="form-control" id="username"  aria-describedby="emailHelp">
 
  <div class="my-5">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password">
  </div>
  
  
  <button type="submit" class="btn btn-primary">Login</button>
</form>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>