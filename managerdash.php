<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Make-It-All</title>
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
max-height:80px;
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
border:1px solid #FFD700;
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
            margin-bottom: 10;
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

        /* Project Cards */
        .project-card {
            background: #F0F7F7;
            border-radius: 12px;
            padding: 40px 35px;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: box-shadow 0.2s;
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

        .status-active {
            background-color: #28a745;
            color: white;
        }

        .status-completed {
            background-color: #6c757d;
            color: white;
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

        .bg-warning {
            background-color: #ffc107 !important;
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
        }

        .task-item:hover {
            border-color: #daa520;
        }

        .task-item.completed {
            background-color: #f8f9fa;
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

        /* Chart Container */
        .chart-container {
            background: #fff;
            padding: 40px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .chart-container h5 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.25rem;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .alert strong {
            font-weight: 600;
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

            .chart-container {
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
                        <a class="nav-link active" href="managerdash.php">Manager Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="teamworkload.php">Team Workload</a>
                    </li>
<li class="nav-item">
                        <a class="nav-link" href="completedproj.php">Completed Projects</a>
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

    <!-- Dashboard Content -->
    <div class="container">
        <!-- Header -->
        <div class="dashboard-header">
            <h1>Project Overview Dashboard</h1>
            <p>Track and manage all active projects, team assignments, and progress metrics</p>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Total Projects</div>
                    <div class="stat-number">3</div>
                    <small>1 Completed, 2 Active</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Total Tasks</div>
                    <div class="stat-number">8</div>
                    <small>5 Completed, 3 In Progress</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Team Members</div>
                    <div class="stat-number">7</div>
                    <small>Across all active projects</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Avg. Progress</div>
                    <div class="stat-number">56%</div>
                    <small>Overall completion rate</small>
                </div>
            </div>
        </div>

        <!-- Active Projects Section -->
        <div class="row">
            <div class="col-12">
                <h4 style="margin-bottom: 1.5rem;">Active Projects</h4>
                
                <!-- Project 1: Website Redesign -->

                <div class="project-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5>Mobile App Development</h5>
                            <div class="project-meta">
                                <div class="project-meta-item">
                                    <label>Team Leader</label>
                                    <span>Emma Williams</span>
                                </div>
                                <div class="project-meta-item">
                                    <label>Due Date</label>
                                    <span>Nov 23, 2025</span>
                                </div>
                                <div class="project-meta-item">
                                    <label>Status</label>
                                    <span class="status-badge status-active">Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-3" style="font-size: 0.9rem;">Complete overhaul of company website with modern design, improved UX, and mobile optimization.</p>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small style="font-family: 'Inter', sans-serif;"><strong>Progress: 33%</strong> (1 of 3 tasks completed)</small>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 33%"></div>
                        </div>
                    </div>
                    <div>
                        <label class="text-muted" style="font-size: 0.85rem; font-weight: 500; font-family: 'Inter', sans-serif;">Team Members Working on Tasks:</label>
                        <div class="project-employees">
                            <span class="employee-badge">Ben Carter (1 tasks)</span>
                            <span class="employee-badge">Amelia Hughes (1 tasks)</span>
                            <span class="employee-badge">Noah Andersen (2 tasks)</span>

                        </div>
                    </div>
                    <div class="task-list">
                        <h6>Recent Tasks:</h6>
                        
                        <div class="task-item completed">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6>UI Design Mockup</h6>
                                    <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Design and approve UI layout</p>
                                    <div class="task-assignees">
                                        <span class="assignee-badge">Ben Carter</span>
                                        <span class="assignee-badge">Noah Anderson</span>
                                    </div>
                                </div>
                                <span class="badge bg-success">Completed</span>
                            </div>
                        </div>
                        <div class="task-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6>Core Functionality Implementation</h6>
                                    <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Implement Mobile App Functionality</p>
                                    <div class="task-assignees">
                                        <span class="assignee-badge">Amelia Hughes</span>
                                    </div>
                                </div>
                                <small class="text-muted">Due: Nov 17</small>
                            </div>
                        </div>
                        <div class="task-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6>Testing</h6>
                                    <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Complete Testing of App Functions</p>
                                    <div class="task-assignees">
                                        <span class="assignee-badge">Ben Carter</span>
                                    </div>
                                </div>
                                <small class="text-muted">Due: Nov 23</small>
                            </div>
                        </div>
                    </div>
                </div>




                <!-- Project 2: E-commerce Platform -->
                <div class="project-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5>E-commerce Platform Integration</h5>
                            <div class="project-meta">
                                <div class="project-meta-item">
                                    <label>Team Leader</label>
                                    <span>Lisa Anderson</span>
                                </div>
                                <div class="project-meta-item">
                                    <label>Due Date</label>
                                    <span>Dec 2, 2025</span>
                                </div>
                                <div class="project-meta-item">
                                    <label>Status</label>
                                    <span class="status-badge status-active">Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-3" style="font-size: 0.9rem;">Integrate third-party e-commerce solution with payment processing and inventory management.</p>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small style="font-family: 'Inter', sans-serif;"><strong>Progress: 66%</strong> (2 of 3 tasks completed)</small>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 66%"></div>
                        </div>
                    </div>
                    <div>
                        <label class="text-muted" style="font-size: 0.85rem; font-weight: 500; font-family: 'Inter', sans-serif;">Team Members Working on Tasks:</label>
                        <div class="project-employees">
                            <span class="employee-badge">Zoe Mitchell (1 tasks)</span>
                            <span class="employee-badge">Aaron Brooks (1 tasks)</span>
                            <span class="employee-badge">Tom Harris (1 tasks)</span>
                            <span class="employee-badge">Noah Andersen (1 tasks)</span>
                        </div>
                    </div>
                    <div class="task-list">
                        <h6>Recent Tasks:</h6>
                        
                        <div class="task-item completed">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6>Set up stripe payment gateway</h6>
                                    <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Configure Stripe integration for secure payments</p>
                                    <div class="task-assignees">
                                        <span class="assignee-badge">Zoe Mitchell</span>
                                    </div>
                                </div>
                                <span class="badge bg-success">Completed</span>
                            </div>
                        </div>
                        <div class="task-item completed">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6>Design mobile checkout flow</h6>
                                    <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Create responsive UI for mobile checkout process</p>
                                    <div class="task-assignees">
                                        <span class="assignee-badge">Aaron Brooks</span>
                                        <span class="assignee-badge">Tom Harris</span>
                                    </div>
                                </div>
                                <span class="badge bg-success">Completed</span>
                            </div>
                        </div>
                        <div class="task-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6>Update inventory management system</h6>
                                    <p class="mb-0" style="font-size: 0.85rem; color: #6c757d;">Sync real-time inventory across platform</p>
                                    <div class="task-assignees">
                                        <span class="assignee-badge">Noah Andersen </span>
                                    </div>
                                </div>
                                <small class="text-muted">Due: Dec 2</small>
                            </div>
                        </div>
                    </div>
                </div>

                

                
            </div>
        </div>

        <!-- Insights Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="chart-container">
                    <h5 class="mb-3">Insights and Recommendations</h5>
                    <div class="alert alert-warning mb-2" role="alert">
                        <strong>Resource Alert:</strong> Michael Chen, David Kumar, and Rachel Green each have 12+ tasks. Consider redistributing work.
                    </div>
                    <div class="alert alert-info mb-2" role="alert">
                        <strong>Team Leader Performance:</strong> All active projects have assigned team leaders who can view and manage their respective project tasks.
                    </div>
                    <div class="alert alert-success mb-0" role="alert">
                        <strong>Completion Rate:</strong> 3 projects completed successfully in the last month. Database Migration Project at 82% and ahead of schedule.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>