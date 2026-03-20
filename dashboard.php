<?php
include "actions/db.php";

$sql = "SELECT order_items.*, users.name, users.avatar 
        FROM order_items 
        JOIN users ON order_items.user_id = users.id";

$result = $conn->query($sql);
// total order
$sql_total = "SELECT COUNT(*) as total_orders FROM order_items";
$result_total = $conn->query($sql_total);
$row_total = $result_total->fetch_assoc();

$total_orders = $row_total['total_orders'];

// pending order
$sql_pending = "SELECT COUNT(*) as pending 
                FROM order_items 
                WHERE order_state='Pending'";

$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();

$pending = $row_pending['pending'];

// Completed
$sql_c = "SELECT COUNT(*) as completed FROM order_items WHERE order_state='Delivered'";
$res_c = $conn->query($sql_c);
$completed = $res_c->fetch_assoc()['completed'];

// Cancelled
$sql_x = "SELECT COUNT(*) as cancelled FROM order_items WHERE order_state='Cancelled'";
$res_x = $conn->query($sql_x);
$cancelled = $res_x->fetch_assoc()['cancelled'];

$sql = "SELECT order_items.*, users.name, users.avatar,
        user_addresses.state,
        user_addresses.city,
        user_addresses.pincode,
        user_addresses.area,
        user_addresses.landmark
        FROM order_items 
        JOIN users ON order_items.user_id = users.id
        LEFT JOIN user_addresses ON order_items.user_id = user_addresses.user_id
        ORDER BY 
            CASE 
                WHEN order_state = 'Pending' THEN 1
                WHEN order_state = 'On the Way' THEN 2
                WHEN order_state = 'Delivered' THEN 3
                WHEN order_state = 'Cancelled' THEN 4
            END";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DESHBOARD</title>
    <link rel="stylesheet" href="css/index.css">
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

        <!-- Stats Cards -->
        <div class="cards">
            <div class="card today_ord">
                <p>Today's Orders</p>
                <h1><?= $total_orders ?></h1>
            </div>
            <div class="card Pending">
                <p>Pending</p>
                <h1><?= $pending ?></h1>
            </div>
            <div class="card Completed">
                <p>Completed</p>
                <h1><?= $completed ?></h1>
            </div>
            <div class="card Cancelled">
                <p>cancelled</p>
                <h1><?= $cancelled ?></h1>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="orders">
            <h3>Recent Orders</h3>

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