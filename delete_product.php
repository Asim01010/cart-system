<?php
session_start();

if(isset($_POST['id'])){
    $id = $_POST['id'];

    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]); // sirf ye product remove
        echo "deleted";
    } else {
        echo "not_found";
    }
}
?>