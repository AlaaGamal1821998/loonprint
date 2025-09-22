<?php 
if (!function_exists('titelf')) {
    function titelf() {
        global $title;
        echo isset($title) ? $title : "default";
    }
}

if (!function_exists('checkitem')) {
    function checkitem($select, $tablename, $VALUE) {
        global $conn;
        $stmt = $conn->prepare("SELECT $select FROM $tablename WHERE $select=?");
        $stmt->execute([$VALUE]);
        return $stmt->rowCount();
    }
}

if (!function_exists('redirect')) {
    function redirect($message, $time = 5, $url = null) {
        if ($url === null) {
            $url = 'index.php';
        } elseif ($url === 'back') {
            $url = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : 'index.php';
        }

        echo $message;
        header("refresh:$time;url=$url");
        exit();
    }
}