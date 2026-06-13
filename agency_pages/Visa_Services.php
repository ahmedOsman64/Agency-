<?php
require_once '../lib/session.php';
require_once '../lib/db.php';

$success = '';
$error   = '';

// Handle Add Visa Application
if (isset($_POST['btnaddvisa'])) {
    $customer_id      = $_POST['customer_id'];
    $country          = $_POST['country'];
    $visa_type        = $_POST['visa_type'];
    $status           = $_POST['status'];
    $application_date = $_POST['application_date'];
    $expiry_date      = $_POST['expiry_date'];
    $fee              = $_POST['fee'];
    $notes            = $_POST['notes'];

    $insert = $conn->prepare(
        "INSERT INTO visa_services (customer_id, country, visa_type, status, application_date, expiry_date, fee, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $insert->bind_param("isssssds", $customer_id, $country, $visa_type, $status, $application_date, $expiry_date, $fee, $notes);

    if ($insert->execute()) {
        $success = "Visa application for <strong>$country</strong> added successfully!";
    } else {
        $error = 'Failed to add visa application: ' . $conn->error;
    }
    $insert->close();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM visa_services WHERE id = $id");
    header("Location: Visa_Services.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include '../lib/head.php';?>
<style>
    .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-approved { background: #d4edda; color: #155724; }
    .status-rejected { background: #f8d7da; color: #721c24; }
    .status-progress { background: #d1ecf1; color: #0c5460; }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php include '../lib/nav.php';?>
  <?php require '../lib/sidebar.php';?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1 class="m-0">Visa Services</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
              <li class="breadcrumb-item active">Visa Services</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        
        <?php if ($success): ?>
            <div class="alert alert-success mt-2"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger mt-2"><?= $error ?></div>
        <?php endif; ?>

        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title">Visa Applications</h3>
                <div class="card-tools">
                   <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-add-visa">
                     <i class="fas fa-plus mr-1"></i> Add New Application
                   </button>
                </div>
              </div>
              <div class="card-body p-0">
                <table class="table table-hover table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Customer</th>
                      <th>Country</th>
                      <th>Type</th>
                      <th>Status</th>
                      <th>App Date</th>
                      <th>Fee</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sql = "SELECT v.*, c.full_name FROM visa_services v JOIN customers c ON v.customer_id = c.id ORDER BY v.id DESC";
                    $res = $conn->query($sql);
                    if ($res && $res->num_rows > 0) {
                        while ($row = $res->fetch_assoc()) {
                            $status_class = 'status-' . strtolower(str_replace(' ', '', $row['status']));
                            echo "<tr>
                                <td>#{$row['id']}</td>
                                <td><strong>{$row['full_name']}</strong></td>
                                <td>{$row['country']}</td>
                                <td>{$row['visa_type']}</td>
                                <td><span class='status-badge {$status_class}'>{$row['status']}</span></td>
                                <td>{$row['application_date']}</td>
                                <td>${$row['fee']}</td>
                                <td>
                                    <a href='Visa_Services.php?delete={$row['id']}' class='text-danger' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i></a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center'>No visa applications found.</td></tr>";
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

  <!-- Add Visa Modal -->
  <div class="modal fade" id="modal-add-visa">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h4 class="modal-title">New Visa Application</h4>
          <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        <form action="" method="post">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Customer</label>
                  <select name="customer_id" class="form-control" required>
                    <option value="">-- Select Customer --</option>
                    <?php
                    $customers = $conn->query("SELECT id, full_name FROM customers ORDER BY full_name");
                    while($c = $customers->fetch_assoc()) echo "<option value='{$c['id']}'>{$c['full_name']}</option>";
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                 <div class="form-group">
                  <label>Country</label>
                  <input type="text" name="country" class="form-control" placeholder="e.g. Turkey, UAE, Ethiopia" required>
                </div>
              </div>
              <div class="col-md-6">
                 <div class="form-group">
                  <label>Visa Type</label>
                  <input type="text" name="visa_type" class="form-control" placeholder="e.g. Tourist, Business" required>
                </div>
              </div>
              <div class="col-md-6">
                 <div class="form-group">
                  <label>Status</label>
                  <select name="status" class="form-control">
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Approved">Approved</option>
                    <option value="Rejected">Rejected</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                 <div class="form-group">
                  <label>App Date</label>
                  <input type="date" name="application_date" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
              </div>
              <div class="col-md-4">
                 <div class="form-group">
                  <label>Expiry Date</label>
                  <input type="date" name="expiry_date" class="form-control">
                </div>
              </div>
              <div class="col-md-4">
                 <div class="form-group">
                  <label>Fee ($)</label>
                  <input type="number" step="0.01" name="fee" class="form-control" placeholder="0.00">
                </div>
              </div>
              <div class="col-md-12">
                 <div class="form-group">
                  <label>Notes</label>
                  <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="submit" name="btnaddvisa" class="btn btn-primary">Save Application</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php include '../lib/footer.php';?>
</div>
<?php include '../lib/script.php';?>
</body>
</html>
