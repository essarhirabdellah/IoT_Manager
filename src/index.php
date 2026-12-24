<?php
session_start();
include('./conctions.php');
include('./qouries.php');

$result_all = mysqli_query($con, $Query_select_devices);
$result_online = mysqli_query($con, $Query_select_devices_online);
$result_offline = mysqli_query($con, $Query_select_devices_offline);
$result_UnderMaintenance = mysqli_query($con, $Query_select_devices_UnderMaintenance);





?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Manager · Device Dashboard</title>
    <!-- Bootstrap 5 CDN + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* small custom touches to match the project's clean interface */
        body {
            background-color: #f4f7fc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .sidebar {
            background: #0b2d4e;
            min-height: 100vh;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            border-radius: 8px;
            margin-bottom: 4px;
            padding: 10px 16px;
            transition: all 0.15s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .brand-logo {
            font-weight: 600;
            letter-spacing: 0.5px;
            color: white;
            padding: 1rem 1rem 0.5rem;
            font-size: 1.4rem;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.03);
            transition: transform 0.1s;
        }
        .stat-card {
            border-left: 6px solid;
        }
        .stat-card.online { border-left-color: #2ecc71; }
        .stat-card.offline { border-left-color: #e74c3c; }
        .stat-card.maintenance { border-left-color: #f39c12; }
        .badge-status {
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
        }
        .badge-online { background: #d4f5e0; color: #1e7e34; }
        .badge-offline { background: #fde2e2; color: #b02a37; }
        .badge-maintenance { background: #fff3cd; color: #b45f06; }
        .table th {
            font-weight: 600;
            color: #2c3e50;
            border-bottom-width: 1px;
        }
        .btn-action {
            padding: 0.25rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 30px;
        }
        .filter-bar {
            background: white;
            border-radius: 16px;
            padding: 1rem 1.25rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }
        .empty-row td {
            text-align: center;
            padding: 2rem;
            color: #7b8a9b;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row g-0">
            <!-- SIDEBAR — navigation menu (matches “Dashboard” + “View equipment”) -->
            <div class="col-12 col-md-3 col-lg-2 sidebar d-flex flex-column p-3">
                <div class="brand-logo mb-3">
                    <i class="bi bi-cpu me-2"></i>IoT Manager
                </div>
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="#" class="nav-link active" aria-current="page">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="bi bi-table"></i> View equipment
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/add_eq.php" class="nav-link">
                            <i class="bi bi-plus-circle"></i> Add equipment
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <hr class="text-light opacity-25">
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="bi bi-geo-alt"></i> Locations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="bi bi-people"></i> Groups
                        </a>
                    </li>
                </ul>
                <div class="pt-3 mt-3 border-top border-light border-opacity-10">
                    <a href="#" class="nav-link text-white-50">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </div>
            </div>

            <!-- MAIN CONTENT – Dashboard + device list -->
            <div class="col-12 col-md-9 col-lg-10 p-4">
                <!-- Page header + welcome -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-semibold text-secondary">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </h1>
                    <div>
                        <span class="text-muted small"><i class="bi bi-person-circle me-1"></i>Admin</span>
                    </div>
                </div>

                <!-- DASHBOARD CARDS – total + status counts (exactly as in functional needs) -->
                <div class="row mb-4 g-3">
                    <!-- Total devices -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card stat-card h-100 py-3 px-2 border-start border-4 border-primary">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-secondary small text-uppercase fw-semibold">Total devices</span>
                                    <h2 class="display-6 fw-bold mt-1 mb-0"><?php
                                    echo mysqli_num_rows($result_all);
                                    ?></h2>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-hdd-stack fs-2 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Online -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card stat-card online h-100 py-3 px-2">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-secondary small text-uppercase fw-semibold">Online</span>
                                    <h2 class="display-6 fw-bold mt-1 mb-0">
                                        <?php
                                          echo mysqli_num_rows($result_online);

                                        ?>
                                    </h2>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-wifi fs-2 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Offline -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card stat-card offline h-100 py-3 px-2">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-secondary small text-uppercase fw-semibold">Offline</span>
                                    <h2 class="display-6 fw-bold mt-1 mb-0"><?php
                                          echo mysqli_num_rows($result_offline);
                                    ?></h2>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-wifi-off fs-2 text-danger"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Under maintenance -->
                    <div class="col-md-3 col-sm-6">
                        <div class="card stat-card maintenance h-100 py-3 px-2">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-secondary small text-uppercase fw-semibold">Under maintenance</span>
                                    <h2 class="display-6 fw-bold mt-1 mb-0">
                                        <?php
                                          echo mysqli_num_rows($result_UnderMaintenance);
                                    ?>
                                    </h2>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-tools fs-2 text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEARCH & FILTER BAR (filter by status or search by name using $_GET) -->
                <div class="filter-bar mb-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small text-secondary">Search by name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0" placeholder="Device name...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-secondary">Filter by status</label>
                            <select class="form-select">
                                <option value="" selected>All states</option>
                                <option value="Online">Online</option>
                                <option value="Offline">Offline</option>
                                <option value="Under maintenance">Under maintenance</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel me-2"></i>Apply filters
                            </button>
                        </div>
                    </div>
                </div>

                <!-- DEVICE TABLE (Read) – name, serial, status, location, actions -->
                <div class="card p-0 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Serial number</th>
                                    <th>Status</th>
                                    <th>Location</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Row 1 -->
                                 <?php 
                                 $result_devices_info = mysqli_query($con, $Query_select_devices_info);
                                 for($i=0;$i < mysqli_num_rows($result_devices_info);$i++){
                                         $row = mysqli_fetch_row($result_devices_info);
                                         if ($row[3] == 'Online') {
                                             $stute_html_elm = "<td><span class=\"badge-status badge-online\"><i class=\"bi bi-circle-fill me-1 small\"></i>Online</span></td>";
                                         }
                                         elseif ($row[3] == 'Offline') {
                                             $stute_html_elm = "
                                    <td><span class=\"badge-status badge-offline\"><i class=\"bi bi-circle-fill me-1 small\"></i>Offline</span></td>
                                             ";
                                            
                                         }
                                         elseif ($row[3] == 'Under maintenance') {
            
                                              $stute_html_elm = "
                                    <td><span class=\"badge-status badge-maintenance\"><i class=\"bi bi-circle-fill me-1 small\"></i>Under maintenance</span></td>
                                              ";
                                         }
                                       echo "<td class=\"fw-semibold\">$row[1]</td>
                                        <td><code>$row[2]</code></td>
                                        $stute_html_elm
                                        <td>$row[4]</td>
                                        <td class=\"text-end\">
                                        <a href='/update_from.php?id=$row[0]' class=\"btn btn-sm btn-outline-secondary btn-action me-1\" title=\"Edit\"><i class=\"bi bi-pencil-square\"></i></a>
                                        <a href=\"\" class=\"btn btn-sm btn-outline-danger btn-action\" title=\"Delete\"><i class=\"bi bi-trash3\"></i></a>
                                    </td>
                                 </tr>";
                                        
                                       
                                 };
                                 ?> 
                                   
                                
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination and count hint (clean, optional) -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="text-secondary small">Showing 5 of 24 devices</span>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>

                <!-- FOOTER (shared file in real project) -->
                <footer class="mt-5 pt-3 text-center text-muted small border-top">
                    <i class="bi bi-database me-1"></i> IoT Manager · Brief 1 – CRUD & Dashboard
                </footer>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS bundle (optional for dropdowns etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</html>