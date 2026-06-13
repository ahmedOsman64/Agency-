<?php
require_once '../lib/session.php';
require_once '../lib/db.php';

$success = '';
$error   = '';

if (isset($_POST['btnaddpilgrim'])) {
    $customer_id    = $_POST['customer_id'];
    $package_type   = $_POST['package_type'];
    $year           = $_POST['year'];
    $status         = $_POST['status'];
    $payment_status = $_POST['payment_status'];
    $total_cost     = $_POST['total_cost'];

    $insert = $conn->prepare(
        "INSERT INTO hajj_umrah (customer_id, package_type, year, status, payment_status, total_cost)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $insert->bind_param("isisis", $customer_id, $package_type, $year, $status, $payment_status, $total_cost);

    if ($insert->execute()) {
        $success = "Pilgrim registered for <strong>$package_type $year</strong>!";
    } else {
        $error = 'Failed to register pilgrim: ' . $conn->error;
    }
    $insert->close();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM hajj_umrah WHERE id = $id");
    header("Location: Hajj_Umrah.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include '../lib/head.php';?>
<style>
    .payment-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
    .pay-unpaid { background: #f8d7da; color: #721c24; }
    .pay-partial { background: #fff3cd; color: #856404; }
    .pay-fully { background: #d4edda; color: #155724; }
    .kaaba-icon { color: #f39c12; margin-right: 10px; }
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
          <div class="col-sm-6">
              <h1 class="m-0"><i class="fas fa-kaaba kaaba-icon"></i>Hajj & Umrah Management</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
              <li class="breadcrumb-item active">Hajj & Umrah</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT id FROM hajj_umrah WHERE package_type='Umrah'")->num_rows; ?></h3>
                <p>Umrah Pilgrims</p>
              </div>
              <div class="icon"><i class="fas fa-mosque"></i></div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT id FROM hajj_umrah WHERE package_type='Hajj'")->num_rows; ?></h3>
                <p>Hajj Pilgrims</p>
              </div>
              <div class="icon"><i class="fas fa-kaaba"></i></div>
            </div>
          </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success mt-2"><?= $success ?></div>
        <?php endif; ?>

        <div class="card card-dark">
          <div class="card-header">
            <h3 class="card-title">Registration List</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-warning btn-sm text-dark" data-toggle="modal" data-target="#modal-add-pilgrim">
                     <i class="fas fa-user-plus mr-1"></i> Register New Pilgrim
                </button>
            </div>
          </div>
          <div class="card-body">
            <table class="table table-bordered table-valign-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Pilgrim Name</th>
                  <th>Type</th>
                  <th>Year</th>
                  <th>Status</th>
                  <th>Payment</th>
                  <th>Cost</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT h.*, c.full_name FROM hajj_umrah h JOIN customers c ON h.customer_id = c.id ORDER BY h.year DESC";
                $res = $conn->query($sql);
                while($row = $res->fetch_assoc()){
                    $p_class = 'pay-' . strtolower(str_replace(' ', '', $row['payment_status']));
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td><strong>{$row['full_name']}</strong></td>
                        <td><span class='badge badge-secondary'>{$row['package_type']}</span></td>
                        <td>{$row['year']}</td>
                        <td>{$row['status']}</td>
                        <td><span class='payment-badge {$p_class}'>{$row['payment_status']}</span></td>
                        <td>${$row['total_cost']}</td>
                        <td>
                            <a href='Hajj_Umrah.php?delete={$row['id']}' class='btn btn-danger btn-xs' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i></a>
                        </td>
                    </tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </section>
  </div>

  <!-- Registration Modal -->
  <div class="modal fade" id="modal-add-pilgrim">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h4 class="modal-title">New Hajj/Umrah Registration</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form action="" method="post">
          <div class="modal-body">
             <div class="form-group">
                <label>Select Customer</label>
                <select name="customer_id" class="form-control" required>
                    <?php
                    $customers = $conn->query("SELECT id, full_name FROM customers ORDER BY full_name");
                    while($c = $customers->fetch_assoc()) echo "<option value='{$c['id']}'>{$c['full_name']}</option>";
                    ?>
                </select>
             </div>
             <div class="row">
                 <div class="col-md-6">
                    <div class="form-group">
                        <label>Package Type</label>
                        <select name="package_type" class="form-control">
                            <option value="Umrah">Umrah</option>
                            <option value="Hajj">Hajj</option>
                        </select>
                    </div>
                 </div>
                 <div class="col-md-6">
                    <div class="form-group">
                        <label>Year</label>
                        <input type="number" name="year" class="form-control" value="<?= date('Y') ?>">
                    </div>
                 </div>
                 <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Registered">Registered</option>
                            <option value="Paid">Paid</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                 </div>
                 <div class="col-md-6">
                    <div class="form-group">
                        <label>Payment Status</label>
                        <select name="payment_status" class="form-control">
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partial">Partial</option>
                            <option value="Fully Paid">Fully Paid</option>
                        </select>
                    </div>
                 </div>
                 <div class="col-md-12">
                    <div class="form-group">
                        <label>Total Cost ($)</label>
                        <input type="number" name="total_cost" class="form-control" placeholder="0.00">
                    </div>
                 </div>
             </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="btnaddpilgrim" class="btn btn-warning btn-block">Confirm Registration</button>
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
