<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a href="/btcms/admin/profile.php" class="d-flex flex-row gap-2 align-items-center text-light"><img width="60" height="60" src="<?php echo $userdata['profile'] ? $userdata['profile'] : '../images/profile.png'; ?>" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block ps-2"><?php echo $userdata['last_name'].', '.$userdata['first_name']; ?></span></a>
      </li>

      <li class="nav-item">
        <a class="nav-link " href="/btcms/admin/dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/admin/users.php">
          <i class="bi bi-people"></i>
          <span>Users</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <!-- <a class="nav-link collapsed" href="/btcms/barangay-captain/complaints.php">
          <i class="bi bi-file"></i>
          <span></span>
        </a> -->
        <a class="nav-link collapsed" id="complaints" data-bs-target="#complaints-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-journal-text"></i><span>Complaints</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="complaints-nav" class="nav-content collapse <?php if($page_title == 'Pending Complaints' || $page_title == 'Accepted Complaints' || $page_title == 'Cancelled Complaints' || $page_title == 'Complaint Report Lists'){echo 'show';} ?>" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a href="pending-complaints.php" class="<?php if($page_title == 'Pending Complaints'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Pending Complaints</span>
            </a>
          </li>
          <li>
            <a href="accepted-complaints.php" class="<?php if($page_title == 'Accepted Complaints'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Accepted Complaints</span>
            </a>
          </li>
          <li>
            <a href="cancelled-complaints.php" class="<?php if($page_title == 'Cancelled Complaints'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Cancelled Complaints</span>
            </a>
          </li>
          <li>
            <a href="report-complaint-lists.php" class="<?php if($page_title == 'Complaint Report Lists'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Report Lists</span>
            </a>
          </li>
        </ul>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <!-- <a class="nav-link collapsed" href="/btcms/barangay-captain/hearing-schedules.php">
          <i class="bi bi-calendar"></i>
          <span></span>
        </a> -->
        <a class="nav-link collapsed" id="hearing-schedules" data-bs-target="#hearing-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-calendar"></i><span>Hearing Schedules</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="hearing-nav" class="nav-content collapse <?php if($page_title == 'Pending Hearing Schedules' || $page_title == 'Cancelled Hearing Schedules'){echo 'show';} ?>" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a href="pending-hearing-schedules.php" class="<?php if($page_title == 'Pending Hearing Schedules'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Pending Hearing Schedules</span>
            </a>
          </li>
          <li>
            <a href="cancelled-hearing-schedules.php" class="<?php if($page_title == 'Cancelled Hearing Schedules'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Cancelled Hearing Schedules</span>
            </a>
          </li>
        </ul>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" id="complaints" data-bs-target="#resolutions-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-file"></i><span>Case Resolutions</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="resolutions-nav" class="nav-content collapse <?php if($page_title == 'Case Resolution' || $page_title == 'Resolved Cases' || $page_title == 'Unsolved Cases' || $page_title == 'Resolutions Report Lists'){echo 'show';} ?>" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a href="/btcms/admin/case-resolutions.php" class="<?php if($page_title == 'Case Resolution'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Case Resolution</span>
            </a>
          </li>
          <li>
            <a href="resolved-cases.php" class="<?php if($page_title == 'Resolved Cases'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Resolved Cases</span>
            </a>
          </li>
          <li>
            <a href="unsolved-cases.php" class="<?php if($page_title == 'Unsolved Cases'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Unsolved Cases</span>
            </a>
          </li>
          <li>
            <a href="report-case-resolution-lists.php" class="<?php if($page_title == 'Resolutions Report Lists'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Report Lists</span>
            </a>
          </li>
        </ul>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" id="complaints" data-bs-target="#reports-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-file"></i><span>Case Reports</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="reports-nav" class="nav-content collapse <?php if($page_title == 'Case Reports' || $page_title == 'Case Report Lists'){echo 'show';} ?>" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a href="/btcms/admin/case-reports.php" class="<?php if($page_title == 'Case Reports'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Case Reports</span>
            </a>
          </li>
          <li>
            <a href="report-case-lists.php" class="<?php if($page_title == 'Case Report Lists'){echo 'active';} ?>">
              <i class="bi bi-circle"></i><span>Report Lists</span>
            </a>
          </li>
        </ul>
      </li><!-- End Blank Page Nav -->
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/admin/purok.php">
          <i class="bi bi-pin-angle"></i>
          <span>Create Purok</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/admin/complaint-type.php">
          <i class="bi bi-pin-angle"></i>
          <span>Complaint Type</span>
        </a>
      </li><!-- End Blank Page Nav -->
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/admin/incident-reports.php">
          <i class="bi bi-pin-map"></i>
          <span>Incident Reports</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/admin/incident-type.php">
          <i class="bi bi-pin-map"></i>
          <span>Incident Type</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/admin/messages.php">
          <i class="bi bi-envelope"></i>
          <span>Messages</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="/btcms/admin/settings.php">
          <i class="bi bi-gear"></i>
          <span>Settings</span>
        </a>
      </li> --><!-- End Blank Page Nav -->

    </ul>
    <ul class="sidebar-nav" id="sidebar-nav" style="position: absolute;bottom: 30px;">
      <li class="nav-item">
        <a href="/btcms/logout.php" class="nav-link"><i class="bi bi-person-lock"></i>Logout</a>
      </li>
    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">