$(document).ready(function () {
  // Add to cart
  $(document).on("click", ".cart_btn", function (e) {
    e.preventDefault();
    let product_id = $(this).data("id");
    let product_name = $(this).data("name");
    let product_price = $(this).data("price");
    let product_image = $(this).data("image");

    $.ajax({
      url: "./cart_action.php",
      type: "POST",
      data: {
        id: product_id,
        name: product_name,
        price: product_price,
        image: product_image,
      },
      success: function (resp) {
        loadcart(); // refresh cart
      },
    });
  });

  // Load Cart
  function loadcart() {
    $.ajax({
      url: "./fetch_cart.php",
      type: "GET",
      success: function (resp) {
        $(".cart_load").html(resp);
        updateCartSummary();
      },
    });
  }

  // Cart Summary
  function updateCartSummary() {
    $.ajax({
      url: "cart_summary.php",
      type: "GET",
      dataType: "json",
      success: function (res) {
        $("#cart-summary").html(
          `🛒 Items: ${res.items} | 💵 Subtotal: $${res.subtotal}`
        );
      },
    });
  }

  // Initial load
  loadcart();
});
$(function () {
  // Delegated Add-to-cart handler (works for dynamically generated buttons)
  $(document).on("click", ".cart_btn", function (e) {
    e.preventDefault();
    var $btn = $(this);
    var product_id = $btn.data("id");
    var product_name = $btn.data("name");
    var product_price = $btn.data("price");
    var product_image = $btn.data("image");

    $.ajax({
      url: "cart_action.php",
      method: "POST",
      data: {
        id: product_id,
        name: product_name,
        price: product_price,
        image: product_image,
      },
      success: function (resp) {
        // Always try to refresh UI after add
        loadCart();
        updateCartSummary();
      },
      error: function (xhr, status, err) {
        console.error("Add to cart failed:", status, err, xhr.responseText);
        // still try to refresh (in case server added the item anyway)
        loadCart();
        updateCartSummary();
      },
    });
  });

  // Load cart HTML into side panel
  function loadCart() {
    $.ajax({
      url: "fetch_cart.php",
      method: "GET",
      dataType: "html",
      success: function (html) {
        $(".cart_load").html(html);
        // keep summary in sync
        updateCartSummary();
      },
      error: function (xhr, status, err) {
        console.error("fetch_cart.php error:", status, err, xhr.responseText);
      },
    });
  }

  // Update the small badge and the side-cart summary
  function updateCartSummary() {
    $.ajax({
      url: "cart_summary.php",
      method: "GET",
      dataType: "json",
      success: function (res) {
        var items = parseInt(res.items) || 0;
        var subtotal = parseFloat(res.subtotal) || 0;

        // side cart summary area
        $("#cart-summary").html(
          `🛒 Items: ${items} | 💵 Subtotal: $${subtotal.toFixed(2)}`
        );

        // navbar badge
        if (items > 0) {
          $("#cart-count").text(items).show();
        } else {
          $("#cart-count").hide();
        }
      },
      error: function (xhr, status, err) {
        console.error(
          "cart_summary.php error:",
          status,
          err,
          "response:",
          xhr.responseText
        );
      },
    });
  }

  // Clear cart (delegated)
  $(document).on("click", "#clear_cart", function (e) {
    e.preventDefault();
    $.get("clear_cart.php")
      .done(function () {
        loadCart();
        updateCartSummary();
      })
      .fail(function (xhr) {
        console.error(xhr.responseText);
      });
  });

  // Delete item
  $(document).on("click", ".bi-trash", function (e) {
    e.preventDefault();
    var id = $(this).data("id");
    $.post("delete_product.php", { id: id })
      .done(function () {
        loadCart();
        updateCartSummary();
      })
      .fail(function (xhr) {
        console.error(xhr.responseText);
      });
  });

  // Quantity plus
  $(document).on("click", ".bi-plus-lg", function (e) {
    e.preventDefault();
    var id = $(this).data("id");
    $.post("update_quantity.php", { id: id, action: "plus" })
      .done(function () {
        loadCart();
        updateCartSummary();
      })
      .fail(function (xhr) {
        console.error(xhr.responseText);
      });
  });

  // Quantity minus
  $(document).on("click", ".bi-dash", function (e) {
    e.preventDefault();
    var id = $(this).data("id");
    $.post("update_quantity.php", { id: id, action: "minus" })
      .done(function () {
        loadCart();
        updateCartSummary();
      })
      .fail(function (xhr) {
        console.error(xhr.responseText);
      });
  });

  // initial load on page ready
  loadCart();
  updateCartSummary();
});
