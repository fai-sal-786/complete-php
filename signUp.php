<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
 $showAlert = false;
 $showError = false;
 include 'partials/_dbConnect.php';
 $username= $_POST["username"];
 $password= $_POST["password"];
 $cpassword= $_POST["cpassword"];
//  $exits=false;

 // check whether this username exists
 $existSql = "SELECT *  FROM  `users` where username = '$username'";
 $result = mysqli_query($conn, $existSql);
     $numExistRows = mysqli_num_rows($result);     
 if($numExistRows > 0){
  // $exists = true;
   $showError = "Username Already Exists";
 }
 else{
  // $exists = false;
 if(($password == $cpassword)){
    $sql ="INSERT INTO `users` (`username`, `password`, `dt`) VALUES ('$username', '$password', current_timestamp())";
    $result = mysqli_query($conn, $sql);
    if($result){
       $showAlert = true;
    }
  }
  else{
     $showError = "password do not match or Username Already Exists";
  }
 }
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SignUp.Php</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
     <?php require'partials/_nav.php' ?>

     <?php

      if($showAlert){
     echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
     <strong>success!</strong>Your Acount is now created and you can login
     <button type="button" class="close" date-dismiss="alert" aria-label="close">
      <span arial-hidden="true">$times;</span>
     </button>
    </div> ';
        } 
      if($showError){
     echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
     <strong>Error!</strong>'. $showError .'
     <button type="button" class="close" date-dismiss="alert" aria-label="close">
      <span arial-hidden="true">$times;</span>
     </button>
    </div> ';
       } 
      ?>
    
    <div class="container my-5">
    <h1 class="text-centre">SignUp to  Our Website</h1>
    <form action="/LOGIN-SYSTERM/signUp.php" method="post">
  <div class="my-5">
    <label for="username" class="form-label">Username</label>
    <input type="text" name="username" class="form-control" id="username"  aria-describedby="emailHelp">
 
  <div class="my-5">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password">
  </div>
  <div class="my-5">
    <label for="cPassword" class="form-label">Confirm Password</label>
    <input type="password" class="form-control" id="cpassword" name="cpassword">
    <div id="" class="form-text">Makesure to type same password.</div>
  </div>
  
  <button type="submit" class="btn btn-primary">SignUp</button>
</form>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>