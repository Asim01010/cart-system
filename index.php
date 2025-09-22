<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include './bootstrap.php' ?>
    <title>Document</title>
</head>

<body>
    <?php include './navbar.php'?>


    <div class="container my-4">
        <div class="row g-4">
            <!-- g-4 = gap between cards -->
            <!-- Card 1 -->
            <?php
                include './config.php';
                
                $fetch = "SELECT * FROM products";

                $result = mysqli_query($con,$fetch);

                while($row = mysqli_fetch_assoc($result)){?>
            <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">


                <div class="card" style="height: 600px;">
                    <img src="images/<?php echo $row['image']?>" width="250px" height="60%" class="card-img-top"
                        alt="Product 1">
                    <div class="card-body">
                        <h5 class="card-title d-flex justify-content-between">
                            <span><?php echo $row['name']?></span>
                        </h5>
                        <p class="card-text"><?php echo $row['description'] ?></p>
                        <p class="fw-bold text-primary">Price: $<?php echo $row['price']?></p>
                    </div>

                    <div class="card-body">
                        <a href="#" class="cart_btn btn btn-sm btn-success" data-id="<?= $row['id']?>"
                            data-name="<?= $row['name']?>" data-price="<?= $row['price']?>"
                            data-image="<?= $row['image']?>">Add to
                            Cart</a>
                        <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
            <?php }
                ?>
        </div>
    </div>
    <script src="cart.js"></script>
    <script>
    // $(document).ready(function() {
    //     $('.cart_btn').click(function(e) {
    //         e.preventDefault();
    //         let product_id = $(this).data("id");
    //         let product_name = $(this).data("name");
    //         let product_price = $(this).data("price");
    //         let product_image = $(this).data("image");

    //         // console.log(product_id, product_name, product_price, product_image);

    //         $.ajax({
    //             url: './cart_action.php',
    //             type: 'POST',
    //             data: {
    //                 id: product_id,
    //                 name: product_name,
    //                 price: product_price,
    //                 image: product_image
    //             },
    //             success: function(resp) {
    //                 loadcart();
    //             }
    //         })

    //     })
    //     loadcart();

    // });
    </script>
</body>

</html>