<?php 
session_start();

$nonavbar="";
if(isset($_SESSION['USERNAME'])){
include "init.php";



$adminarray=array(0,1);
$action='';
if(isset($_GET['action'])){
   $action=$_GET['action'];
}else{
    $action='mange';
}

if($action=="mange"){
  $stmt=$conn->prepare(" SELECT * FROM userss ORDER BY user_id DESC ");
  $stmt->execute();
  $rows= $stmt->fetchAll();
  ?>

 <div class="container">
  <di class="card text-center">
  <div class="card-header">
    Featured
  </div>
  <div class="card-body">
    <h5 class="card-title">ALL USERS</h5>
    <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
    <a href="user.php?action=add" class="btn btn-primary">Add User</a>
  
  </div>
  <div class="card-footer text-body-secondary">
    2 days ago
  </div>

<!-- On tables -->
<table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">NAME</th>
      <th scope="col">EMAIL</th>
      <th scope="col">DATE</th>
      <th scope="col">Controle</th>
    </tr>
  </thead>
 


<?php 
foreach($rows as $user){?>
  <tr>
 <?php echo  "<td>".$user['user_id']."</td>";
  echo "<td>".$user['user_name']."</td>";
  echo "<td>".$user['user_email']."</td>";
  echo "<td>".$user['date']."</td>";
 echo "<td><a href='user.php?action=edit& userid=".$user['user_id']."' class='btn btn-primary'>EDIT</a></td>";
 echo "<td><a href='user.php?action=delete& userid=".$user['user_id']."' class='btn btn-danger'>DELETE</a></td>";

}?> 

    </tr>

</table>

<?php }
//////////////////////////////////////////////////////
elseif($action== "add"){
    ?>
    <div class="insert-form">
    <div class="container">
        <h1 class="text-center">ADD User</h1>
        <form class="add_form" action="?action=insert" method="POST" >
      
      <input type="text" class="form-control m-2"  name="name" required='required' autocompelete="off" placeholder="userName">
      <input type="email" class="form-control m-2" name="email" required='required' autocompelete="off" placeholder="userEmail">
      <input type="password" class="form-control m-2" name="password" required='required' autocompelete="off" placeholder="userPassword">
      
      
      
      <select class="form-control" name="ad_id">
  <option selected>choose Role</option>
  <option value="0">user</option>
  <option value="1">admin</option>
</select>

<input  class="btn btn-primary m-2" value="Submit" type="submit">

    </form>
    
    </div></div>
<?php 
 } 

/////////////////////////////////////////////////////

elseif($action== "insert"){

  if($_SERVER ['REQUEST_METHOD']== 'POST'){
   $name=$_POST['name'];
   $pass=$_POST['password'];
   $email=$_POST['email'];
   $select=$_POST['ad_id'];
   $hpass=sha1($pass);
   $check=checkitem("user_email","userss",$email);
   if($check>0){
       echo '<div class="alert alert-danger" role="alert">
       This User Exist.
     </div>';
   }
   else{
$stmt=$conn->prepare("INSERT INTO userss(user_name,user_email,user_pass,admin_id,date)

VALUES(:zname,:zemail,:zpass,:zid,now());

");
$stmt->execute(array('zname'=>$name,'zemail'=>$email,'zpass'=>$hpass,'zid'=>$select,));

$count=$stmt->rowCount();

if($count>0){  echo '<div class="alert alert-success" role="alert">
   User Added
 </div>';
header("location:user.php");
}

 else{
   echo '<div class="alert alert-danger" role="alert">
 This User Exist.
</div>';

 }

   }


  }
  
}


/////////////////////////////////////////////
elseif($action== "edit"){
  $userid="";
  if(isset($_GET['userid'])&&is_numeric($_GET['userid'])){
    $userid=intval($_GET['userid']);
  }
  else{
    echo '<div class="alert alert-danger text-center" role="alert">
  ERORR
 </div>';
  }
  $stmt=$conn->prepare(" SELECT *  FROM userss WHERE user_id=?  LIMIT 1");
  $stmt->execute(array($userid));
  $fetch=$stmt->fetch();
  $count=$stmt->rowCount();

if($count>0){ ?>
    <div class="insert-form">
  <div class="container">
      <h1 class="text-center">EDIT User</h1>
      <form class="add_form" action="?action=update" method="POST" >
      <input type="hidden" class="form-control m-2" name="user_id"  autocompelete="off" placeholder="userId" value="<?php echo $fetch['user_id'] ?>">
    
    <input type="text" class="form-control m-2"  name="name" required='required' autocompelete="off" placeholder="userName" value="<?php echo $fetch['user_name'] ?>">
    <input type="email" class="form-control m-2" name="email"  required='required' autocompelete="off" placeholder="userEmail" value="<?php echo $fetch['user_email'] ?>">
    
    <input type="hidden" class="form-control m-2" name="old_pass"  autocompelete="off" placeholder="userPassword" value="<?php echo $fetch['user_pass'] ?>">
    <input type="password" class="form-control m-2" name="new_password"  autocompelete="off" placeholder="userPassword" ?>
    
    
    <select class="form-control" name="ad_id">
      <?php foreach($adminarray as $item){?>
        <option value="<?php echo $item?>" 
        <?php if($item==$fetch['admin_id']){echo "selected";}
        else{ echo " ";} ?>  ><?php if($item==1){echo "Admin";}
        else{echo "User";}?></option>

    <?php  }?>


</select>

<input  class="btn btn-primary m-2" value="Submit" type="submit">

  </form>
  
  </div></div>
  <?php }
  else{
   echo '<div class="alert alert-danger" role="alert">
 This User Not found.
</div>';}
  }


///////////////////////////////////////////////////////////

elseif($action== "update"){
  echo "<h2 class='text-center'>Update User </h2>";
  echo "<div class='container'>";

  if($_SERVER ['REQUEST_METHOD']== 'POST'){
    $id=$_POST['user_id'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $select=$_POST['ad_id'];

    $pass='';
    if(empty($_POST['new_password'])){
      $pass=$_POST['old_pass'];
    }else{
$pass=sha1($_POST['new_password']);

$stmt=$conn->prepare(" UPDATE userss SET user_name=?,user_email=?,user_pass=?,admin_id=?
WHERE user_id=?");
  $stmt->execute(array($name,$email,$pass,$select,$id));
  $count=$stmt->rowCount();
if($count>0){echo '<div class="alert alert-success text-center" role="alert">
 User IS UPDATED
</div>';
header("location:user.php");
}else{echo '<div class="alert alert-danger text-center" role="alert">
  User IS   NOT UPDATED
 </div>';}

}
if($pass=" "){
  $pass=$_POST['old_pass'];
  $stmt=$conn->prepare(" UPDATE userss SET user_name=?,user_email=?,user_pass=?,admin_id=?
WHERE user_id=?");
  $stmt->execute(array($name,$email,$pass,$select,$id));
  $count=$stmt->rowCount();
if($count=1){echo '<div class="alert alert-success text-center" role="alert">
 User IS UPDATED
</div>';
header("location:user.php");
}else{echo '<div class="alert alert-danger text-center" role="alert">
  User IS   NOT UPDATED
 </div>';}

}

}else{
  $pass=$_POST["new_pass"];
  $stmt=$conn->prepare(" UPDATE userss SET user_name=?,user_email=?,user_pass=?,admin_id=?
WHERE user_id=?");
  $stmt->execute(array($name,$email,$pass,$select,$id));
  $count=$stmt->rowCount();
if($count=1){echo '<div class="alert alert-success text-center" role="alert">
 User IS UPDATED
</div>';
header("location:user.php");
}else{echo '<div class="alert alert-danger text-center" role="alert">
  User IS   NOT UPDATED
 </div>';}

}
 


echo "</div>";
}

//////////////////////////////////////////////////////////

elseif($action== "approve"){
  echo "<h2 class='text-center'>welcome n approve page </h2>";
 

 
  }




///////////////////////////////////////////////////////////
elseif($action== "delete"){
   echo "<h2 class='text-center'>Delete User </h2>";
  echo "<div class='container'>";
  
  $userid="";
  if(isset($_GET['userid'])&&is_numeric($_GET['userid'])){
    $userid=intval($_GET['userid']);
  }
  else{
    echo '<div class="alert alert-danger text-center" role="alert">
  ERORR
 </div>';
  }
  $stmt=$conn->prepare(" SELECT * FROM userss WHERE user_id=?");
  $stmt->execute(array($userid));
  $count=$stmt->rowCount();
  if($count>0){
    $stmt=$conn->prepare(" DELETE FROM userss WHERE user_id=:zuser");
    $stmt->bindParam(":zuser",$userid);
   $stmt->execute();
    echo '<div class="alert alert-success text-center" role="alert">User Deleted</div>';
    header("location:user.php");
  }
  else{echo '<div class="alert alert-danger text-center" role="alert">
   this is user not found
   </div>';}

  echo "</div>";
  }





  include "include/temp/Footer.php";
}
else{
  header('location:index.php');
  exit();
}

  
