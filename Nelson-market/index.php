<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'conn.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Authentication System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #007bff;
            padding: 15px;
            text-align: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin: 0 15px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .content {
            text-align: center;
            margin-top: 100px;
        }

        h2 {
            color: #333;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 8px;
        }

        .logout-btn:hover {
            background-color: #b02a37;
        }

        /* ✅ styling tambahan untuk card dashboard */
        .card {
            background: white;
            width: 400px;
            margin: 40px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="navbar">
        <?php if (isset($_SESSION['user'])): ?>
            <!-- ✅ Jika SUDAH login -->
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=dashboard">Dashboard</a>
            <a href="product.php">Product Master</a>
            <a href="index.php?page=user">User Master</a>
            <a href="index.php?page=supplier">Supplier Master</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <!-- ❌ Jika BELUM login -->
            <a href="index.php?page=login">Login</a>
            <a href="index.php?page=register">Register</a>
        <?php endif; ?>
    </div>

    <div class="content">
        <?php
        // ✅ Jika user belum login tapi mencoba akses halaman selain login/register, arahkan ke login
        if (!isset($_SESSION['user']) && isset($_GET['page']) && !in_array($_GET['page'], ['login', 'register'])) {
            echo "<script>alert('Please login first!'); window.location='index.php?page=login';</script>";
            exit;
        }

        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            // ✅ tambahkan halaman yang diizinkan untuk user login
            $allowed_pages = ['login', 'register', 'data', 'home', 'dashboard', 'product', 'user', 'supplier'];
            if (in_array($page, $allowed_pages)) {
                if ($page === 'dashboard') {
                    $catResult = $conn->query("SELECT * FROM categories ORDER BY category_name");
                    $categories = $catResult ? $catResult->fetch_all(MYSQLI_ASSOC) : [];
                    if (!$categories) {
                        echo "<div class='card' style='max-width:800px;margin:40px auto;padding:28px;border-radius:10px;box-shadow:0 3px 16px rgba(0,0,0,0.10);background:#fff;text-align:left;'><h2>No Categories</h2><p>Please add categories to view dashboard data.</p></div>";
                    } else {
                        echo "<style>.dashboard-card{max-width:1100px;width:90%;margin:30px auto;background:#fff;padding:32px;border-radius:10px;box-shadow:0 3px 16px rgba(0,0,0,0.10);} .dashboard-card h3{margin-top:25px;margin-bottom:12px;color:#2b45eb;} table.dashboard-table{width:100%;border-collapse:collapse;margin:10px 0 25px;} table.dashboard-table th{background:#2b45eb;color:#fff;padding:14px;font-size:17px;text-align:left;} table.dashboard-table td{background:#f4f6fa;padding:12px;border-bottom:1px solid #ddd;font-size:16px;} table.dashboard-table tr:nth-child(even){background:#e9f1ff;} table.dashboard-table tr:hover{background:#cfe2ff;}</style>";
                        foreach ($categories as $cat) {
                            echo "<div class='dashboard-card'><h2>" . htmlspecialchars($cat['category_name']) . "</h2>";
                            $products = $conn->query("SELECT id, name, price FROM products WHERE category_id=" . (int)$cat['category_id'] . " ORDER BY name");
                            echo "<h3>Products</h3><table class='dashboard-table'><tr><th>ID</th><th>Product Name</th><th>Price</th></tr>";
                            if ($products && $products->num_rows > 0) {
                                foreach ($products->fetch_all(MYSQLI_ASSOC) as $prod) {
                                    echo "<tr><td>" . htmlspecialchars($prod['id']) . "</td><td>" . htmlspecialchars($prod['name']) . "</td><td>$" . htmlspecialchars(number_format($prod['price'], 2)) . "</td></tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No products in this category.</td></tr>";
                            }
                            echo "</table>";
                            $suppliers = $conn->query("SELECT supplier_name, product_name, location, contact_info FROM suppliers WHERE category_id=" . (int)$cat['category_id'] . " ORDER BY supplier_name");
                            echo "<h3>Suppliers</h3><table class='dashboard-table'><tr><th>Supplier Name</th><th>Product</th><th>Location</th><th>Contact Info</th></tr>";
                            if ($suppliers && $suppliers->num_rows > 0) {
                                foreach ($suppliers->fetch_all(MYSQLI_ASSOC) as $sup) {
                                    echo "<tr><td>" . htmlspecialchars($sup['supplier_name']) . "</td><td>" . htmlspecialchars($sup['product_name']) . "</td><td>" . htmlspecialchars($sup['location']) . "</td><td>" . htmlspecialchars($sup['contact_info']) . "</td></tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No suppliers in this category.</td></tr>";
                            }
                            echo "</table>";
                            $users = $conn->query("SELECT id, username, email FROM users WHERE category_id=" . (int)$cat['category_id'] . " ORDER BY username");
                            echo "<h3>Users</h3><table class='dashboard-table'><tr><th>User ID</th><th>Username</th><th>Email</th></tr>";
                            if ($users && $users->num_rows > 0) {
                                foreach ($users->fetch_all(MYSQLI_ASSOC) as $user) {
                                    echo "<tr><td>" . htmlspecialchars($user['id']) . "</td><td>" . htmlspecialchars($user['username']) . "</td><td>" . htmlspecialchars($user['email']) . "</td></tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No users in this category.</td></tr>";
                            }
                            echo "</table></div>";
                        }
                    }
                } elseif ($page === 'supplier') {
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_supplier'])) {
                        $name = trim($_POST['supplier_name']);
                        $productName = trim($_POST['product_name']);
                        $location = trim($_POST['location']);
                        $contact = trim($_POST['contact_info']);
                        $categoryId = intval($_POST['category_id']);
                        if ($name && $productName && $location && $categoryId) {
                            $stmt = $conn->prepare("INSERT INTO suppliers (supplier_name, product_name, location, contact_info, category_id) VALUES (?, ?, ?, ?, ?)");
                            $stmt->bind_param("ssssi", $name, $productName, $location, $contact, $categoryId);
                            $stmt->execute();
                        }
                    }
                    $cats = $conn->query("SELECT category_id, category_name FROM categories ORDER BY category_name");
                    echo "<div class='card' style='max-width:1100px;width:90%;margin:30px auto;background:#fff;padding:32px;border-radius:10px;box-shadow:0 3px 16px rgba(0,0,0,0.10);'><h2>Supplier Master / Register Supplier</h2>
    <form method='post' class='add-form' style='margin-bottom:38px;display:flex;gap:16px;justify-content:center;width:100%;flex-wrap:wrap;'>
      <input type='text' name='supplier_name' placeholder='Supplier Name' required style='flex:1 1 200px;min-width:0;padding:12px;font-size:18px;border-radius:5px;border:1px solid #ccc;'>
      <input type='text' name='product_name' placeholder='Product Name' required style='flex:1 1 200px;min-width:0;padding:12px;font-size:18px;border-radius:5px;border:1px solid #ccc;'>
      <input type='text' name='location' placeholder='Location' required style='flex:1 1 200px;min-width:0;padding:12px;font-size:18px;border-radius:5px;border:1px solid #ccc;'>
      <input type='text' name='contact_info' placeholder='Contact Info' style='flex:1 1 200px;min-width:0;padding:12px;font-size:18px;border-radius:5px;border:1px solid #ccc;'>
      <select name='category_id' required style='flex:1 1 180px;min-width:0;padding:12px;font-size:18px;border-radius:5px;border:1px solid #ccc;'>
        <option value=''>Select Category</option>";
                    if ($cats && $cats->num_rows > 0) {
                        foreach ($cats->fetch_all(MYSQLI_ASSOC) as $cat) {
                            echo "<option value='" . (int)$cat['category_id'] . "'>" . htmlspecialchars($cat['category_name']) . "</option>";
                        }
                    }
                    echo "</select>
      <button type='submit' name='add_supplier' style='padding:12px 28px;font-size:18px;border-radius:5px;border:none;background:#17408b;color:#fff;font-weight:bold;cursor:pointer;'>Add Supplier</button>
    </form>
    <style>table.supply-table{width:100%;border-collapse:collapse;margin:15px 0;} .supply-table th{background:#b79b0e;color:#fff;padding:16px;font-size:20px;} .supply-table td{background:#faf8e2;padding:13px 10px;border-bottom:1px solid #eee;font-size:16px;} .supply-table th,.supply-table td {text-align:left;} .supply-table tr:nth-child(even){background:#f4ecd7;}</style>
    <table class='supply-table'><tr><th>Supplier Name</th><th>Product Name</th><th>Location</th><th>Contact Info</th><th>Category</th></tr>";
                    $stmt = $conn->query("SELECT s.supplier_name, s.product_name, s.location, s.contact_info, c.category_name FROM suppliers s LEFT JOIN categories c ON s.category_id = c.category_id ORDER BY c.category_name, s.supplier_name");
                    if ($stmt && $stmt->num_rows > 0) {
                        foreach ($stmt->fetch_all(MYSQLI_ASSOC) as $sup) {
                            echo "<tr><td>" . htmlspecialchars($sup['supplier_name']) . "</td><td>" . htmlspecialchars($sup['product_name']) . "</td><td>" . htmlspecialchars($sup['location']) . "</td><td>" . htmlspecialchars($sup['contact_info']) . "</td><td>" . htmlspecialchars($sup['category_name']) . "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No suppliers found.</td></tr>";
                    }
                    echo "</table></div>";
                } elseif ($page === 'product') {
                    $products = $conn->query("SELECT p.id, p.name, p.price, c.category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.id");
                    echo "<div class='card' style='max-width:1100px;width:90%;margin:30px auto;background:#fff;padding:32px;border-radius:10px;box-shadow:0 3px 16px rgba(0,0,0,0.10);'><h2>Product Master</h2>
    <style>table.product-table{width:100%;border-collapse:collapse;margin:15px 0;} .product-table th{background:#2b45eb;color:#fff;padding:16px;font-size:18px;} .product-table td{background:#f4f6fa;padding:13px 10px;border-bottom:1px solid #ddd;font-size:16px;} .product-table th,.product-table td{text-align:left;} .product-table tr:nth-child(even){background:#e9f1ff;}</style>
    <table class='product-table'><tr><th>ID</th><th>Product Name</th><th>Category</th><th>Price</th></tr>";
                    if ($products && $products->num_rows > 0) {
                        foreach ($products->fetch_all(MYSQLI_ASSOC) as $prod) {
                            echo "<tr><td>" . htmlspecialchars($prod['id']) . "</td><td>" . htmlspecialchars($prod['name']) . "</td><td>" . htmlspecialchars($prod['category_name']) . "</td><td>$" . htmlspecialchars(number_format($prod['price'], 2)) . "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No products found.</td></tr>";
                    }
                    echo "</table></div>";
                } elseif ($page === 'user') {
                    if (isset($_GET['delete_user'])) {
                        $uid = intval($_GET['delete_user']);
                        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                        $stmt->bind_param("i", $uid);
                        $stmt->execute();
                    }
                    if (isset($_GET['reset_user'])) {
                        $uid = intval($_GET['reset_user']);
                        $resetPass = password_hash('changeme', PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id = ?");
                        $stmt->bind_param("si", $resetPass, $uid);
                        $stmt->execute();
                    }
                    $stmt = $conn->query("SELECT id, username, email FROM users");
                    $users = $stmt->fetch_all(MYSQLI_ASSOC);
                    echo "<div class='card' style='max-width:1100px;width:90%;margin:30px auto;background:#fff;padding:32px;border-radius:10px;box-shadow:0 3px 16px rgba(0,0,0,0.10);'><h2>User List</h2>\n<style>table.user-table{width:100%;border-collapse:collapse;margin:15px 0;} .user-table th{background:#12918e;color:#fff;padding:16px;font-size:20px;} .user-table td{background:#e4faee;padding:13px 10px;border-bottom:1px solid #9de4cf;font-size:16px;} .user-table th,.user-table td {text-align:left;} .user-table tr:nth-child(even){background:#ccf4e9;} .action-btn{padding:6px 14px;font-size:15px;border:none;border-radius:4px;margin-right:5px;cursor:pointer;color:#fff;} .delete-btn{background:#d32f2f;} .delete-btn:hover{background:#991818;} .reset-btn{background:#007bff;} .reset-btn:hover{background:#003f7e;}</style>\n<table class='user-table'><tr><th>ID</th><th>Username</th><th>Email</th><th>Action</th></tr>";
                    foreach ($users as $u) {
                        echo "<tr><td>".htmlspecialchars($u['id'])."</td><td>".htmlspecialchars($u['username'])."</td><td>".htmlspecialchars($u['email'])."</td><td>"
                        ."<a href='index.php?page=user&delete_user=".$u['id']."' onclick='return confirm(\"Are you sure to delete this user?\")'><button type='button' class='action-btn delete-btn'>Delete</button></a>"
                        ."<a href='index.php?page=user&reset_user=".$u['id']."' onclick='return confirm(\"Reset this user password to default?\")'><button type='button' class='action-btn reset-btn'>Reset Password</button></a>"
                        ."</td></tr>";
                    }
                    echo "</table></div>";
                } elseif ($page === 'home') {
                    echo "<div class='card'><h2>Welcome Home</h2><p>Hello, " . htmlspecialchars($_SESSION['user']['username']) . "!</p></div>";
                } else {
                    include $page.".php";
                }
            } else {
                echo "<h2>Page not found.</h2>";
            }
        } else {
            // ✅ Halaman default (Home)
            if (isset($_SESSION['user'])) {
                echo "<h2>Hello, welcome <b>" . htmlspecialchars($_SESSION['user']['username']) . "</b>!</h2>";
                echo "<p>You have successfully logged in using your email: <b>" . htmlspecialchars($_SESSION['user']['email']) . "</b></p>";
            } else {
                echo "<h3>Welcome to NelsonMart</h3>";
                echo "<p>Shop with us for affordable deals.</p>";
            }
        }
        ?>
    </div>

</body>
</html>
