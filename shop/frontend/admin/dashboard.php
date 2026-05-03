<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Dashboard</h1>

<a href="orders.php">Orders</a> |
<a href="../../backend/logout.php">Logout</a>

<div class="product">
    <h2>Total Orders</h2>
    <h1><?php echo $totalOrders; ?></h1>
</div>

<div class="product">
    <h2>Total Sales</h2>
    <h1><?php echo $totalSales ? $totalSales : 0; ?> RON</h1>
</div>

</body>
</html>