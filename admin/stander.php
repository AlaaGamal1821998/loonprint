<?php 
session_start();
$title="Home";
$nonavbar="";
if(isset($_SESSION['USERNAME'])){
include "init.php";


$action='';
if($_GET['action']){
   $action=$_GET['action'];
}else{
    $action='mange';
}

if($action=="mange"){
    echo "welcome in mange page";
}

elseif($action== "add"){
    echo "welcome in add page";
    
}
elseif($action== "insert"){
    echo "welcome in insert page";
}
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






  
















