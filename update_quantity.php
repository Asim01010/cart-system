<?php
session_start();
if(isset($_POST['id']) && isset($_POST['action'])){
 
$id = $_POST['id'];
$action = $_POST['action'];

if(isset($_SESSION['cart'][$id])){
    if($action == 'plus'){
        $_SESSION['cart'][$id]['qty']++;
    }elseif($action == 'minus'){
        if($_SESSION['cart'][$id]['qty'] > 1){
            $_SESSION['cart'][$id]['qty']--;
        }
    }
}
}
// cart ko dobara load karna (same fetch_cart.php wali logic)
include "fetch_cart.php";
?>