<?php 

function lang($phrase){

static $lang = array(

    'message' => 'welcome',
    'admin'=>'adminasrator',
    
);

return $lang[$phrase];

}



?>