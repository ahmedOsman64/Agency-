<?php
require_once '../lib/db.php';

$edit_id = '';
$edit_name = '';
$edit_from = '';
$edit_to = '';
$edit_price = '';

// Handle Add/Update Trip
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_class'])) {
    $class_name = $_POST['class_name'];
    $from_location = $_POST['from_location'];
    $to_location = $_POST['to_location'];
    $price = $_POST['price'];
    $id = $_POST['class_id'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE trips SET class_name = ?, from_location = ?, to_location = ?, price = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $class_name, $from_location, $to_location, $price, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO trips (class_name, from_location, to_location, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $class_name, $from_location, $to_location, $price);
    }
    
    $stmt->execute();
    header("Location: Trips.php");
    exit();
}

// Prepare Edit
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM trips WHERE id = $edit_id");
    if ($row = $res->fetch_assoc()) {
        $edit_name = $row['class_name'];
        $edit_from = $row['from_location'];
        $edit_to = $row['to_location'];
        $edit_price = $row['price'];
    }
}

// Handle Delete Trip
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM trips WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: Trips.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../lib/head.php'; ?>
    <title>Trips - Shaaciye Travel Agence</title>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../lib/nav.php'; ?>
        <?php require '../lib/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Trips</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                <li class="breadcrumb-item active">Trips</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title"><?= $edit_id ? 'Edit Trip' : 'Add New Trip' ?></h3>
                                </div>
                                <form method="POST">
                                    <input type="hidden" name="class_id" value="<?= $edit_id ?>">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Trip Name</label>
                                            <input type="text" name="class_name" class="form-control" required placeholder="e.g. Safari Special" value="<?= htmlspecialchars((string)$edit_name) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>From</label>
                                            <input type="text" name="from_location" class="form-control" placeholder="e.g. Mogadishu" value="<?= htmlspecialchars((string)$edit_from) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>To</label>
                                            <input type="text" name="to_location" class="form-control" placeholder="e.g. Istanbul" value="<?= htmlspecialchars((string)$edit_to) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Price</label>
                                            <input type="number" step="0.01" name="price" class="form-control" placeholder="e.g. 500.00" value="<?= htmlspecialchars((string)$edit_price) ?>">
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" name="save_class" class="btn btn-primary btn-block"><?= $edit_id ? 'Update Trip' : 'Add Trip' ?></button>
                                        <?php if($edit_id): ?>
                                            <a href="Trips.php" class="btn btn-default btn-block">Cancel</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Trip List</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Trip Name</th>
                                                <th>From</th>
                                                <th>To</th>
                                                <th>Price</th>
                                                <th style="width: 150px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = $conn->query("SELECT * FROM trips ORDER BY id DESC");
                                            if ($result && $result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                    $price = number_format((float)$row['price'], 2);
                                                    echo "<tr>
                                                        <td>{$row['id']}</td>
                                                        <td>{$row['class_name']}</td>
                                                        <td>{$row['from_location']}</td>
                                                        <td>{$row['to_location']}</td>
                                                        <td>\${$price}</td>
                                                        <td>
                                                            <div class='btn-group'>
                                                                <a href='Trips.php?edit={$row['id']}' class='btn btn-success btn-xs'><i class='fas fa-edit'></i> Edit</a>
                                                                <a href='Trips.php?delete={$row['id']}' class='btn btn-danger btn-xs' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i> Del</a>
                                                            </div>
                                                        </td>
                                                    </tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='6' class='text-center'>No trips found</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <?php include '../lib/footer.php'; ?>
    </div>
    <?php include '../lib/script.php'; ?>
</body>
</html>
