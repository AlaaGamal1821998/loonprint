<?php 
session_start();
// تحقق من صلاحيات الأدمن
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
include "init.php";
$title="Department";
$url='department.php';
$action='';
if(isset($_GET['action'])){
   $action=$_GET['action'];
}else{
    $action='mange';
}
if($action=="mange"){
    $stmt=$conn->prepare(" SELECT * FROM department ORDER BY dep_id DESC ");
    $stmt->execute();
    $rows= $stmt->fetchAll();
?>
  
   <div class="container">
    <di class="card text-center">
    <div class="card-header">
      <a href="dashboard.php" class="btn btn-sm btn-outline-secondary me-2" title="رجوع للوحة التحكم">
    <i class="bi bi-arrow-right"></i>
  </a>
     كل الاقسام
    </div>
    <div class="card-body">
      <h5 class="card-title">الاقسام</h5>
     
      <a href="department.php?action=add" class="btn btn-primary">اضافة قسم</a>
    
    </div>
  
  
  <!-- On tables -->
  <table class="table table-striped">
    <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">الاسم</th>
        <th scope="col">الوصف</th>
        <th scope="col">تعليق</th>
       
      </tr>
    </thead>
   
  
  
  <?php 
  foreach($rows as $row){?>
    <tr>
   <?php echo  "<td>".$row['dep_id']."</td>";
    echo "<td>".$row['dep_name']."</td>";
    echo "<td>".$row['dep_desc']."</td>";
    echo "<td>".$row['all_comment']."</td>";
   echo "<td><a href='department.php?action=edit& depid=".$row['dep_id']."' class='btn btn-primary'>EDIT</a></td>";
   echo "<td><a href='department.php?action=delete& depid=".$row['dep_id']."' class='btn btn-danger'>DELETE</a></td>";
  
  }?> 
  
      </tr>
  
  </table>
  
  <?php }

/////////////////////////////////////////////////////////////////
elseif($action== "add"){?>
 <div class="container">
    <h2 class="text-center">
       اضافة قسم جديد
    </h2>
    <form class="add_form" action="?action=insert" method="POST" >
    <div class="mb-3">
    <label for="exampleFormControlInput1" class="form-label">الاسم/label>
    <input type="text" class="form-control" name="namedep" placeholder="DepartmentName">
  </div>
  <div class="mb-3">
    <label for="exampleFormControlTextarea1" class="form-label">الوصف</label>
    <textarea class="form-control" name="descdep" rows="3"></textarea>
  </div>  
  <select class="form-select" aria-label="Default select example" name="allcomment">
 
  <option value="1">Allow</option>
  <option value="0">Not Allow</option>
 </select> 

 <input  class="btn btn-primary m-2" value="Submit" type="submit"></form>
</div>
<?php }


////////////////////////////////////////////////////////
elseif($action== "insert"){
    if($_SERVER ['REQUEST_METHOD']== 'POST'){
         $name=$_POST['namedep'];
         $desc=$_POST['descdep'];
         $comment=$_POST['allcomment'];
       
       $stmt=$conn->prepare("INSERT INTO department(dep_name,dep_desc,all_comment)
      
      VALUES(:zname,:zdesc,:zcomment);
      
      ");
      $stmt->execute(array('zname'=>$name,'zdesc'=>$desc,'zcomment'=>$comment));
      
      $count=$stmt->rowCount();

      
      $message= '<div class="alert alert-success text-center" role="alert">
     Department Added
     </div>';
     redirect($message,2, $url);
      }else{
          
      $message= '<div class="alert alert-danger text-center" role="alert">
      you cant browse this page
     </div>';
     redirect($message,2,'back');
        }
        
      }
////////////////////////////////////////////////////////////////////////////
elseif($action== "edit"){
$depid=" ";
if(isset($_GET['depid'])&&is_numeric($_GET['depid'])){
    $depid=intval($_GET['depid']);
  }
  else{
    echo '<div class="alert alert-danger text-center" role="alert">
  ERORR
 </div>';
  }

$stmt=$conn->prepare("SELECT * FROM department WHERE dep_id=?");
$stmt->execute(array($depid));
$row=$stmt->fetch();
$count=$stmt->rowCount();
if($count>0){

?>
    <div class="container">
       <h2 class="text-center">
         Edit Department
       </h2>
       <form class="add_form" action="?action=update" method="POST" >
       <div class="mb-3">
       <input type="hidden" class="form-control" name="iddep" value="<?php echo $depid ?>">
       <label for="exampleFormControlInput1" class="form-label">Name</label>
       <input type="text" class="form-control" name="namedep" value="<?php echo $row['dep_name'] ?>">
     </div>
     <div class="mb-3">
       <label for="exampleFormControlTextarea1" class="form-label">Description of Department</label>
       <textarea class="form-control" name="descdep" rows="3"><?php echo $row['dep_desc'] ?></textarea>
     </div>  
     <select class="form-select" aria-label="Default select example" name="all_comment">
    
     <option value="1">Allow</option>
     <option value="0">Not Allow</option>
    </select> 
   
    <input  class="btn btn-primary m-2" value="Submit" type="submit"></form>
   </div>
   <?php }else{
$message= '<div class="alert alert-danger text-center" role="alert">
This User Not Found
</div>';
redirect($message,2,'back');

 
}

}
///////////////////////////////////////////////////////////////////////
elseif($action== "update"){
    echo "<h2 class='text-center'>Update User </h2>";
    echo "<div class='container'>";
  
    if($_SERVER ['REQUEST_METHOD']== 'POST'){
      $id=$_POST['iddep'];
      $name=$_POST['namedep'];
      $desc=$_POST['descdep'];
      $comment=$_POST['all_comment'];
  $stmt=$conn->prepare(" UPDATE department SET dep_name=?,dep_desc=?,all_comment=? WHERE dep_id=?");
    $stmt->execute(array($name,$desc,$comment,$id));
    $count=$stmt->rowCount();
  if($count>0){
    
    $message= '<div class="alert alert-success text-center" role="alert">
User IS UPDATED
</div>';

redirect($message,2, $url);
   }else{
   
    $message= '<div class="alert alert-success text-center" role="alert">
    User IS   NOT UPDATED
    </div>';
    redirect($message,2,$url);
       }
    }}
///////////////////////////////////////////////////////////////////////////
elseif($action== "delete"){
  $depid=" ";
if(isset($_GET['depid'])&&is_numeric($_GET['depid'])){
    $depid=intval($_GET['depid']);
  }
  else{
    echo '<div class="alert alert-danger text-center" role="alert">
  ERORR
 </div>';
  }
$stmt=$conn->prepare("SELECT * FROM department WHERE dep_id=?");
$stmt->execute(array($depid));
$count=$stmt->rowCount();

if($count>0){
  $stmt=$conn->prepare(" DELETE FROM department WHERE dep_id=:zdepart");
  $stmt->bindParam(":zdepart",$depid);
 $stmt->execute();
 $message= '<div class="alert alert-success text-center" role="alert">
 Department is Deleted
 </div>';
 redirect($message,2,$url);
 
}else{
$message= '<div class="alert alert-success text-center" role="alert">
Department not found
</div>';
redirect($message,2,$url);}
}
/////////////////////////////////////////////////////////////////


include "include/temp/Footer.php";
//}
//else{
  //header('location:index.php');
  //exit();
//}


  
////////////////////////////////////////////////////////////////


