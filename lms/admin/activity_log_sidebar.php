     <div class="span3" id="sidebar">
   <div class="sidebar" id="sidebar">
    <div class="logo-section">
        <h4><i class="fas fa-graduation-cap"></i> LMS Admin</h4>
    </div>
    
    <div class="search-section">
        <input type="text" class="form-control" placeholder="Search menu...">
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="dashboard.php">
                <span class="icon"><i class="fas fa-tachometer-alt"></i></span>
                <span class="title">Dashboard</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#academicMenu">
                <span class="icon"><i class="fas fa-book-open"></i></span>
                <span class="title">Academic</span>
                <span class="arrow"><i class="fas fa-chevron-down"></i></span>
            </a>
            <div class="collapse" id="academicMenu">
                <ul class="nav flex-column sub-menu">
                    <li><a href="subjects.php">Subjects</a></li>
                    <li><a href="class.php">Classes</a></li>
                    <li><a href="department.php">Departments</a></li>
                </ul>
            </div>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#userMenu">
                <span class="icon"><i class="fas fa-user-friends"></i></span>
                <span class="title">Users</span>
                <span class="arrow"><i class="fas fa-chevron-down"></i></span>
            </a>
            <div class="collapse" id="userMenu">
                <ul class="nav flex-column sub-menu">
                    <li><a href="students.php">Students</a></li>
                    <li><a href="teachers.php">Teachers</a></li>
                    <li><a href="admin_user.php">Admins</a></li>
                </ul>
            </div>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#contentMenu">
                <span class="icon"><i class="fas fa-file"></i></span>
                <span class="title">Content</span>
                <span class="arrow"><i class="fas fa-chevron-down"></i></span>
            </a>
            <div class="collapse" id="contentMenu">
                <ul class="nav flex-column sub-menu">
                    <li><a href="downloadable.php">Materials</a></li>
                    <li><a href="assignment.php">Assignments</a></li>
                    <li><a href="content.php">Pages</a></li>
                </ul>
            </div>
        </li>
        
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="collapse" href="#logsMenu">
                <span class="icon"><i class="fas fa-clipboard-list"></i></span>
                <span class="title">Logs & Reports</span>
                <span class="arrow"><i class="fas fa-chevron-down"></i></span>
            </a>
            <div class="collapse show" id="logsMenu">
                <ul class="nav flex-column sub-menu">
                    <li><a class="active" href="activity_log.php">Activity Log</a></li>
                    <li><a href="user_log.php">User Log</a></li>
                </ul>
            </div>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="school_year.php">
                <span class="icon"><i class="fas fa-calendar"></i></span>
                <span class="title">School Year</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="calendar_of_events.php">
                <span class="icon"><i class="fas fa-calendar-check"></i></span>
                <span class="title">Events Calendar</span>
            </a>
        </li>
        
        <li class="nav-item mt-auto">
            <div class="nav-link profile-section">
                <img src="profile.jpg" class="profile-img" alt="Profile">
                <div>
                    <span class="profile-name">Admin User</span>
                    <small class="profile-email">admin@school.edu</small>
                </div>
            </div>
        </li>
    </ul>
</div>