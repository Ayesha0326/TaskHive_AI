<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Seller Dashboard</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            <h2>TaskHive AI</h2>
        </div>

        <ul>

            <li>
                <a href="dashboard.php">
                    <i class="fas fa-chart-line"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="creategig.php">
                    <i class="fas fa-plus-circle"></i>
                    Create Gig
                </a>
            </li>

            <li>
                <a href="my-gigs.php">
                    <i class="fas fa-briefcase"></i>
                    My Gigs
                </a>
            </li>

            <li>
                <a href="orders.php">
                    <i class="fas fa-shopping-cart"></i>
                    Orders
                </a>
            </li>

            <li>
                <a href="earnings.php">
                    <i class="fas fa-wallet"></i>
                    Earnings
                </a>
            </li>

            <li>
                <a href="analytics.php">
                    <i class="fas fa-chart-pie"></i>
                    Analytics
                </a>
            </li>

            <li>
                <a href="reviews.php">
                    <i class="fas fa-star"></i>
                    Reviews
                </a>
            </li>

            <li>
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="topbar">

            <h1>Seller Dashboard</h1>

            <a href="creategig.php" class="create-btn">
                + Create New Gig
            </a>

        </div>

        <!-- STATS -->

        <div class="stats-grid">

            <div class="card">
                <h2>12</h2>
                <p>Total Gigs</p>
            </div>

            <div class="card">
                <h2>25</h2>
                <p>Orders</p>
            </div>

            <div class="card">
                <h2>$1250</h2>
                <p>Earnings</p>
            </div>

            <div class="card">
                <h2>4.9</h2>
                <p>Rating</p>
            </div>

        </div>

        <!-- RECENT ORDERS -->

        <div class="section">

            <h2>Recent Orders</h2>

            <table>

                <tr>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Status</th>
                </tr>

                <tr>
                    <td>Ali</td>
                    <td>Website Development</td>
                    <td>In Progress</td>
                </tr>

                <tr>
                    <td>Ahmed</td>
                    <td>UI Design</td>
                    <td>Completed</td>
                </tr>

            </table>

        </div>

    </div>

</div>

</body>
</html>