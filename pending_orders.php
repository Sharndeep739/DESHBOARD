<?php
include "actions/db.php";

$sql = "SELECT order_items.*, users.name, users.avatar,
        user_addresses.state,
        user_addresses.city,
        user_addresses.pincode,
        user_addresses.area,
        user_addresses.landmark
        FROM order_items 
        JOIN users ON order_items.user_id = users.id
        LEFT JOIN user_addresses ON order_items.user_id = user_addresses.user_id
        WHERE order_items.order_state = 'Pending'
        ORDER BY order_items.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending</title>
    <link rel="stylesheet" href="css/pending_orders.css">
</head>
<body>
<header>
    <div class="web_name">
         <h2>🍔 ShopFlow</h2>
         <h3>Restaurant Dashboard</h3>
    </div>
</header>

<main>
<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <ul>
            <a href="dashboard.php"><li>Dashboard</li></a> 
            <a href="pending_orders.php"><li>Pending</li></a>
            <a href="completed_orders.php"><li>Completed</li></a>
            <a href="cancelled_orders.php"><li>Cancelled</li></a>
            <a href="Customers.php"><li>Customers</li></a>
            <a href="Reports.php"><li>Reports</li></a>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main">

        <!-- Topbar -->
        <div class="topbar">
            <h2>Welcome, Pizza Hub 🍕</h2>
        </div>

        <!-- Orders Table -->
        <div class="orders">
            <h3>Pending Orders</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Amount</th>
                    <th>Quantity</th>
                    <th>Address</th>
                    <th>Payment</th>
                    <th>Tracking</th>
                    <th>Order Status</th>
                </tr>

                
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="<?= ($row['order_state'] == 'Pending') ? 'highlight' : '' ?>">
    <td>#<?= $row['id'] ?></td>

    <td class="customer">
        <img src="image/avatar/<?= htmlspecialchars($row['avatar']) ?>" class="avatar">
    <?= htmlspecialchars($row['name']) ?>
    </td>

    <td><?= $row['item_name'] ?></td>
    <td>₹<?= $row['price'] ?></td>
    <td><?= $row['quantity'] ?></td>
    <td>
        <?= htmlspecialchars(
        $row['area'] . ", " . 
        $row['city'] . ", " . 
        $row['state'] . " - " . 
        $row['pincode'] . " (" . 
        $row['landmark'] . ")"
        ) ?>
    </td>

    <!-- paymtent method -->
    <td><?= $row['payment_method'] ?></td>


    
    <!-- Tracking -->
    <td>
        <select class="tracking" 
    data-id="<?= $row['id'] ?>" 
    <?= ($row['order_state'] != 'Pending') ? 'disabled' : '' ?>>
            <option <?= ($row['status']=="Order Placed")?'selected':'' ?>>Order Placed</option>
            <option <?= ($row['status']=="Packed")?'selected':'' ?>>Packed</option>
            <option <?= ($row['status']=="Shipped")?'selected':'' ?>>Shipped</option>
            <option <?= ($row['status']=="Out for Delivery")?'selected':'' ?>>Out for Delivery</option>
            <option <?= ($row['status']=="Delivered")?'selected':'' ?>>Delivered</option>
        </select>
    </td>

    <!-- Order Status -->
    <td>
    <?php
    if($row['order_state'] == "Delivered"){
        echo "<span style='color: green;'>Delivered</span>";
    } elseif($row['order_state'] == "Cancelled"){
        echo "<span style='color: red;'>Cancelled</span>";
    } else {
        echo "<span style='color: orange;'>Pending</span>";
    }
    ?>
</td>
    <!-- buttons  -->
     <td>
    <button class="complete-btn" 
        data-id="<?= $row['id'] ?>"
        <?= ($row['order_state'] != 'Pending') ? 'disabled' : '' ?>>
        Complete
    </button>

    <button class="cancel-btn" 
        data-id="<?= $row['id'] ?>"
        <?= ($row['order_state'] != 'Pending') ? 'disabled' : '' ?>>
        Cancel
    </button>
    </td>

</tr>
<?php endwhile; ?>
                

            </table>
        </div>

    </div>

</div>
</main>

<!-- jQuery AJAX Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script/script.js"></script>
</body>
</html>