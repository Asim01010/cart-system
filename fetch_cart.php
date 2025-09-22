<?php
session_start();

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){

foreach($_SESSION['cart'] as $products){

   // safe defaults
    $qty   = isset($products['qty'])   ? (int)$products['qty']   : 1;
    $price = isset($products['price']) ? (float)$products['price'] : 0;
    $image = isset($products['image']) ? $products['image'] : 'placeholder.png';
    $name  = isset($products['name'])  ? $products['name'] : 'Unknown';
    
   
    // ab $qty, $price, $total, $image, $name safe hain — inko HTML me use karo





    // items ka loop chalay ga cart mai jo product hen unka
     $total = $products['qty'] * $products['price']; // qty × price
    ?>
<div class="d-flex  w-100">
    <div><img src="./images/<?= $products['image']?>" width="100px" height="100px" class="object-fit-contain"
            alt="<?= $products['name'] ?>">
    </div>
    <div class="d-flex flex-column justify-content-between w-100">
        <p class="p-0 m-0 d-flex justify-content-between"><span><?= $products['name']?></span><span><i
                    class="bi bi-trash fs-4" style="cursor: pointer;" data-id="<?= $products['id']?>"></i></span></p>
        <!-- <p class="p-0 m-0">description</p> -->
        <p class="p-0 m-0"><?= $products['price']?></p>
        <div class="d-flex justify-content-between gap-5">
            <div class="d-flex gap-1 ">
                <i class="bi bi-plus-lg rounded-5  bg-danger-subtle p-0 m-0 text-center"
                    style="height: 25px; width: 25px;cursor: pointer;" data-id="<?= $products['id']?>"></i>
                <p class="rounded-2 bg-white text-center p-0 m-0" style="height: 25px; width: 25px;">
                    <?= $qty?></p>
                <i class="bi bi-dash rounded-5  bg-danger-subtle p-0 m-0 text-center"
                    style="height: 25px; width: 25px; cursor: pointer;" data-id="<?= $products['id']?>"></i>
            </div>
            <div class="d-flex">
                <p class="p-0 m-0">Total Price:</p>

                <p class="p-0 m-0">$<?= $total ?></p>

            </div>
        </div>
    </div>
</div>
<?php
    
}

}else{
echo "<p class='text-center w-100 fs-5'>Cart is empty!</p>";
}

?>