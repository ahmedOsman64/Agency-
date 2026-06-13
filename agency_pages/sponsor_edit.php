<?php
require_once '../lib/db.php';

$success = '';
$error   = '';

if (!isset($_GET['id'])) {
    header("Location: View_Sponsors.php");
    exit();
}

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM sponsors WHERE id = $id");
$parent = $res->fetch_assoc();

if (!$parent) {
    header("Location: View_Sponsors.php");
    exit();
}

if (isset($_POST['btnupdate'])) {
    $company_name = trim($_POST['company_name']);
    $contact_person = trim($_POST['contact_person']);
    $phone       = trim($_POST['phone']);
    $email       = trim($_POST['email']);
    $address     = trim($_POST['address']);

    if (empty($company_name) || empty($phone)) {
        $error = 'Company Name and Phone are required.';
    } else {
        $update = $conn->prepare("UPDATE sponsors SET company_name=?, contact_person=?, phone=?, email=?, address=? WHERE id=?");
        $update->bind_param("sssssi", $company_name, $contact_person, $phone, $email, $address, $id);

        if ($update->execute()) {
            $success = "Parent <strong>$company_name</strong> updated successfully!";
            // Re-fetch data
            $res = $conn->query("SELECT * FROM sponsors WHERE id = $id");
            $parent = $res->fetch_assoc();
        } else {
            $error = 'Update failed: ' . $conn->error;
        }
        $update->close();
    }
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
          <div class="col-sm-6"><h1 class="m-0">Edit Sponsor</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="View_Sponsors.php">View Sponsors</a></li>
              <li class="breadcrumb-item active">Edit Sponsor</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-8">

            <?php if ($error): ?>
              <div class="alert alert-danger alert-dismissible fade show">
                <?= $error ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
              </div>
            <?php endif; ?>
            <?php if ($success): ?>
              <div class="alert alert-success alert-dismissible fade show">
                <?= $success ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
              </div>
            <?php endif; ?>

            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title">Edit Sponsor Form</h3>
              </div>
              <form action="" method="post">
                <div class="card-body">
                  <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" class="form-control" id="company_name" name="company_name" value="<?= htmlspecialchars($parent['company_name']) ?>" required>
                  </div>
                  <div class="form-group">
                    <label for="contact_person">Contact Person</label>
                    <input type="text" class="form-control" id="contact_person" name="contact_person" value="<?= htmlspecialchars($parent['contact_person']) ?>">
                  </div>
                  <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($parent['phone']) ?>" required>
                  </div>
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($parent['email']) ?>">
                  </div>
                  <div class="form-group">
                    <label for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($parent['address']) ?></textarea>
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-success" name="btnupdate">
                    <i class="fas fa-save mr-1"></i> Update Parent
                  </button>
                  <a href="View_Sponsors.php" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                  </a>
                </div>
              </form>
            </div>

          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include '../lib/footer.php';?>
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>
<?php include '../lib/script.php';?>
</body>
</html>
