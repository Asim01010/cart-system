<?php 
session_start();
if(isset($_SESSION['cart']))
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar with Side Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Link</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Cart</a>
                    </li>
                </ul>
                <form class="d-flex gap-2" role="search">
                    <button id="side_cart" class="btn btn-success position-relative" type="button">
                        🛒 Cart
                        <span id="cart-count"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            0
                        </span>
                    </button>

                    <!-- <button id="side_cart" class="btn btn-success" type="button">Side_Cart</button> -->
                </form>
            </div>
        </div>
    </nav>

    <div id="cart_panel" class="side_cart  bg-secondary-subtle h-100 position-fixed top-0 z-1 end-0"
        style="transform: translateX(100%); transition:all 0.3s; width: 400px;">
        <div class="d-flex p-4 justify-content-between">
            <i class="bi bi-x-lg fs-5" id="close_cart" style="cursor: pointer;"></i>
            <i class="bi bi-recycle fs-4" id="clear_cart" style="cursor: pointer;"></i>
            <p class="fs-5">Add to Cart</p>
        </div>

        <!-- here the items come from the cart -->
        <div class="cart_load d-flex flex-column gap-3 w-100" style="overflow-y: auto; height: 500px;"></div>

        <div class="position-absolute bottom-0 w-100 d-flex flex-column gap-2 p-3">
            <div class="d-flex justify-content-between">
                <div id="cart-summary" class="ms-auto fw-bold"></div>
            </div>
            <button class="btn btn-outline-secondary p-2 rounded-2 bg-secondary-subtle">Checkout </button>
            <button class="btn btn-outline-danger  p-2 rounded-2 bg-secondary-subtle">View Items</button>
        </div>
    </div>

    <!-- jQuery + Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(function() {
        // ✅ Side cart open/close
        $('#side_cart').on('click', function() {
            $('#cart_panel').css('transform', 'translateX(0)');
        });
        $('#close_cart').on('click', function() {
            $('#cart_panel').css('transform', 'translateX(100%)');
        });

        // ✅ Add-to-cart
        $(document).on('click', '.cart_btn', function(e) {
            e.preventDefault();
            var $btn = $(this);
            $.post('cart_action.php', {
                id: $btn.data('id'),
                name: $btn.data('name'),
                price: $btn.data('price'),
                image: $btn.data('image')
            }).done(function() {
                loadCart(); // ✅ only one call
            });
        });

        // ✅ Load cart
        function loadCart() {
            $.get('fetch_cart.php', function(html) {
                $('.cart_load').html(html);
                updateCartSummary(); // ✅ update once here
            });
        }

        // ✅ Update summary + badge
        function updateCartSummary() {
            $.getJSON('cart_summary.php', function(res) {
                var items = parseInt(res.items) || 0;
                var subtotal = parseFloat(res.subtotal) || 0;

                $('#cart-summary').html(`🛒 Items: ${items} | 💵 Subtotal: $${subtotal.toFixed(2)}`);

                if (items > 0) {
                    $('#cart-count').text(items).show();
                } else {
                    $('#cart-count').hide();
                }
            });
        }

        // ✅ Clear cart
        $(document).on('click', '#clear_cart', function(e) {
            e.preventDefault();
            $.get('clear_cart.php', function() {
                loadCart();
            });
        });

        // ✅ Delete item
        $(document).on('click', '.bi-trash', function(e) {
            e.preventDefault();
            $.post('delete_product.php', {
                id: $(this).data('id')
            }, function() {
                loadCart();
            });
        });

        // ✅ Quantity plus
        $(document).on('click', '.bi-plus-lg', function(e) {
            e.preventDefault();
            $.post('update_quantity.php', {
                id: $(this).data('id'),
                action: 'plus'
            }, function() {
                loadCart();
            });
        });

        // ✅ Quantity minus
        $(document).on('click', '.bi-dash', function(e) {
            e.preventDefault();
            $.post('update_quantity.php', {
                id: $(this).data('id'),
                action: 'minus'
            }, function() {
                loadCart();
            });
        });

        // ✅ Initial load
        loadCart();
    });
    </script>



</body>

</html>