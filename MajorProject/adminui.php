<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Aura Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Boxicons CSS -->   
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f8f9fa;
            color: #333;
            min-height: 100vh;
            display: block; /* Override any flex display from styles.css */
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            /* border-bottom: 1px solid #eee; */
            text-align: center;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: #4e73df;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            margin-right: 10px;
        }

        .sidebar-header h2 {
            font-size: 30px;
            color: #4e73df;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            color: #6c757d;
            font-size: 12px;
        }

        .nav-menu {
            margin-top: 30px;
        }

        .nav-item {
            padding: 30px 20px;
            display: flex;
            font-size: 18px;
            align-items: center;
            color: #6c757d;
            text-decoration: none;
            transition: 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            background: #f8f9fa;
            color: #4e73df;
            border-left: 3px solid #4e73df;
        }

        .nav-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            background: #FFFFFF;
            height: 800px;
        }

        .header {
            background: #fff;
            padding: 35px 60px;
            border-radius: 8px;
            /* box-shadow: 0 0 15px rgba(0, 0, 0, 0.05); */
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 30px;
            color: #333;
            margin-left: 50px;
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-right: 50px;
            gap: 15px;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #4e73df;
        }

        .logout-btn {
            padding: 10px 25px;
            font-size: 18px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #2e59d9;
        }
        .logout-btn i {
            margin-right: 5px;
            font-size: 15px;
        }

        .welcome-section {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            /* box-shadow: 0 0 15px rgba(0, 0, 0, 0.05); */
            text-align: center;
            margin-top: 50px;
        }

        .welcome-section h2 {
            font-size: 38px;
            color: #4e73df;
            margin-top: -20px;
            margin-bottom: 15px;
        }

        .welcome-section p {
            color: #6c757d;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 60px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .menu-card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .menu-icon {
            width: 60px;
            height: 60px;
            background: #4e73df;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 24px;
        }

        .menu-card h3 {
            color: #333;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .menu-card p {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 0;
        }

        .content-section {
            display: none;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-top: 30px;
        }

        .content-section.active {
            display: block;
        }

        .content-section h2 {
            color: #4e73df;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .back-btn:hover {
            background: #2e59d9;
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
                padding: 20px 0;
            }
            
            .sidebar-header h2, .sidebar-header p, .nav-item span {
                display: none;
            }
            
            .sidebar-logo {
                justify-content: center;
            }
            
            .logo-icon {
                margin-right: 0;
            }
            
            .nav-item {
                justify-content: center;
                padding: 15px;
            }
            
            .nav-item i {
                margin-right: 0;
                font-size: 18px;
            }
            
            .main-content {
                margin-left: 70px;
            }
        }

        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 10px;
            }
            
            .sidebar-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 10px;
                border-bottom: none;
            }
            
            .sidebar-logo {
                margin-bottom: 0;
            }
            
            .nav-menu {
                display: flex;
                overflow-x: auto;
                margin-top: 10px;
                padding: 0 10px;
            }
            
            .nav-item {
                padding: 10px 15px;
                border-left: none;
                border-bottom: 3px solid transparent;
                white-space: nowrap;
            }
            
            .nav-item:hover, .nav-item.active {
                border-left: none;
                border-bottom: 3px solid #4e73df;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .user-info {
                flex-direction: column;
            }
        }

        .user-management-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        .action-btn:hover {
            background: #2e59d9;
        }

        .list-content {
            display: none;
            margin-top: 20px;
        }

        .list-content.active {
            display: block;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        .data-table th, .data-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .data-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .data-table tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-badge.active {
            background: #e3fcef;
            color: #0a6c3b;
        }

        .action-icon {
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 5px;
            margin: 0 3px;
            transition: color 0.3s;
        }

        .action-icon:hover {
            color: #4e73df;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h2 {
            color: #4e73df;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .user-management-page {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
            z-index: 1000;
            padding: 20px;
            overflow-y: auto;
        }

        .user-management-page.active {
            display: block;
        }

        .user-management-page .header {
            margin-bottom: 30px;
            padding: 15px 20px;
        }

        .user-management-page .page-title {
            font-size: 28px;
            color: #4e73df;
            margin-bottom: 60px;
            margin-top: 120px;
            text-align: center;
        }

        .user-management-page .buttons-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .user-management-page .action-btn {
            padding: 15px 30px;
            font-size: 18px;
            min-width: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-right: 20px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .user-management-page .action-btn:hover {
            background: #2e59d9;
        }

        .user-management-page .back-to-dashboard {
            padding: 8px 15px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
            margin-bottom: 20px;
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .user-management-page .back-to-dashboard:hover {
            background: #2e59d9;
        }

        .user-management-page .list-content {
            display: none;
            margin-top: 30px;
            width: 100%;
            max-width: 1000px;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        .user-management-page .list-content.active {
            display: block;
        }
        
        .user-management-page .list-content h3 {
            color: #4e73df;
            font-size: 22px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
        }
        .schedule-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}
.schedule-container.active 
{
    display: block;
}

.schedule-container h1 {
    text-align: center;
    font-size: 3rem;
    margin-bottom: 40px;
}

.schedule-grid {
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

.schedule-card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.schedule-card:hover {
    transform: translateY(-5px);
}

.schedule-card .time {
    color: #ff7800;
    font-size: 1.6rem;
    font-weight: bold;
    margin-bottom: 10px;
}

.schedule-card h3 {
    font-size: 1.8rem;
    margin-bottom: 10px;
    color: #2E59D9;
}

.schedule-card p {
    font-size: 1.4rem;
    color: #666;
    margin-bottom: 10px;
}

.schedule-card .venue {
    display: block;
    font-size: 1.3rem;
    color: #888;
    font-style: italic;
}

.schedule-section {
    min-height: 100vh;
    background: #f9f9f9;
    padding: 20px;
}

.schedule-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.title-with-back {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.title-with-back h1 {
    font-size: 9rem;
    color: #2E59D9;
}
.schedule-table {
    width: 100%;
    overflow-x: auto;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    background: #fff;
}

.schedule-table table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    font-size: 1rem;
}

.schedule-table th,
.schedule-table td {
    padding: 15px;
    text-align: center;
    border: 2px solid #000;
}
.schedule-table td
{
    border-right: 2px solid #000;
    border-bottom: 2px solid #000;
}

.schedule-table th {
    background-color: #2E59D9;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 1rem;
    letter-spacing: 0.5px;
}

.schedule-table tr:hover {
    background-color: #f5f5f5;
}

.schedule-table td:first-child {
    color: #130f40;
    font-weight: bold;
    padding-left: 30px;
}

@media screen and (max-width: 768px) {
    .schedule-table {
        overflow-x: auto;
    }
    
    .schedule-table table {
        min-width: 800px;
    }
    
    .title-with-back {
        flex-direction: column;
        gap: 15px;
    }
    
    .title-with-back h1 {
        font-size: 2.5rem;
    }
}
    </style>
</head>
<body>

    <div class="dashboard" id="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div>
                        <h2>Event Auro</h2>
                        <p>Admin Dashboard</p>
                    </div>
                </div>
            </div>
            <div class="nav-menu">
                <a href="#" class="nav-item active" onclick="showContent('dashboard-content')">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="nav-item" onclick="showUserManagementPage()">
                    <i class="fas fa-users"></i>
                    <span>User Management</span>
                </a>
                <a href="#" class="nav-item" onclick="showEvents()">
                    <i class="fas fa-calendar-alt"></i>
                    <span>View Events</span>
                </a>
                <a href="#" class="nav-item" onclick="showReports()">
                    <i class="fas fa-chart-bar"></i>
                    <span>View Reports</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <a href="php/logout.php" class="logout-btn">
                    <i class='bx bx-log-out'></i> Logout</a>
                </div>
            </div>
            <div class="welcome-section">
                <h2>Welcome to Admin Dashboard</h2>
                <p>Manage your events and users from this centralized dashboard.</p>
                <div class="menu-grid">
                    <div class="menu-card" onclick="showUserManagementPage()">
                        <div class="menu-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>User Management</h3>
                        <p>Manage user accounts and permissions</p>
                    </div>
                    <div class="menu-card" onclick="showEvents()">
                        <div class="menu-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3>View Events</h3>
                        <p>View and manage all events</p>
                    </div>
                    <div class="menu-card" onclick="showReports()">
                        <div class="menu-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h3>View Reports</h3>
                        <p>Access analytics and reports</p>
                    </div>
                </div>
            </div>

            <!-- View Events Content -->
            <div id="view-events" class="content-section">
                <button class="back-btn" onclick="showDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
                <h2>View Events</h2>
                <div class="events-list">
                    <!-- Events content will be loaded here -->
                    <p>Events management features coming soon...</p>
                </div>
            </div>

            <!-- View Reports Content -->
            <div id="view-reports" class="content-section">
                <button class="back-btn" onclick="showDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
                <h2>View Reports</h2>
                <div class="reports-list">
                    <!-- Reports content will be loaded here -->
                    <p>Reports and analytics features coming soon...</p>
                </div>
            </div>
        </div>
    </div>






    <!-- User Management Page (Full Screen) -->
    <div id="user-management-page" class="user-management-page">
        <button class="back-to-dashboard" onclick="showDashboard()">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </button>
        <h1 class="page-title">User Management</h1>
        
        <div class="buttons-container">
            <button class="action-btn" onclick="showUserList()">
                <i class="fas fa-users"></i> User List
            </button>
            <button class="action-btn" onclick="showParticipantList()">
                <i class="fas fa-user-friends"></i> Participant List
            </button>
        </div>   
        <!-- User List Content -->
        <div id="user-list-content" class="list-content">
            <h3>User List</h3>
            <!-- Table removed as requested -->
        </div>
        <!-- Participant List Content -->
        <div id="participant-list-content" class="list-content">
            <h3>Participant List</h3>
            <!-- Table removed as requested -->
        </div>
    </div>

    

    <!-- Participants list page  -->

    <div class="schedule-container" id="participantslist" style="display: none;">
            <div class="title-with-back">
                <h1 style="font-size: 3rem;margin-left: 400px;margin-top: 40px;font-family: 'Beatrix Antiqua', sans-serif;">Event Participants</h1>
                <button class="back-btn" onclick="BackUsermanagement()" style="padding: 15px 25px;margin-right: 50px;background:#2E59D9;">
                <i class='bx bx-arrow-back'></i>  Back
                </button>
            </div>
            <div class="schedule-table" style="margin-left: -30px;">
                <?php
                        include("php/config.php");
                        $query = "SELECT * FROM `registration`";
                        $result = mysqli_query($db, $query);
                        $numrow = mysqli_num_rows($result);
                        if($numrow>0)
                        {
                            echo '<table class="eventresult">';
                            echo '<tr>';
                            echo '<th>S.NO</th>';
                            echo '<th>Student Name</th>';
                            echo '<th>Department Name</th>';
                            echo '<th>College Name</th>';
                            echo '<th>Email</th>';
                            echo '<th>Phone Number</th>';
                            echo '<th>Event Name</th>';
                            echo '</tr>';
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $row['ID'] . '</td>';
                                echo '<td>' . $row['Studentname'] . '</td>';
                                echo '<td>' . $row['Departmentname'] . '</td>';
                                echo '<td>' . $row['Collegename'] . '</td>';
                                echo '<td>' . $row['Email'] . '</td>';
                                echo '<td>' . $row['Phonenumber'] . '</td>';
                                echo '<td>' . $row['Event'] . '</td>';
                                echo '</tr>';
                            }
                            echo '</table>';

                        }else{
                            echo 'Record not found';
                        }
                    ?>
            </div>
    </div>

    <!-- Event page  -->

    <div class="schedule-container" id="viewevent" style="display: none;">
            <div class="title-with-back">
                <h1 style="font-size: 3rem;margin-left: 350px;margin-top: 40px;font-family: 'Beatrix Antiqua', sans-serif;">Event Schedule</h1>
                <button class="back-btn" onclick="showDashboard()" style="padding: 15px 25px;margin-right: 50px;background:#2E59D9;">
                    <i class="bx bx-arrow-back"></i> Back
                </button>
            </div>
            <div class="schedule-table">
                <?php
                    include("php/config.php");

                    $query = "SELECT ID,Eventname,Eventorganizer,Eventcode,Eventdate,Eventlocation,Eventstartingtime,Eventendingtime,Maximumparticipants FROM `events`";

                    $result = mysqli_query($db, $query);
                    $numrow = mysqli_num_rows($result);
                    if($numrow>0)
                    {
                        echo '<table class="eventresult">';
                        echo '<tr>';
                        echo '<th>S.NO</th>';
                        echo '<th>Event Name</th>';
                        echo '<th>Event Organizer</th>';
                        echo '<th>Event Code</th>';
                        echo '<th>Event Date</th>';
                        echo '<th>Event Location</th>';
                        echo '<th>Starting Time</th>';
                        echo '<th>Ending Time</th>';
                        echo '<th>Maximum Participants</th>';
                        echo '</tr>';
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td>' . $row['ID'] . '</td>';
                            echo '<td>' . $row['Eventname'] . '</td>';
                            echo '<td>' . $row['Eventorganizer'] . '</td>';
                            echo '<td>' . $row['Eventcode'] . '</td>';
                            echo '<td>' . $row['Eventdate'] . '</td>';
                            echo '<td>' . $row['Eventlocation'] . '</td>';
                            echo '<td>' . $row['Eventstartingtime'] . '</td>';
                            echo '<td>' . $row['Eventendingtime'] . '</td>';
                            echo '<td>' . $row['Maximumparticipants'] . '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';

                    }else{
                        echo 'Record not found';
                    }
                ?>
            </div>
        </div>

        <!-- Report Page  -->

        <div class="schedule-container" id="user-Feedbacks" style="display: none;">
            <div class="title-with-back">
                <h1 style="font-size: 3rem;margin-left: 400px;margin-top: 40px;font-family: 'Beatrix Antiqua', sans-serif;">Users Reports</h1>
                <button class="back-btn" onclick="showDashboard()" style="padding: 15px 25px;margin-right: 50px;background:#2E59D9;">
                <i class='bx bx-arrow-back'></i>  Back
                </button>
            </div>
            <div class="schedule-table" style="margin-left: -30px;">
                <?php
                    include("php/config.php");
                    $feedbackquery = "SELECT ID,Collegename,Location,Email,Reports FROM `reports`";
                    $feedbackresult = mysqli_query($db, $feedbackquery);
                    $feedbacknumrow = mysqli_num_rows($feedbackresult);
                    if($feedbacknumrow>0)
                    {
                        echo '<table class="eventresult">';
                        echo '<tr>';
                        echo '<th>S.NO</th>';
                        echo '<th>College Name</th>';
                        echo '<th>Location</th>';
                        echo '<th>Email</th>';
                        echo '<th>Reports</th>';
                        echo '</tr>';
                        while ($rows = mysqli_fetch_assoc($feedbackresult)) {
                            echo '<tr>';
                            echo '<td>' . $rows['ID'] . '</td>';
                            echo '<td>' . $rows['Collegename'] . '</td>';
                            echo '<td>' . $rows['Location'] . '</td>';
                            echo '<td>' . $rows['Email'] . '</td>';
                            echo '<td>' . $rows['Reports'] . '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';

                    }else{
                        echo 'Record not found';
                    }
                ?>
            </div>
        </div>


    <script>
        // Check if user is logged in
        // document.addEventListener('DOMContentLoaded', function() {
        //     const currentUser = localStorage.getItem('currentUser');
        //     if (!currentUser) {
        //         // window.location.href = 'index.html';
        //     } else {
        //         document.getElementById('adminName').textContent = currentUser;
        //     }
        // });

        // function logout() {
        //     localStorage.removeItem('currentUser');
        //     // window.location.href = 'index.html';
        // }

        function showContent(sectionId) {
            // Hide user management page
            document.getElementById('user-management-page').classList.remove('active');
            
            // Show sidebar and main content
            document.querySelector('.sidebar').style.display = 'block';
            document.querySelector('.main-content').style.display = 'block';
            
            // Hide all content sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show welcome section only for dashboard
            if (sectionId === 'dashboard-content') {
                document.querySelector('.welcome-section').style.display = 'block';
                document.getElementById(sectionId).classList.add('active');
            } else {
                document.querySelector('.welcome-section').style.display = 'none';
                document.getElementById(sectionId).classList.add('active');
            }
            
            // Update active nav item
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Set the active nav item based on the section
            if (sectionId === 'dashboard-content') {
                document.querySelector('.nav-item:nth-child(1)').classList.add('active');
            } else if (sectionId === 'view-events') {
                document.querySelector('.nav-item:nth-child(3)').classList.add('active');
            } else if (sectionId === 'view-reports') {
                document.querySelector('.nav-item:nth-child(4)').classList.add('active');
            }
        }

        // Logout button functionality
document.querySelector('.logout-btn').addEventListener('click', function() {
    // Add your logout logic here
    alert('Logging out...');
});

        function showDashboard() {
            document.getElementById('user-management-page').style.display = 'none';
            document.getElementById('viewevent').style.display = 'none';
            document.getElementById('user-Feedbacks').style.display = 'none';
            document.getElementById('dashboard').style.display = 'block';
            // Hide user management page
            // document.getElementById('user-management-page').classList.remove('active');
            
            // // Show sidebar and main content
            // document.querySelector('.sidebar').style.display = 'block';
            // document.querySelector('.main-content').style.display = 'block';
            
            // // Hide all content sections
            // document.querySelectorAll('.content-section').forEach(section => {
            //     section.classList.remove('active');
            // });
            
            // // Show welcome section
            // document.querySelector('.welcome-section').style.display = 'block';
            // document.getElementById('dashboard-content').classList.add('active');
            
            // // Update active nav item
            // document.querySelectorAll('.nav-item').forEach(item => {
            //     item.classList.remove('active');
            // });
            // document.querySelector('.nav-item:nth-child(1)').classList.add('active');
        }

        function showUserManagementPage() {

            document.getElementById('user-management-page').style.display = 'block';
            document.getElementById('dashboard').style.display = 'none';
        }

        function showUserList() {
            document.getElementById('participantslist').style.display = 'block';
            document.getElementById('user-management-page').style.display = 'none';
        }

        function showParticipantList() {
            document.getElementById('participantslist').style.display = 'block';
            document.getElementById('user-management-page').style.display = 'none';
        }
        function BackUsermanagement() {
            document.getElementById('participantslist').style.display = 'none';
            document.getElementById('user-management-page').style.display = 'block';
        }

        function showEvents() {
            document.getElementById('viewevent').style.display = 'block';
            document.getElementById('dashboard').style.display = 'none';
        }

        function showReports() {
            document.getElementById('user-Feedbacks').style.display = 'block';
            document.getElementById('dashboard').style.display = 'none';
        }
    </script>
</body>
</html>





