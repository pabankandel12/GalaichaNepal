<?php
session_start();
include('admin/config.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM product WHERE id = $product_id LIMIT 1";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 0) {
    echo "<h2 class='text-center mt-5'>Product Not Found</h2>";
    exit();
}
$product = mysqli_fetch_assoc($result);

$title = $product['title'] . " - Galaicha Nepal";
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $title; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      padding-top: 70px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .product-image {
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      max-height: 450px;
      object-fit: cover;
      width: 100%;
    }
    .badge-price {
      font-size: 1.8rem;
      color: #28a745;
      font-weight: 700;
    }
    .order-summary {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.05);
      height: fit-content;
    }
    .quantity-control {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .quantity-control button {
      width: 40px;
      height: 40px;
      font-size: 20px;
      border-radius: 8px;
    }
    .quantity-control input {
      width: 60px;
      text-align: center;
      font-size: 18px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php"><img src="images/logo1.png" alt="Logo" style="height:40px;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>

<div class="container my-5">
  <div class="row">
    <!-- Product Details -->
    <div class="col-lg-7 mb-4">
      <div class="card p-4">
        <img src="admin/images/<?php echo htmlspecialchars($product['image']); ?>" 
             alt="<?php echo htmlspecialchars($product['title']); ?>" 
             class="product-image mb-4" />
        <h2><?php echo htmlspecialchars($product['title']); ?></h2>
        <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['dis'])); ?></p>
        <h3 class="badge-price">Rs. <?php echo number_format($product['price'], 2); ?></h3>
        <p><strong>Color:</strong> <?php echo htmlspecialchars($product['color']); ?></p>
      </div>
    </div>

    <!-- Order Summary -->
    <div class="col-lg-5">
      <div class="order-summary">
        <h5 class="fw-bold">Order Summary</h5>
        <hr>

        <!-- Quantity Selector -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span>Quantity:</span>
          <div class="quantity-control">
            <button class="btn btn-outline-secondary" id="decreaseQty">-</button>
            <input type="text" id="quantity" value="1" readonly>
            <button class="btn btn-outline-secondary" id="increaseQty">+</button>
          </div>
        </div>

        <!-- Price Calculation -->
        <div class="d-flex justify-content-between mt-3">
          <span>Item Price</span>
          <span>Rs. <?php echo number_format($product['price'], 2); ?></span>
        </div>
        <div class="d-flex justify-content-between">
          <span>Delivery Fee</span>
          <span>Rs. 135.00</span>
        </div>
        <hr>
        <div class="d-flex justify-content-between fs-5 text-danger fw-bold">
          <span>Total:</span>
          <span id="totalPrice">Rs. <?php echo number_format($product['price'] + 135, 2); ?></span>
        </div>
        <small class="text-muted">All taxes included</small>

        <!-- Buttons -->
        <button class="btn btn-success btn-pay mt-4 w-100">
          <i class="fas fa-cart-plus"></i> Add to Cart
        </button>
        <a href="checkout.php?id=<?php echo $product['id']; ?>" class="btn btn-primary mt-3 w-100">
          <i class="fas fa-credit-card"></i> Proceed to Pay
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Recommendation Section -->
<div class="container my-5">
  <h4 class="fw-bold mb-4">Customers also bought</h4>
  <div class="row">
    <?php
      // Fetch most purchased products (excluding current one)
      $rec_sql = "
        SELECT p.*, COUNT(o.product_id) as purchase_count
        FROM p_order o
        JOIN product p ON o.product_id = p.id
        WHERE p.id != $product_id
        GROUP BY p.id
        ORDER BY purchase_count DESC
        LIMIT 4
      ";

      $rec_result = mysqli_query($conn, $rec_sql);

      if (mysqli_num_rows($rec_result) > 0) {
        while ($rec = mysqli_fetch_assoc($rec_result)) {
          echo '
            <div class="col-md-3 mb-4">
              <div class="card h-100 shadow-sm">
                <img src="admin/images/' . htmlspecialchars($rec['image']) . '" 
                     class="card-img-top" 
                     alt="' . htmlspecialchars($rec['title']) . '" 
                     style="height:200px; object-fit:cover;">
                <div class="card-body">
                  <h6 class="card-title">' . htmlspecialchars($rec['title']) . '</h6>
                  <p class="text-success fw-bold">Rs. ' . number_format($rec['price'], 2) . '</p>
                  <a href="single.php?id=' . $rec['id'] . '" class="btn btn-sm btn-outline-success">View</a>
                  <a href="checkout.php?id=' . $rec['id'] . '" class="btn btn-sm btn-primary">Buy Now</a>
                </div>
              </div>
            </div>
          ';
        }
      } else {
        echo "<p class='text-muted'>No recommendations available yet.</p>";
      }
    ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const price = <?php echo $product['price']; ?>;
  const deliveryFee = 135;
  let quantity = 1;

  const quantityInput = document.getElementById("quantity");
  const totalPriceEl = document.getElementById("totalPrice");

  function updateTotal() {
    const total = (price * quantity) + deliveryFee;
    totalPriceEl.textContent = "Rs. " + total.toFixed(2);
  }

  document.getElementById("increaseQty").addEventListener("click", () => {
    quantity++;
    quantityInput.value = quantity;
    updateTotal();
  });

  document.getElementById("decreaseQty").addEventListener("click", () => {
    if (quantity > 1) {
      quantity--;
      quantityInput.value = quantity;
      updateTotal();
    }
  });
</script>

</body>
</html>
