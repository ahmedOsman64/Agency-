<?php
require_once '../lib/session.php';
require_once '../lib/db.php';

$success = '';
$error   = '';

if (isset($_POST['btnaddticket'])) {
    $customer_id    = $_POST['customer_id'];
    $airline        = $_POST['airline'];
    $pnr            = $_POST['pnr'];
    $ticket_no      = $_POST['ticket_no'];
    $departure      = $_POST['departure_city'];
    $arrival        = $_POST['arrival_city'];
    $travel_date    = $_POST['travel_date'];
    $price          = $_POST['price'];

    $insert = $conn->prepare(
        "INSERT INTO tickets (customer_id, airline, pnr, ticket_no, departure_city, arrival_city, travel_date, price)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $insert->bind_param("issssssd", $customer_id, $airline, $pnr, $ticket_no, $departure, $arrival, $travel_date, $price);

    if ($insert->execute()) {
        $success = "Ticket <strong>$ticket_no</strong> added successfully!";
    } else {
        $error = 'Failed to add ticket: ' . $conn->error;
    }
    $insert->close();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tickets WHERE id = $id");
    header("Location: Tickets.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include '../lib/head.php';?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php include '../lib/nav.php';?>
  <?php require '../lib/sidebar.php';?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1 class="m-0"><i class="fas fa-ticket-alt mr-2 text-primary"></i>Flight Tickets</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
              <li class="breadcrumb-item active">Tickets</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title">Ticket List</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add-ticket">
                    <i class="fas fa-plus mr-1"></i> New Ticket
                </button>
            </div>
          </div>
          <div class="card-body p-0">
            <table class="table table-striped projects">
              <thead>
                <tr>
                  <th>Customer</th>
                  <th>Airline / PNR</th>
                  <th>Ticket No</th>
                  <th>Route</th>
                  <th>Date</th>
                  <th>Price</th>
                  <th style="width: 100px">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT t.*, c.full_name FROM tickets t JOIN customers c ON t.customer_id = c.id ORDER BY t.travel_date DESC";
                $res = $conn->query($sql);
                while($row = $res->fetch_assoc()){
                    echo "<tr>
                        <td>
                            <a>{$row['full_name']}</a>
                        </td>
                        <td>
                            <b>{$row['airline']}</b><br/>
                            <small class='text-primary'>PNR: {$row['pnr']}</small>
                        </td>
                        <td>{$row['ticket_no']}</td>
                        <td>
                            {$row['departure_city']} <i class='fas fa-arrow-right mx-1'></i> {$row['arrival_city']}
                        </td>
                        <td>{$row['travel_date']}</td>
                        <td><b>${$row['price']}</b></td>
                        <td class='project-actions text-right'>
                            <a class='btn btn-danger btn-sm' href='Tickets.php?delete={$row['id']}' onclick='return confirm(\"Delete ticket?\")'>
                                <i class='fas fa-trash'></i>
                            </a>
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

  <!-- Add Ticket Modal -->
  <div class="modal fade" id="modal-add-ticket">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h4 class="modal-title">Record New Ticket</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form action="" method="post">
          <div class="modal-body">
            <div class="row">
               <div class="col-md-6">
                  <div class="form-group">
                    <label>Customer</label>
                    <select name="customer_id" class="form-control" required>
                        <?php
                        $customers = $conn->query("SELECT id, full_name FROM customers ORDER BY full_name");
                        while($c = $customers->fetch_assoc()) echo "<option value='{$c['id']}'>{$c['full_name']}</option>";
                        ?>
                    </select>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                    <label>Airline</label>
                    <input type="text" name="airline" class="form-control" placeholder="e.g. Ethiopian Airlines, Qatar" required>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                    <label>PNR (Booking Code)</label>
                    <input type="text" name="pnr" class="form-control" placeholder="6 Character PNR" required maxlength="10">
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                    <label>Ticket Number</label>
                    <input type="text" name="ticket_no" class="form-control" placeholder="e.g. 071-1234567890" required>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                     <label>Departure City</label>
                     <input type="text" name="departure_city" class="form-control" required>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                     <label>Arrival City</label>
                     <input type="text" name="arrival_city" class="form-control" required>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                     <label>Travel Date</label>
                     <input type="date" name="travel_date" class="form-control" value="<?= date('Y-m-d') ?>">
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                     <label>Price ($)</label>
                     <input type="number" step="0.01" name="price" class="form-control" required>
                  </div>
               </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="btnaddticket" class="btn btn-primary btn-block">Save Ticket Record</button>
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
