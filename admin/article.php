<?php 
session_start();
$title="Articles";
$nonavbar="";
if(isset($_SESSION['USERNAME'])){
include "init.php";



// تحديد مسار المجلد الذي يحتوي على الصور
$folder = 'C:\xampp\htdocs\متجر الكتروني\admin\upload/';

// قراءة الملفات داخل المجلد
$files = scandir($folder);

// المرور عبر جميع الملفات
foreach ($files as $file) {
    // التأكد من أن الملف ليس '.' أو '..'
    if ($file != '.' && $file != '..') {
        // الحصول على امتداد الملف
        $ext = pathinfo($file, PATHINFO_EXTENSION);

        // التحقق من أن الامتداد هو صورة
        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'bmp'])) {
            // عرض الصورة باستخدام وسم <img>
            echo "<img src='$folder$file' alt='$file' style='width: 200px; margin: 10px;'>";
        }
    }
}




$url='article.php';
$action='';
if(isset($_GET['action'])){
   $action=$_GET['action'];
}else{
    $action='mange';
}

if($action=="mange"){
  $stmt=$conn->prepare(" SELECT * FROM articles ORDER BY art_id DESC ");
    $stmt->execute();
    $rows= $stmt->fetchAll();
    ?>
  
   <div class="container">
    <di class="card text-center">
    <div class="card-header">
      Featured
    </div>
    <div class="card-body">
      <h5 class="card-title">ALL DEPARTMENTS</h5>
      <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
      <a href="article.php?action=add" class="btn btn-primary">Add Article</a>
    
    </div>
    <div class="card-footer text-body-secondary">
      2 days ago
    </div>
  

  <!-- On tables -->
  <table class="table table-striped">
    <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Title</th>
        <th scope="col">Content</th>
        <th scope="col">image</th>
        <th scope="col">Auther</th>
        <th scope="col">Department</th>
       
      </tr>
    </thead>
   
  
  
  <?php 
  foreach($rows as $row){?>
    <tr>
   <?php echo  "<td>".$row['art_id']."</td>";
    echo "<td>".$row['art_title']."</td>";
    echo "<td>".$row['art_content']."</td>";
    echo "<td>".$row['art_image']."</td>";
    echo "<td>".$row['us_id']."</td>";
    echo "<td>".$row['de_id']."</td>";
  
   echo '<img src="'.$row['art_image'].'" class="card-img-top" >'; 

 
   echo "<td><a href='article.php?action=edit& depid=".$row['art_id']."' class='btn btn-primary'>EDIT</a></td>";
   echo "<td><a href='article.php?action=delete& depid=".$row['art_id']."' class='btn btn-danger'>DELETE</a></td>";
  
  }?>
  
      </tr>
  
  </table>

  
  <div class="container">
    <div class="row">
  <?php 
$stmt=$conn->prepare(" SELECT * FROM articles ORDER BY art_id DESC ");
$stmt->execute();
$rows= $stmt->fetchAll();

  foreach($rows as $row){?>
  <div class="card" style="width: 18rem;">
    
  
  <?php echo '<img src="'.$row['art_image'].'" class="card-img-top" >'; ?>

  <div class="card-body">
    <h5 class="card-title"><?php  echo $row['art_title']?></h5>
    <p class="card-text"><?php  echo $row['art_content']?></p>
    <div><p><?php echo $row['us_id']?>user i d=</p> 
    <p><?php  echo $row['de_id']?>department i d=</p></div>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>

<?php }?>
  </div> </div>



  <?php }


//////////////////////////////////////////////////////////////////
elseif($action== "add"){?>
<div class="container">
    <form action="?action=insert" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
    <label for="exampleFormControlInput1" class="form-label">Title</label>
    <input type="text" class="form-control" name="title" placeholder="titleOfArticle">
  </div>
 
  <div class="input-group mb-3">
  <input type="file" class="form-control" name="photo">
  <label class="input-group-text" for="inputGroupFile02">ArticlePhoto</label>
</div>

 <div class="mb-3">
    <label for="exampleFormControlTextarea1" class="form-label">Content</label>
    <textarea class="form-control" name="content" rows="3"></textarea>
  </div>

  

<select class="form-select" aria-label="Default select example" name="departments">
  <option selected>Departments</option>
  <?php
  $stmt=$conn->prepare(" SELECT * FROM department");
  $stmt->execute();
  $departments=$stmt->fetchAll();
  foreach( $departments as $department){
echo"<option value='".$department['dep_id']."'>".$department['dep_name']."</option>";
  }
  ?>
 </select>

 <select class="form-select" aria-label="Default select example" name="auther">
  <option selected>Auther</option>
  <?php
  $stmt=$conn->prepare(" SELECT * FROM userss");
  $stmt->execute();
  $results=$stmt->fetchAll();
  foreach( $results as $result){
echo"<option value='".$result['user_id']."'>".$result['user_name']."</option>";
  }
  

?>
</select>
<input  class="btn btn-primary m-2" value="Submit" type="submit">
 </form>
  </div>
<?php }
/////////////////////////////////////////////////////////////
elseif($action == "insert"){
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $title = $_POST['title'];
      $content = $_POST['content'];
      $departmentid = $_POST['departments'];
      $autherid = $_POST['auther'];
      
      



      // التحقق من وجود صورة
      if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
          // تحديد المتغيرات
          $fileTmpPath = $_FILES['photo']['tmp_name'];
          $fileName = $_FILES['photo']['name'];
          $fileSize = $_FILES['photo']['size'];
          $fileType = $_FILES['photo']['type'];

          // تحديد امتداد الملف
          $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

          // قائمة أنواع الملفات المسموح بها
          $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

          // التحقق من نوع الملف
          if (in_array($fileExtension, $allowedTypes)) {
              // التحقق من حجم الملف
              if ($fileSize < 2 * 1024 * 1024) {
                  // تحديد المجلد الذي سيتم تخزين الصورة فيه
                 
                  $uploadDir = 'C:\xampp\htdocs/متجر الكتروني/admin/upload/';

                  // إنشاء اسم جديد للملف لتجنب الكتابة على نفس الملف
                  $newFileName = uniqid() . '.' . $fileExtension;
                  $uploadFilePath = $uploadDir . $newFileName;

                  // محاولة نقل الصورة إلى المجلد المستهدف
                  if (move_uploaded_file($fileTmpPath, $uploadFilePath)) {
                      // قم بتخزين مسار الصورة في قاعدة البيانات
                      $stmt = $conn->prepare("INSERT INTO articles (art_title, art_content, art_image, us_id, de_id)
                                              VALUES (:ztitle, :zcontent, :zphoto, :zusid, :zdeid)");
                      $stmt->execute(array(
                          'ztitle' => $title,
                          'zcontent' => $content,
                          'zphoto' => $uploadFilePath, // تخزين مسار الصورة
                          'zusid' => $autherid,
                          'zdeid' => $departmentid
                      ));
                      $count = $stmt->rowCount();
                      
                      // رسالة نجاح
                      if ($count > 0) {
                          $message = '<div class="alert alert-success text-center" role="alert">
                                      Article Added Successfully
                                      </div>';
                          redirect($message, 2, $url);  // اعادة التوجيه
                      }
                  } else {
                      echo "حدث خطأ أثناء رفع الصورة.";
                  }
              } else {
                  echo "حجم الصورة كبير جداً. يجب أن يكون الحجم أقل من 2 ميجابايت.";
              }
          } else {
              echo "نوع الملف غير مدعوم. يجب أن تكون الصورة بصيغة JPG أو PNG أو GIF.";
          }
      } else {
          echo "لم يتم رفع الملف بشكل صحيح.";
      }
  } else {
      $message = '<div class="alert alert-danger text-center" role="alert">
      You can\'t browse this page directly.
      </div>';
      redirect($message, 2, 'back');
  }
}
///////////////////////////////////////////////////////////////////////////////
elseif($action== "edit"){
    echo "welcome in edit page";
}
elseif($action== "update"){
    echo "welcome in wpdate page";

}elseif($action== "delete"){
    echo "welcome in delete page";
}




include "include/temp/Footer.php";
}
else{
  header('location:index.php');
  exit();
}
  
////////////////////////////////////////////////////////////////

