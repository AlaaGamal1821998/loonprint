<?php 
session_start();
// تحقق من صلاحيات الأدمن
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
$title="Department";
include "init.php";
$nonavbar="";
$url='product.php';
$action='';
if(isset($_GET['action'])){
   $action=$_GET['action'];
}else{
    $action='mange';
}


if($action=="mange"){
    $stmt=$conn->prepare(" SELECT * FROM prouducts ORDER BY pro_id DESC ");
    $stmt->execute();
    $rows= $stmt->fetchAll();
  
    ?>
  
   <div class="container">
    <di class="card text-center">
    <div class="card-header">
     
    </div>
    <div class="card-body">
      <h5 class="card-title">كل المنتجات<a href="dashboard.php" class="btn btn-sm btn-outline-secondary me-2" title="رجوع للوحة التحكم">
    <i class="bi bi-arrow-right"></i>
  </a></h5>
      
      <a href="product.php?action=add" class="btn btn-primary">اضافة منتج</a>
    
    </div>
    
  
  <!-- On tables -->
  <table class="table table-striped">
    <thead>
      <tr>
      <th scope="col">Id</th>
        <th scope="col">الصورة</th>
        <th scope="col">الاسم</th>
        <th scope="col">الوصف</th>
        <th scope="col">السعر</th>
        <th scope="col">التوفر</th>
        <th scope="col">القسم</th>
       
      </tr>
    </thead>
   
  <style>
.img{
width: 50px;
height: 50px;
}
</style>
  
  <?php 
  foreach($rows as $row){?>
    <tr>
    <?php 
    echo "<td>".$row['pro_id']."</td>";
    echo "<td><img src='http://localhost/commerce/admin/uploads/images/".$row['pro_img']."' class='img'></td>";
    echo "<td>".$row['pro_name']."</td>";
    echo "<td>".$row['pro_desc']."</td>";
    echo "<td>".$row['pro_price']."</td>";
    echo "<td>".$row['pro_unv']."</td>";
    echo "<td>".$row['pro_section']."</td>";
   echo "<td><a href='product.php?action=edit&proid=".$row['pro_id']."' class='btn btn-primary'>EDIT</a></td>";
   echo "<td><a href='product.php?action=delete&proid=".$row['pro_id']."' class='btn btn-danger'>DELETE</a></td>";
  }?> 
  </tr>
</table>
  
<?php }

/////////////////////////////////////////////////////////////////
elseif($action== "add"){?>
 
<div class="container m-2 mx-auto">
<form class="proadd" method="POST" action="?action=insert" enctype="multipart/form-data">
  <h3 class="text-center">add products</h3>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product image</label>
  <input type="file" class="form-control" id="exampleFormControlInput1" placeholder="productimage" name="pro_img">
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product Name</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="nameproduct" name="pro_name">
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product price</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="productprice" name="pro_price">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">product Description</label>
  <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="pro_desc"></textarea>
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product avaliable</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="productavaliable" name="pro_unv">
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product size</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="productavaliable" name="pro_size">
</div>


<select class="form-select" aria-label="Default select example" name="pro_section">
  <option selected>product sections</option>
  <?php
  $stmt=$conn->prepare(" SELECT * FROM department");
  $stmt->execute();
  $results=$stmt->fetchAll();
  foreach( $results as $result){
echo"<option value='".$result['dep_name']."'>".$result['dep_name']."</option>";
  }
  ?>
</select>

<div class="d-grid gap-6 col-6 mx-auto">
<input  class="btn btn-primary m-2" value="Submit" type="submit" name="proadded">
 
</div>

</form>
</div>



<?php }


////////////////////////////////////////////////////////
elseif($action== "insert"){
    if($_SERVER ['REQUEST_METHOD']== 'POST'){
         $proname=$_POST['pro_name'];
         $prodesc=$_POST['pro_desc'];
         $proprice=$_POST['pro_price'];
         $prounv=$_POST['pro_unv'];
         $prosize=$_POST['pro_size'];
         $prosection=$_POST['pro_section'];
         $proadd=$_POST['proadded'];
         ////////image
         $imagename = $_FILES['pro_img']['name'];
         $imagetemp = $_FILES['pro_img']['tmp_name'];
      if(isset($proadd)){
if(empty($proname) || empty($prodesc)||empty($proprice) ||empty($prounv) ||empty($prosize) ||empty($prosection)){
echo '<div class="alert alert-success text-center" role="alert">
     fill all section
     </div>';
}else{
$proimg=rand(0,5000)." ".$imagename;
move_uploaded_file($imagetemp,"C:/xampp/htdocs/commerce/admin/uploads/images/".$proimg );
}
      }
     $stmt=$conn->prepare("INSERT INTO prouducts(pro_name,pro_desc,pro_price,pro_unv,pro_size,pro_section,pro_img)
      VALUES(:pname,:pdesc,:pprice,:punv,:psize,:psection,:pimge);
      
      ");
      $stmt->execute(array('pname'=>$proname,'pdesc'=>$prodesc,'pprice'=>$proprice,'punv'=>$prounv,'psize'=>$prosize,'psection'=>$prosection,'pimge'=>$proimg,));
     $count=$stmt->rowCount();
     $message= '<div class="alert alert-success text-center" role="alert">
     product Added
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
$proid=" ";
if(isset($_GET['proid'])&&is_numeric($_GET['proid'])){
    $proid=intval($_GET['proid']);
  }
  else{
    echo '<div class="alert alert-danger text-center" role="alert">
  ERORR
 </div>';
  }
$stmt=$conn->prepare("SELECT * FROM prouducts WHERE pro_id=?");
$stmt->execute(array($proid));
$row=$stmt->fetch();
$count=$stmt->rowCount();
if($count>0){
?>
<div class="container m-2 mx-auto">
<form class="proadd" method="POST" action="?action=update" enctype="multipart/form-data">
  <h3 class="text-center">add products</h3>
  <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label"></label>
  <input type="hidden" class="form-control" name="proid" id="exampleFormControlInput1" value="<?php echo $proid ?>">
</div>
 
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product image</label>
  <label for="exampleFormControlInput1" class="form-label">(<?php echo $row['pro_img'] ?>)</label>
  <input type="file" class="form-control" id="exampleFormControlInput1" placeholder="productimage" name="pro_img" value="<?php echo $row['pro_img'] ?>">
  </div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product Name</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="nameproduct" name="pro_name" value="<?php echo $row['pro_name'] ?>">
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product price</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="productprice" name="pro_price" value="<?php echo $row['pro_price'] ?>">
</div>
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">product Description</label>
  <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="pro_desc"><?php echo $row['pro_desc'] ?></textarea>
</div>

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product avaliable</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="productavaliable" name="pro_unv" value="<?php echo $row['pro_unv'] ?>">
</div>
<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">product size</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="productsize" name="pro_size" value="<?php echo $row['pro_size'] ?>">
</div>
<select class="form-select" aria-label="Default select example" name="oldpro_section">
  <option selected type="hidden"><?php echo $row['pro_section']?>
</option>
  </select>
  <select class="form-select" aria-label="Default select example" name="newpro_section">
  <option selected>do you change secion</option>
  <?php
  $stmt=$conn->prepare(" SELECT * FROM department");
  $stmt->execute();
  $results=$stmt->fetchAll();
  foreach( $results as $result){
echo"<option value='".$result['dep_name']."'>".$result['dep_name']."</option>";
  }
  ?>
</option>
  </select>
<div class="d-grid gap-6 col-6 mx-auto">
<input  class="btn btn-primary m-2" value="Submit" type="submit" name="proadded">
 </div>
</form>
</div>
<?php
}else{
  $message= '<div class="alert alert-danger text-center" role="alert">
  This product Not Found
  </div>';
  redirect($message,2,'back');

}
}

///////////////////////////////////////////////////////////////////////
elseif($action== "update"){
    echo "<h2 class='text-center'>Update product</h2>";
    echo "<div class='container'>";
  
    if($_SERVER ['REQUEST_METHOD']== 'POST'){
         $proid=$_POST['proid'];
         $proname=$_POST['pro_name'];
         $prodesc=$_POST['pro_desc'];
         $proprice=$_POST['pro_price'];
         $prounv=$_POST['pro_unv'];
         $prosize=$_POST['pro_size'];
         $proadd=$_POST['proadded'];
         ////////image
         $imagename = $_FILES['pro_img']['name'];
         $imagetemp = $_FILES['pro_img']['tmp_name'];
  
         $mprosection='';
    if(empty($_POST['newpro_section'])){
      $mprosection=$_POST['oldpro_section'];
    }else{
      $mprosection=$_POST['newpro_section'];}


    $stmt=$conn->prepare(" UPDATE prouducts SET pro_name=?,pro_desc=?,pro_price=?,pro_unv=?,pro_section=?,pro_size=? WHERE pro_id=?");
    $stmt->execute(array($proname,$prodesc,$proprice,$prounv,$mprosection,$prosize,$proid));
    $count=$stmt->rowCount();
  if($count>0){
    
    $message= '<div class="alert alert-success text-center" role="alert">
product IS UPDATED
</div>';

redirect($message,2, $url);
   }else{
   
    $message= '<div class="alert alert-success text-center" role="alert">
    product IS   NOT UPDATED
    </div>';
    redirect($message,2,$url);
       }
    }}
///////////////////////////////////////////////////////////////////////////
elseif($action== "delete"){
  $proid=" ";
if(isset($_GET['proid'])&&is_numeric($_GET['proid'])){
    $proid=intval($_GET['proid']);
  }
  else{
    echo '<div class="alert alert-danger text-center" role="alert">
  ERORR
 </div>';
  }
  $stmt=$conn->prepare("SELECT * FROM prouducts WHERE pro_id=?");
  $stmt->execute(array($proid));
  $row=$stmt->fetch();
  $count=$stmt->rowCount();
  if($count>0){
  
  $stmt=$conn->prepare(" DELETE FROM prouducts WHERE pro_id=:zpriid");
  $stmt->bindParam(":zpriid",$proid);
 $stmt->execute();
 $message= '<div class="alert alert-success text-center" role="alert">
 product is Deleted
 </div>';
 redirect($message,2,$url);
 
}else{
$message= '<div class="alert alert-success text-center" role="alert">
product not found
</div>';
redirect($message,2,$url);}
}
/////////////////////////////////////////////////////////////////


include "include/temp/Footer.php";




  









