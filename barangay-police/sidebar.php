<?php
echo 
'  <div class="container-fluid">
<div class="row">
    <nav class="col-md-2 d-none d-md-block sidebar">
        <div class="sidebar-sticky">
            <div class="user-panel">
                <div class="pull-left info">
                    <h4>Hello, Resident</h4>
                </div>
            </div>
            <ul class="sidebar-menu">

                <li>
                    <a href="dashboard.php">
                        <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                    </a>
                </li>
               
                <li>
                    <a href="change_information.php">
                        <i class="fa fa-user"></i> <span>Change Information</span>
                    </a>
                </li>
                <li>
                    <a href="complaint_history.php">
                        <i class="fa fa-file"></i> <span>Complaint History</span>
                    </a>
                </li>
                <li>
                    <a href="file_complaint.php">
                        <i class="fa fa-file"></i> <span>File Complaint</span>
                    </a>
                </li>
                <!-- Add other menu items here -->
            </ul>
            <a href="logout.php" class="btn btn-danger logout-btn">
                <i class="fa fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>'
    






?>