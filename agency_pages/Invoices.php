<?php
require_once '../lib/session.php';
require_once '../lib/db.php';

$success = '';
$error   = '';

if (isset($_POST['btnaddinvoice'])) {
    $customer_id  = $_POST['customer_id'];
    $invoice_no   = 'INV-' . time();
    $amount       = $_POST['amount'];
    $invoice_date = $_POST['invoice_date'];
    $due_date     = $_POST['due_date'];
    $status       = $_POST['status'];
    $notes        = $_POST['notes'];
    $total        = $amount; // Simplified

    $insert = $conn->prepare(
        "INSERT INTO invoices (customer_id, invoice_no, amount, total, invoice_date, due_date, status, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $insert->bind_param("isddssss", $customer_id, $invoice_no, $amount, $total, $invoice_date, $due_date, $status, $notes);

    if ($insert->execute()) {
        $success = "Invoice <strong>$invoice_no</strong> created!";
    } else {
        $error = 'Failed to create invoice: ' . $conn->error;
    }
    $insert->close();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM invoices WHERE id = $id");
    header("Location: Invoices.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include '../lib/head.php';?>
<style>
    .inv-paid { color: #28a745; font-weight: bold; }
    .inv-unpaid { color: #dc3545; font-weight: bold; }
    .inv-partial { color: #ffc107; font-weight: bold; }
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
          <div class="col-sm-6"><h1 class="m-0"><i class="fas fa-file-invoice-dollar mr-2 text-success"></i>Invoices & Billing</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
              <li class="breadcrumb-item active">Invoices</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        
        <div class="card">
          <div class="card-header border-transparent">
            <h3 class="card-title">Recent Invoices</h3>
            <div class="card-tools">
                <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-add-invoice">
                    <i class="fas fa-plus mr-1"></i> Create Invoice
                </button>
            </div>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table m-0">
                <thead>
                <tr>
                  <th>Invoice ID</th>
                  <th>Customer</th>
                  <th>Status</th>
                  <th>Amount</th>
                  <th>Date</th>
                  <th>Due Date</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT i.*, c.full_name FROM invoices i JOIN customers c ON i.customer_id = c.id ORDER BY i.id DESC";
                $res = $conn->query($sql);
                while($row = $res->fetch_assoc()){
                    $status_badge = 'badge-danger';
                    if($row['status'] == 'Paid') $status_badge = 'badge-success';
                    if($row['status'] == 'Partially Paid') $status_badge = 'badge-warning';

                    echo "<tr>
                      <td><a href='#'>{$row['invoice_no']}</a></td>
                      <td><b>{$row['full_name']}</b></td>
                      <td><span class='badge {$status_badge}'>{$row['status']}</span></td>
                      <td><div class='sparkbar' data-color='#00a65a' data-height='20'>$<b>{$row['total']}</b></div></td>
                      <td>{$row['invoice_date']}</td>
                      <td>{$row['due_date']}</td>
                      <td>
                        <a href='Invoices.php?delete={$row['id']}' class='text-danger' onclick='return confirm(\"Delete invoice?\")'><i class='fas fa-trash'></i></a>
                      </td>
                    </tr>";
                }
                ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>

  <!-- Add Invoice Modal -->
  <div class="modal fade" id="modal-add-invoice">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h4 class="modal-title">Create New Invoice</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form action="" method="post">
          <div class="modal-body">
             <div class="form-group">
                <label>Customer</label>
                <select name="customer_id" class="form-control" required>
                    <?php
                    $customers = $conn->query("SELECT id, full_name FROM customers ORDER BY full_name");
                    while($c = $customers->fetch_assoc()) echo "<option value='{$c['id']}'>{$c['full_name']}</option>";
                    ?>
                </select>
             </div>
             <div class="form-group">
                <label>Amount ($)</label>
                <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
             </div>
             <div class="row">
                 <div class="col-md-6">
                    <div class="form-group">
                        <label>Invoice Date</label>
                        <input type="date" name="invoice_date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                 </div>
                 <div class="col-md-6">
                    <div class="form-group">
                        <label>Due Date</label>
                        <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                    </div>
                 </div>
             </div>
             <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Unpaid">Unpaid</option>
                    <option value="Partially Paid">Partially Paid</option>
                    <option value="Paid">Paid</option>
                </select>
             </div>
             <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" class="form-control" rows="2"></textarea>
             </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="btnaddinvoice" class="btn btn-success btn-block">Generate Invoice</button>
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
