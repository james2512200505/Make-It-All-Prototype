<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Projects - Make-It-All</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
          box-sizing: border-box;
          margin: 0;
          padding: 0;
        }

        body {
            background-color: #ffffff;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        /* Navbar Styling */
        .navbar {
            background-color: #cad0cf;
            border-bottom: 3px solid #FFD700;
            max-height: 80px;
        }

        .navbar-brand {
            font-weight: 700;
            color: white !important;
            font-size: 1.3rem;
            padding: 0.5rem 0;
        }

        .navbar-brand img {
            height: 40px;
            width: auto;
            transition: opacity 0.2s;
        }

        .navbar-brand:hover img {
            opacity: 0.8;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            padding: 0.5rem 1rem !important;
            font-size: 14px;
        }

        .nav-link:hover, .nav-link.active {
            color: #daa520!important;
        }

        .user-role-badge {
            background-color: #daa520;
            color: #1a1a1a;
            padding: 0.35rem 0.85rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 700;
            margin-right: 1rem;
        }

        .btn-outline-light {
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid #daa520;
            padding: 0.4rem 1rem;
            transition: all 0.2s;
        }

        .btn-outline-light:hover {
            background-color: #daa520;
            border-color: #daa520;
            color: #1a1a1a;
        }

        /* Dashboard Container */
        .container {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        /* Dashboard Header */
        .dashboard-header {
            background: #F0F7F7;
            padding: 40px 35px;
            border-radius: 12px;
            border: 1px solid #FFD700;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .dashboard-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 0px;
        }

        .dashboard-header p {
            color: #555;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            margin-bottom: 0;
        }

        /* Stat Cards */
        .stat-card {
            background: #F0F7F7;
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid #F6CF00;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            height: 100%;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-number {
            font-size: 2.25rem;
            font-weight: 700;
            margin: 0.5rem 0;
            color: #1a1a1a;
        }

        .stat-label {
            color: #555;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card small {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            color: #666;
        }

        /* Filter Section */
        .filter-section {
            background: #F0F7F7;
            padding: 40px 35px;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid #FFD700;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            color: #1a1a1a;
        }

        .btn-custom {
            background-color: #daa520;
            color: #1a1a1a;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-custom:hover {
            background-color: #000;
            color: white;
        }

        .form-select, .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            padding: 0.5rem 0.75rem;
            transition: border-color 0.2s;
        }

        .form-select:focus, .form-control:focus {
            border-color: #daa520;
            box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.25);
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 0.5rem;
        }

        /* Info Box */
        .info-box {
            background-color: #e3f2fd;
            border-left: 4px solid #1976d2;
            padding: 1.25rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .info-box p {
            margin: 0;
            color: #1565c0;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }

        /* Project Cards */
        .project-card {
            background: #F0F7F7;
            border-radius: 12px;
            padding: 40px 35px;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: box-shadow 0.2s;
            border-left: 4px solid #28a745;
        }

        .project-card:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .project-card h5 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1rem;
        }

        .project-meta {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .project-meta-item {
            display: flex;
            flex-direction: column;
        }

        .project-meta-item label {
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
            font-family: 'Inter', sans-serif;
        }

        .project-meta-item span {
            font-size: 14px;
            color: #1a1a1a;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
        }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
        }

        .status-completed {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        /* Progress Bar */
        .progress {
            height: 8px;
            border-radius: 8px;
            background-color: #e9ecef;
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 8px;
            transition: width 0.3s ease;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        /* Employee Badges */
        .project-employees {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .employee-badge {
            background-color: #f8f9fa;
            color: #1a1a1a;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid #ddd;
            font-family: 'Inter', sans-serif;
        }

        /* Task List */
        .task-list {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #ddd;
        }

        .task-list h6 {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .task-item {
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 0.75rem;
            background-color: #fff;
            transition: border-color 0.2s;
            border-left: 3px solid #28a745;
            opacity: 0.95;
        }

        .task-item:hover {
            border-color: #28a745;
        }

        .task-item h6 {
            font-size: 0.95rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 0.25rem;
            font-family: 'Inter', sans-serif;
        }

        .task-assignees {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .assignee-badge {
            background-color: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.6rem;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
        }

        .badge {
            padding: 0.35rem 0.65rem;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
        }

        /* Text Utilities */
        .text-muted {
            color: #6c757d !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .project-meta {
                flex-direction: column;
                gap: 0.75rem;
            }

            .dashboard-header {
                padding: 30px 25px;
            }

            .project-card {
                padding: 30px 25px;
            }

            .filter-section {
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="make it all logo.png" alt="Make-It-All Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="to-do-list.php">To Do List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="forums.php">Forums</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="managerdash.php">Manager Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="teamworkload.php">Team Workload</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="completedproj.php">Completed Projects</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text">
                            <span class="user-role-badge">Manager</span>
                            Rachel Green
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="btn btn-outline-light btn-sm ms-2">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h1>Completed Projects</h1>
            <p>View all successfully completed projects and their details</p>
        </div>

        <div class="info-box">
            <p><strong>Access Notice:</strong> Completed projects can only be viewed by managers and the project's former team leader. These projects are hidden from the main project list but remain accessible for reference.</p>
        </div>

        <!-- Statistics Row -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Completed Projects</div>
                    <div class="stat-number">1</div>
                    <small>Last 6 months</small>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Total Tasks Completed</div>
                    <div class="stat-number">2</div>
                    <small>Across all projects</small>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Average Completion Time</div>
                    <div class="stat-number">6</div>
                    <small>Weeks per project</small>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="row align-items-end g-3">
                <div class="col-md-3">
                    <label for="timeFilter" class="form-label">Filter by Time</label>
                    <select class="form-select" id="timeFilter">
                        <option selected>All Time</option>
                        <option>Last Month</option>
                        <option>Last 3 Months</option>
                        <option>Last 6 Months</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="leaderFilter" class="form-label">Filter by Leader</label>
                    <select class="form-select" id="leaderFilter">
                        <option selected>All Team Leaders</option>
                        <option>Lisa Anderson</option>
                        <option>Emma Williams</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="searchProject" class="form-label">Search Projects</label>
                    <input type="text" class="form-control" id="searchProject" placeholder="Enter project name...">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-custom w-100" onclick="applyFilters()">Apply Filters</button>
                </div>
            </div>
        </div>

        <h2 class="section-title">Project Archive</h2>

        <div id="projectList">
            
            <!-- Project 3: Internal Chat System -->
            <div class="project-card" data-date="2025-09-10" data-leader="Emma Williams" data-name="internal chat system">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5>Internal Chat System</h5>
                        <div class="project-meta">
                            <div class="project-meta-item">
                                <label>Team Leader</label>
                                <span>Emma Williams</span>
                            </div>
                            <div class="project-meta-item">
                                <label>Completed</label>
                                <span>Sep 10, 2025</span>
                            </div>
                            <div class="project-meta-item">
                                <label>Status</label>
                                <span class="status-badge status-completed">Completed</span>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-muted mb-3" style="font-size: 0.9rem;">Build real-time chat system for internal team communication with file sharing and notifications.</p>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small style="font-family: 'Inter', sans-serif;"><strong>Progress: 100%</strong> (2 of 2 tasks completed)</small>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
                <div>
                    <label class="text-muted" style="font-size: 0.85rem; font-weight: 500; font-family: 'Inter', sans-serif;">Team Members Who Worked on Tasks:</label>
                    <div class="project-employees">
                        <span class="employee-badge">Zoe Mitchell (2 tasks)</span>
                        <span class="employee-badge">Jack Peterson (1 tasks)</span>
                        <span class="employee-badge">Layla Rahman (2 tasks)</span>
                    </div>
                </div>
                <div class="task-list">
                    <h6>Sample Completed Tasks:</h6>
                    
                    <div class="task-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1;">
                                <h6>Implement WebSocket connection</h6>
                                <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Set up real-time messaging infrastructure</p>
                                <div class="task-assignees">
                                    <span class="assignee-badge">Zoe Mitchell</span>
                                    <span class="assignee-badge">Jack Peterson</span>
                                    <span class="assignee-badge">Layla Rahman</span>
                                </div>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                    </div>
                    <div class="task-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1;">
                                <h6>Build file upload feature</h6>
                                <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Enable document and image sharing in chats</p>
                                <div class="task-assignees">
                                    <span class="assignee-badge">Layla Rahman</span>
                                    <span class="assignee-badge">Zoe Mitchell</span>
                                </div>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                    </div>
                </div>
            </div>

            

            
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function applyFilters() {
            const timeFilter = document.getElementById('timeFilter').value;
            const leaderFilter = document.getElementById('leaderFilter').value;
            const searchValue = document.getElementById('searchProject').value.toLowerCase();
            const projectList = document.getElementById('projectList');
            const projects = Array.from(projectList.children);
            
            const now = new Date();
            let dateThreshold = new Date(0);
            
            if (timeFilter === 'Last Month') {
                dateThreshold = new Date(now.setMonth(now.getMonth() - 1));
            } else if (timeFilter === 'Last 3 Months') {
                dateThreshold = new Date(now.setMonth(now.getMonth() - 3));
            } else if (timeFilter === 'Last 6 Months') {
                dateThreshold = new Date(now.setMonth(now.getMonth() - 6));
            }
            
            projects.forEach(project => {
                const projectDate = new Date(project.getAttribute('data-date'));
                const projectLeader = project.getAttribute('data-leader');
                const projectName = project.getAttribute('data-name');
                let showProject = true;
                
                if (timeFilter !== 'All Time' && projectDate < dateThreshold) {
                    showProject = false;
                }
                
                if (leaderFilter !== 'All Team Leaders' && projectLeader !== leaderFilter) {
                    showProject = false;
                }
                
                if (searchValue && !projectName.includes(searchValue)) {
                    showProject = false;
                }
                
                project.style.display = showProject ? 'block' : 'none';
            });
        }

        document.getElementById('searchProject').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
    </script>
</body>
</html>