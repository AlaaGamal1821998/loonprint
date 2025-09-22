<?php 
function titelf(){
    global $title;
    if (isset($title)){
        echo $title;
    }
    else{
        echo "default";
    }
}
function checkitem($select,$tablename,$VALUE){
global $conn;
$stmt=$conn->prepare("SELECT $select FROM $tablename WHERE $select=?");
$stmt->execute(array($VALUE));
$count=$stmt->rowCount();
return ($count);
}


     function redirect($message, $time = 5, $url = null) {
        if ($url === null) {
            $url = 'index.php';  // إذا لم يتم تحديد الرابط، يتم التوجيه إلى الصفحة الرئيسية
        } elseif ($url === 'back') {
            // العودة إلى الصفحة السابقة باستخدام HTTP_REFERER
            $url = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : 'index.php';
        }
        
        echo $message;  // عرض الرسالة للمستخدم
        header("refresh:$time;url=$url");  // الانتقال بعد وقت معين
        exit();  // إيقاف تنفيذ الشيفرة بعد التوجيه
     }