<?php
$current_page = basename($_SERVER['PHP_SELF']);
$in_folder = (basename(dirname($_SERVER['PHP_SELF'])) == 'agency_pages');
$path_prefix = $in_folder ? '' : 'agency_pages/';
$root_prefix = $in_folder ? '../' : '';
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="<?php echo $root_prefix; ?>index.php" class="brand-link">
    <img src="<?php echo $root_prefix; ?>dist/img/Logo.png" alt="AdminLTE Logo"
      class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">Shaaciye Travel Agence</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?php echo $root_prefix; ?>dist/img/admin_image.png" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">Shafici Cartan</a>
      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->


        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-copy"></i>
            <p>
              Developer
              <i class="fas fa-angle-left right"></i>
              <span class="badge badge-info right">6</span>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <!-- <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>users.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Create Users</p>
              </a>
            </li> -->
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Users_view.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Users View</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>
              Agents
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <!-- <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Agents.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Add Teachers</p>
              </a>
            </li> -->
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>View_Agents.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>View Agents</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-user-tie"></i>
            <p>
              Customers
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Customers.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Add Customers</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>View_Customers.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>View Customers</p>
              </a>
            </li>
            <!-- <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Bookings.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Take Attendance</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>View_Bookings.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Attendance View</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Offers.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Promotions</p>
              </a>
            </li> -->
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Documents.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Documents</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-handshake"></i>
            <p>
              Sponsors
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <!-- <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Sponsors.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Add Parents</p>
              </a>
            </li> -->
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>View_Sponsors.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>View Sponsors</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-plane"></i>
            <p>
              Management
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Trips.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Trips</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Packages.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Packages</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Destinations.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Destinations</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-concierge-bell"></i>
            <p>
              Agency Services
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Visa_Services.php" class="nav-link">
                <i class="fas fa-passport nav-icon"></i>
                <p>Visa Services</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Hajj_Umrah.php" class="nav-link">
                <i class="fas fa-kaaba nav-icon"></i>
                <p>Hajj & Umrah</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Tickets.php" class="nav-link">
                <i class="fas fa-ticket-alt nav-icon"></i>
                <p>Tickets</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>Invoices.php" class="nav-link">
                <i class="fas fa-file-invoice-dollar nav-icon"></i>
                <p>Invoices</p>
              </a>
            </li>
          </ul>
        </li>

        <li
          class="nav-item <?= ($current_page == 'agency_info.php') ? 'menu-open' : '' ?>">
          <a href="#"
            class="nav-link <?= ($current_page == 'agency_info.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-cogs"></i>
            <p>
              Settings
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $path_prefix; ?>agency_info.php"
                class="nav-link <?= ($current_page == 'agency_info.php') ? 'active' : '' ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>Agency Info</p>
              </a>
            </li>

          </ul>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>