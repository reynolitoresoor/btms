<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a href="/btcms/staff/profile.php" class="d-flex flex-row gap-2 align-items-center text-light"><img width="60" height="60" src="<?php echo $userdata['profile'] ? $userdata['profile'] : '../images/profile.png'; ?>" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block ps-2"><?php echo $userdata['last_name'].', '.$userdata['first_name']; ?></span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="/btcms/staff/dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/staff/complaints.php">
          <i class="bi bi-file"></i>
          <span>Complaints</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/staff/hearing-schedules.php">
          <i class="bi bi-calendar"></i>
          <span>Hearing Schedules</span>
        </a>
      </li> --><!-- End Blank Page Nav -->

      <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/staff/purok.php">
          <i class="bi bi-pin-angle"></i>
          <span>Create Purok</span>
        </a>
      </li> --><!-- End Blank Page Nav -->

      <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/staff/complaint-type.php">
          <i class="bi bi-pin-angle"></i>
          <span>Complaint Type</span>
        </a>
      </li> --><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/staff/incident-report.php">
          <i class="bi bi-pin-map"></i>
          <span>Incident Report</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/staff/incident-reports.php">
          <i class="bi bi-pin-map"></i>
          <span>My Incident Reports</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/staff/messages.php">
          <i class="bi bi-envelope"></i>
          <span>Messages</span>
        </a>
      </li><!-- End Blank Page Nav -->

    </ul>
    <ul class="sidebar-nav" id="sidebar-nav" style="position: absolute;bottom: 30px;">
      <li class="nav-item">
        <a href="/btcms/logout.php" class="nav-link"><i class="bi bi-person-lock"></i>Logout</a>
      </li>
    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">