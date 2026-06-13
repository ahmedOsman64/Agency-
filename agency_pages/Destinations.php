<?php
require_once '../lib/db.php';

$edit_id = '';
$edit_name = '';
$edit_class_id = '';

// Handle Add/Update Destination
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_subject'])) {
    $subject_name = $_POST['subject_name'];
    $class_id = $_POST['class_id'];
    $id = $_POST['subject_id'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE destinations SET subject_name = ?, class_id = ? WHERE id = ?");
        $stmt->bind_param("sii", $subject_name, $class_id, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO destinations (subject_name, class_id) VALUES (?, ?)");
        $stmt->bind_param("si", $subject_name, $class_id);
    }
    
    $stmt->execute();
    header("Location: Destinations.php");
    exit();
}

// Prepare Edit
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM destinations WHERE id = $edit_id");
    if ($row = $res->fetch_assoc()) {
        $edit_name = $row['subject_name'];
        $edit_class_id = $row['class_id'];
    }
}

// Handle Delete Subject
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM destinations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: Destinations.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../lib/head.php'; ?>
    <title>Subjects - Shaaciye Travel Agence</title>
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
                            <h1 class="m-0">Destinations</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                <li class="breadcrumb-item active">Destinations</li>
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
                                    <h3 class="card-title"><?= $edit_id ? 'Edit Destination' : 'Add New Destination' ?></h3>
                                </div>
                                <form method="POST">
                                    <input type="hidden" name="subject_id" value="<?= $edit_id ?>">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Destination Name</label>
                                            <input type="text" name="subject_name" class="form-control" required placeholder="e.g. Istanbul, Turkey" value="<?= htmlspecialchars($edit_name) ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Trip</label>
                                            <select name="class_id" class="form-control" required>
                                                <option value="">Select Trip</option>
                                                <?php
                                                $trips = $conn->query("SELECT * FROM trips ORDER BY class_name ASC");
                                                while ($c = $trips->fetch_assoc()) {
                                                    $sel = ($c['id'] == $edit_class_id) ? 'selected' : '';
                                                    echo "<option value='{$c['id']}' $sel>{$c['class_name']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" name="save_subject" class="btn btn-primary btn-block"><?= $edit_id ? 'Update Destination' : 'Add Destination' ?></button>
                                        <?php if($edit_id): ?>
                                            <a href="Destinations.php" class="btn btn-default btn-block">Cancel</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Destination List</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Destination Name</th>
                                                <th>Trip</th>
                                                <th style="width: 150px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = $conn->query("SELECT s.*, c.class_name FROM destinations s LEFT JOIN trips c ON s.class_id = c.id ORDER BY c.class_name ASC, s.subject_name ASC");
                                            if ($result && $result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                    echo "<tr>
                                                        <td>{$row['id']}</td>
                                                        <td>" . htmlspecialchars($row['subject_name']) . "</td>
                                                        <td>" . htmlspecialchars($row['class_name'] ?? 'N/A') . "</td>
                                                        <td>
                                                            <div class='btn-group'>
                                                                <a href='Destinations.php?edit={$row['id']}' class='btn btn-success btn-xs'><i class='fas fa-edit'></i> Edit</a>
                                                                <a href='Destinations.php?delete={$row['id']}' class='btn btn-danger btn-xs' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i> Del</a>
                                                            </div>
                                                        </td>
                                                    </tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='4' class='text-center'>No destinations found</td></tr>";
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
