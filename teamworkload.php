<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Workload - Make-It-All</title>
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
            border-radius: 12px;
            padding: 40px 35px;
            margin-bottom: 1.5rem;
            border: 1px solid #FFD700;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1.25rem;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 0.5rem;
        }

        .form-select, .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s;
        }

        .form-select:focus, .form-control:focus {
            border-color: #daa520;
            box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.25);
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
            background-color: #c99a1e;
            color: #1a1a1a;
        }

        /* Team Member Rows */
        .team-member-row {
            background: #F0F7F7;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s;
        }

        .team-member-row:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
            border-color: #daa520;
        }

        .team-member-row strong {
            color: #1a1a1a;
            font-size: 1rem;
            font-weight: 600;
        }

        .team-member-row small {
            color: #666;
            font-size: 0.875rem;
            font-family: 'Inter', sans-serif;
        }

        /* Workload Indicators */
        .workload-indicator {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
        }

        .workload-high {
            background-color: #dc3545;
        }

        .workload-medium {
            background-color: #ffc107;
            color: #1a1a1a;
        }

        .workload-low {
            background-color: #28a745;
        }

        /* Text Utilities */
        .text-muted {
            color: #6c757d !important;
        }

        .text-end strong {
            color: #1a1a1a;
            font-weight: 600;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dashboard-header {
                padding: 30px 25px;
            }

            .filter-section {
                padding: 30px 25px;
            }

            .team-member-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .text-end {
                text-align: left !important;
                display: flex;
                gap: 1rem;
            }

            .workload-indicator {
                width: 45px;
                height: 45px;
                font-size: 1rem;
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
                        <a class="nav-link active" href="teamworkload.php">Team Workload</a>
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

    <div class="container">
        <div class="dashboard-header">
            <h1>Team Workload Overview</h1>
            <p>Monitor team member assignments and task distribution across active projects</p>
        </div>

        <!-- Statistics Row -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Total Team Members</div>
                    <div class="stat-number">12</div>
                    <small>Across all active projects</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Total Tasks</div>
                    <div class="stat-number">8</div>
                    <small>Currently assigned</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">Avg. Tasks/Person</div>
                    <div class="stat-number">1.2</div>
                    <small>Per team member</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-label">High Workload</div>
                    <div class="stat-number">1</div>
                    <small>Members with 2+ tasks</small>
                </div>
            </div>
        </div>

        <!-- Filter and Search Section -->
        <div class="filter-section">
            <h5 class="section-title">Filter and Search Team Members</h5>
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="workloadFilter" class="form-label">Filter by Workload</label>
                    <select class="form-select" id="workloadFilter">
                        <option selected>All Team Members</option>
                        <option>High Workload Only</option>
                        <option>Available Capacity</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="workloadSort" class="form-label">Sort by</label>
                    <select class="form-select" id="workloadSort" onchange="sortTeamMembers()">
                        <option value="high-to-low" selected>Tasks: High to Low</option>
                        <option value="low-to-high">Tasks: Low to High</option>
                        <option value="alphabetical">Alphabetical</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="searchInput" class="form-label">Search Team Member</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Enter name...">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-custom w-100" onclick="applyFilters()">Apply Filters</button>
                </div>
            </div>
        </div>

        <!-- Team Members List -->
        <div>
            <h5 class="section-title">Team Members</h5>
            <div id="teamMemberList">
                <!--Noah Andersen -->
                <div class="team-member-row" data-tasks="12" data-name="Noah Andersen">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-high me-3">
                            3
                        </div>
                        <div>
                            <strong>Noah Andersen</strong><br>
                            <small class="text-muted">Full Stack Developer</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>2</strong> <small class="text-muted">projects</small></div>
                        <div><strong>3</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                <!-- Layla Rahman -->
                <div class="team-member-row" data-tasks="12" data-name="Layla Rahman">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-high me-3">
                            3
                        </div>
                        <div>
                            <strong>Layla Rahman</strong><br>
                            <small class="text-muted">Database Administrator</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>2</strong> <small class="text-muted">projects</small></div>
                        <div><strong>3</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                <!-- Zoe Mitchell  -->
                <div class="team-member-row" data-tasks="12" data-name="Zoe Mitchell ">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-high me-3">
                            3
                        </div>
                        <div>
                            <strong>Rachel Green</strong><br>
                            <small class="text-muted">Data Analyst</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>2</strong> <small class="text-muted">projects</small></div>
                        <div><strong>3</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                <!-- Ben Carter -->
                <div class="team-member-row" data-tasks="1" data-name="Ben Carter">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-medium me-3">
                            1
                        </div>
                        <div>
                            <strong>Ben Carter</strong><br>
                            <small class="text-muted">Backend Developer</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>1</strong> <small class="text-muted">projects</small></div>
                        <div><strong>1</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                <!-- Amelia Hughes -->
                <div class="team-member-row" data-tasks="1" data-name="Amelia Hughes">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-medium me-3">
                            1
                        </div>
                        <div>
                            <strong>Amelia Hughes</strong><br>
                            <small class="text-muted">Backend Developer</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>1</strong> <small class="text-muted">projects</small></div>
                        <div><strong>1</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                <!-- Jack Peterson -->
                <div class="team-member-row" data-tasks="1" data-name="Tom Wilson">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-medium me-3">
                            1
                        </div>
                        <div>
                            <strong>Tom Wilson</strong><br>
                            <small class="text-muted">DevOps Engineer</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>1</strong> <small class="text-muted">projects</small></div>
                        <div><strong>1</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                <!-- Aaron Brooks  -->
                <div class="team-member-row" data-tasks="1" data-name="Aaron Brooks ">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-medium me-3">
                            1
                        </div>
                        <div>
                            <strong>Aaron Brooks </strong><br>
                            <small class="text-muted">Mobile Engineer</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>1</strong> <small class="text-muted">project</small></div>
                        <div><strong>1</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                <!-- Tom Harris -->
                <div class="team-member-row" data-tasks="1" data-name="Tom Harris ">
                    <div class="d-flex align-items-center">
                        <div class="workload-indicator workload-medium me-3">
                            1
                        </div>
                        <div>
                            <strong>Tom Harris</strong><br>
                            <small class="text-muted">UI/UX Designer</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div><strong>1</strong> <small class="text-muted">project</small></div>
                        <div><strong>1</strong> <small class="text-muted">tasks</small></div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function sortTeamMembers() {
            const sortOrder = document.getElementById('workloadSort').value;
            const teamList = document.getElementById('teamMemberList');
            const members = Array.from(teamList.children);
            
            members.sort((a, b) => {
                if (sortOrder === 'alphabetical') {
                    const aName = a.getAttribute('data-name');
                    const bName = b.getAttribute('data-name');
                    return aName.localeCompare(bName);
                } else {
                    const aValue = parseInt(a.getAttribute('data-tasks'));
                    const bValue = parseInt(b.getAttribute('data-tasks'));
                    
                    if (sortOrder === 'high-to-low') {
                        return bValue - aValue;
                    } else {
                        return aValue - bValue;
                    }
                }
            });
            
            teamList.innerHTML = '';
            members.forEach(member => teamList.appendChild(member));
        }

        function applyFilters() {
            const workloadFilter = document.getElementById('workloadFilter').value;
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const teamList = document.getElementById('teamMemberList');
            const members = Array.from(teamList.children);
            
            members.forEach(member => {
                const tasks = parseInt(member.getAttribute('data-tasks'));
                const name = member.getAttribute('data-name').toLowerCase();
                let showMember = true;
                
                // Apply workload filter
                if (workloadFilter === 'High Workload Only' && tasks < 12) {
                    showMember = false;
                } else if (workloadFilter === 'Available Capacity' && tasks >= 6) {
                    showMember = false;
                }
                
                // Apply search filter
                if (searchValue && !name.includes(searchValue)) {
                    showMember = false;
                }
                
                member.style.display = showMember ? 'flex' : 'none';
            });
        }

        // Allow search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
    </script>
</body>
</html>