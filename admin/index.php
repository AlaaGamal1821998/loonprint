<?php

include "init.php";

include "include/languages/en.php";

//echo lang('message').' '.lang('admin');

$stmt=$conn->prepare(" SELECT * FROM users");
                                           
$stmt->execute();


if($_SERVER ['REQUEST_METHOD']== 'POST' ){
  
    $name = $_POST['user'];
    $pass = $_POST['password'];
    $hashpass = sha1($pass);
    
    $stmt=$conn->prepare(" SELECT user_name,user_pass  FROM userss WHERE user_name=? AND user_pass=? ");
   $stmt->execute(array($name,$hashpass));
    $count=$stmt->rowCount();
    echo $count;
    if($count>0){
      $_SESSION['USERNAME']=$name;  
      header('location:department.php');
      exit();
      }
    
                                      
                                             
    }                                        
?>

<div class="login-form">
<div class="container">
    <h1 class="text-center">Login Form</h1>
    <form class="login" action="<?php echo $_SERVER ['PHP_SELF'] ?>" method="POST" >
  
  <input type="text" class="form-control m-2" name="user"  autocompelete="off" placeholder="userName">
  <input type="password" class="form-control m-2" name="password"  autocompelete="off" placeholder="userPassword">
  <input  class="btn btn-primary m-2" value="Login" type="submit">

</form>

</div></div>
<?php 
include "include/temp/Footer.php";