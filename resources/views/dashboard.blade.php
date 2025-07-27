<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetSync | Fleet Management Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56e4;
            --secondary: #06d6a0;
            --accent: #ff6b6b;
            --warning: #ffd166;
            --dark: #1e293b;
            --darker: #0f172a;
            --light: #f8fafc;
            --gray: #94a3b8;
            --sidebar-width: 280px;
            --header-height: 80px;
            --card-radius: 16px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: var(--light);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar - Dark Theme */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            height: 100vh;
            position: fixed;
            padding: 30px 0;
            z-index: 100;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        .logo {
            padding: 0 25px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .menu {
            padding: 25px 15px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: var(--transition);
            color: var(--gray);
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(67, 97, 238, 0.15);
            color: var(--light);
        }

        .menu-item i {
            width: 30px;
            font-size: 18px;
            transition: var(--transition);
        }

        .menu-item:hover i {
            transform: scale(1.1);
        }

        .menu-item span {
            font-size: 16px;
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        /* Header - Glassmorphism */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            height: var(--header-height);
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
            border-radius: var(--card-radius);
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .page-title h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .page-title p {
            color: var(--gray);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50px;
            padding: 10px 20px;
            transition: var(--transition);
        }

        .search-bar:focus-within {
            background: rgba(255, 255, 255, 0.15);
        }

        .search-bar input {
            border: none;
            background: transparent;
            padding: 5px 10px;
            width: 200px;
            outline: none;
            color: var(--light);
            font-size: 15px;
        }

        .search-bar input::placeholder {
            color: var(--gray);
        }

        .notification {
            position: relative;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            transition: var(--transition);
        }

        .notification:hover {
            background: rgba(67, 97, 238, 0.3);
        }

        .notification i {
            font-size: 18px;
        }

        .notification .badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: var(--accent);
            color: var(--darker);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 6px 15px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.08);
            transition: var(--transition);
        }

        .user-profile:hover {
            background: rgba(67, 97, 238, 0.3);
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .user-profile .name {
            font-weight: 600;
            font-size: 15px;
        }

        .login-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
        }

        .login-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        /* Cards */
        .card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border-radius: var(--card-radius);
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: rgba(67, 97, 238, 0.4);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--light);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: rgba(67, 97, 238, 0.2);
            color: var(--primary);
        }

        .card-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-footer {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: var(--secondary);
        }

        /* Stats Grid */
        .stats-grid {
            grid-column: span 3;
        }

        /* Charts */
        .chart-container {
            grid-column: span 6;
            height: 350px;
            display: flex;
            flex-direction: column;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
        }

        .chart-actions {
            display: flex;
            gap: 10px;
        }

        .chart-actions button {
            background: rgba(255, 255, 255, 0.08);
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            color: var(--gray);
            transition: var(--transition);
        }

        .chart-actions button:hover, .chart-actions button.active {
            background: var(--primary);
            color: white;
        }

        .chart-wrapper {
            flex: 1;
            position: relative;
        }

        /* Tables */
        .table-container {
            grid-column: span 6;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        th {
            font-weight: 600;
            color: var(--gray);
            font-size: 14px;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .status.active {
            background: rgba(6, 214, 160, 0.15);
            color: var(--secondary);
        }

        .status.warning {
            background: rgba(255, 209, 102, 0.15);
            color: var(--warning);
        }

        .status.danger {
            background: rgba(255, 107, 107, 0.15);
            color: var(--accent);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 25px;
            color: var(--gray);
            font-size: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 20px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: repeat(6, 1fr);
            }
            .stats-grid {
                grid-column: span 6;
            }
            .chart-container, .table-container {
                grid-column: span 12;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }
            .sidebar .logo-text, .sidebar .menu-item span {
                display: none;
            }
            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: repeat(1, 1fr);
            }
            .stats-grid, .chart-container, .table-container {
                grid-column: span 1;
            }
            .header {
                flex-direction: column;
                height: auto;
                padding: 20px;
                gap: 15px;
            }
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            .search-bar input {
                width: 100%;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card, .header {
            animation: fadeIn 0.6s ease-out;
        }

        .card:nth-child(2) { animation-delay: 0.1s; }
        .card:nth-child(3) { animation-delay: 0.2s; }
        .card:nth-child(4) { animation-delay: 0.3s; }
        .chart-container { animation-delay: 0.4s; }
        .table-container { animation-delay: 0.5s; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-truck"></i>
            </div>
            <div class="logo-text">FleetSync</div>
        </div>
        <div class="menu">
            <div class="menu-item active">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </div>
            <a href="{{ route('DriverManagement') }}" class="menu-item">          
             <i class="fas fa-users"></i>
            <span>Driver Management</span>
             </a>

            <div class="menu-item">
                <i class="fas fa-route"></i>
                <span>Trip & Routes</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-gas-pump"></i>
                <span>Fuel & Maintenance</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-file-invoice"></i>
                <span>Insurance</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-car-crash"></i>
                <span>Accident Reports</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-boxes"></i>
                <span>Inventory</span>
            </div>
            <div class="menu-item">
            <i class="fas fa-car"></i>
                <span>User Management</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="page-title">
                <h1>Fleet Dashboard</h1>
                <p>Monitor and manage your entire fleet in real-time</p>
            </div>
            <div class="header-actions">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search vehicles, drivers, trips...">
                </div>
                <div class="notification">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </div>
                <div class="user-profile">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Admin">
                    <div class="name">Admin User</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition-all">
        Logout
    </button>
</form>

            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Stats Cards -->
            <div class="card stats-grid">
                <div class="card-header">
                    <div class="card-title">Total Vehicles</div>
                    <div class="card-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                </div>
                <div class="card-value">42</div>
                <div class="card-footer">
                    <i class="fas fa-arrow-up"></i>
                    <span>15% from last month</span>
                </div>
            </div>
            
            <div class="card stats-grid">
                <div class="card-header">
                    <div class="card-title">Active Drivers</div>
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="card-value">28</div>
                <div class="card-footer">
                    <i class="fas fa-arrow-up"></i>
                    <span>8% from last month</span>
                </div>
            </div>
            
            <div class="card stats-grid">
                <div class="card-header">
                    <div class="card-title">Active Trips</div>
                    <div class="card-icon">
                        <i class="fas fa-route"></i>
                    </div>
                </div>
                <div class="card-value">15</div>
                <div class="card-footer">
                    <i class="fas fa-arrow-down"></i>
                    <span>3% from yesterday</span>
                </div>
            </div>
            
            <div class="card stats-grid">
                <div class="card-header">
                    <div class="card-title">Pending Maintenance</div>
                    <div class="card-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                </div>
                <div class="card-value">7</div>
                <div class="card-footer">
                    <i class="fas fa-check-circle"></i>
                    <span>2 resolved today</span>
                </div>
            </div>
            
            <!-- Fuel Chart -->
            <div class="card chart-container">
                <div class="chart-header">
                    <div class="chart-title">Fuel Consumption & Mileage</div>
                    <div class="chart-actions">
                        <button>Day</button>
                        <button class="active">Week</button>
                        <button>Month</button>
                    </div>
                </div>
                <div class="chart-wrapper">
                    <canvas id="fuelChart"></canvas>
                </div>
            </div>
            
            <!-- Vehicle Status Chart -->
            <div class="card chart-container">
                <div class="chart-header">
                    <div class="chart-title">Vehicle Status Distribution</div>
                    <div class="chart-actions">
                        <button>Full Report</button>
                    </div>
                </div>
                <div class="chart-wrapper">
                    <canvas id="vehicleStatusChart"></canvas>
                </div>
            </div>
            
            <!-- Active Trips Table -->
            <div class="card table-container">
                <div class="table-header">
                    <div class="table-title">Active Trips</div>
                    <button class="login-btn">View All</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Vehicle</th>
                            <th>Route</th>
                            <th>Start Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Michael Johnson</td>
                            <td>Ford Transit (TR-789)</td>
                            <td>Warehouse A → Downtown</td>
                            <td>08:45 AM</td>
                            <td><span class="status active">In Progress</span></td>
                        </tr>
                        <tr>
                            <td>Sarah Williams</td>
                            <td>Mercedes Sprinter (SP-456)</td>
                            <td>Main Office → Airport</td>
                            <td>09:15 AM</td>
                            <td><span class="status active">On Time</span></td>
                        </tr>
                        <tr>
                            <td>Robert Davis</td>
                            <td>Volvo FH16 (VH-123)</td>
                            <td>City Center → Industrial</td>
                            <td>10:30 AM</td>
                            <td><span class="status warning">Delayed</span></td>
                        </tr>
                        <tr>
                            <td>Jennifer Brown</td>
                            <td>Toyota Hilux (TH-987)</td>
                            <td>North Depot → South Terminal</td>
                            <td>11:00 AM</td>
                            <td><span class="status active">In Progress</span></td>
                        </tr>
                        <tr>
                            <td>Thomas Miller</td>
                            <td>Isuzu NPR (IS-654)</td>
                            <td>East Warehouse → Port</td>
                            <td>11:45 AM</td>
                            <td><span class="status danger">Breakdown</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Upcoming Maintenance Table -->
            <div class="card table-container">
                <div class="table-header">
                    <div class="table-title">Upcoming Maintenance</div>
                    <button class="login-btn">View All</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle</th>
                            <th>Service Type</th>
                            <th>Due Date</th>
                            <th>Last Service</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Ford Transit (TR-789)</td>
                            <td>Oil Change</td>
                            <td>Jun 25, 2023</td>
                            <td>Mar 20, 2023</td>
                            <td><span class="status danger">Urgent</span></td>
                        </tr>
                        <tr>
                            <td>Mercedes Sprinter (SP-456)</td>
                            <td>Tire Rotation</td>
                            <td>Jun 28, 2023</td>
                            <td>Jan 15, 2023</td>
                            <td><span class="status warning">Due Soon</span></td>
                        </tr>
                        <tr>
                            <td>Volvo FH16 (VH-123)</td>
                            <td>Brake Inspection</td>
                            <td>Jul 02, 2023</td>
                            <td>Apr 10, 2023</td>
                            <td><span class="status warning">Due Soon</span></td>
                        </tr>
                        <tr>
                            <td>Toyota Hilux (TH-987)</td>
                            <td>Engine Tune-up</td>
                            <td>Jul 10, 2023</td>
                            <td>Feb 05, 2023</td>
                            <td><span class="status active">Scheduled</span></td>
                        </tr>
                        <tr>
                            <td>Renault Trafic (RT-321)</td>
                            <td>Battery Check</td>
                            <td>Jul 15, 2023</td>
                            <td>Nov 20, 2022</td>
                            <td><span class="status warning">Due Soon</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="footer">
            <p>© 2023 FleetSync - Advanced Fleet Management System | Version 3.2.1</p>
        </div>
    </div>

    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Fuel Consumption Chart
            const fuelCtx = document.getElementById('fuelChart').getContext('2d');
            const gradient = fuelCtx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(67, 97, 238, 0.3)');
            gradient.addColorStop(1, 'rgba(67, 97, 238, 0.05)');
            
            const gradient2 = fuelCtx.createLinearGradient(0, 0, 0, 400);
            gradient2.addColorStop(0, 'rgba(6, 214, 160, 0.3)');
            gradient2.addColorStop(1, 'rgba(6, 214, 160, 0.05)');
            
            const fuelChart = new Chart(fuelCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [
                        {
                            label: 'Fuel Consumption (L)',
                            data: [120, 145, 130, 155, 140, 160, 150],
                            borderColor: '#4361ee',
                            backgroundColor: gradient,
                            borderWidth: 3,
                            pointRadius: 5,
                            pointBackgroundColor: '#4361ee',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Mileage (km)',
                            data: [350, 420, 380, 450, 410, 480, 460],
                            borderColor: '#06d6a0',
                            backgroundColor: gradient2,
                            borderWidth: 3,
                            pointRadius: 5,
                            pointBackgroundColor: '#06d6a0',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: '#f8fafc',
                                font: {
                                    size: 13
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });

            // Vehicle Status Chart
            const vehicleCtx = document.getElementById('vehicleStatusChart').getContext('2d');
            const vehicleChart = new Chart(vehicleCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'In Maintenance', 'Idle', 'Out of Service'],
                    datasets: [{
                        data: [28, 7, 5, 2],
                        backgroundColor: [
                            '#4361ee',
                            '#ffd166',
                            '#06d6a0',
                            '#ff6b6b'
                        ],
                        borderWidth: 0,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                color: '#f8fafc',
                                font: {
                                    size: 13
                                },
                                padding: 20
                            }
                        }
                    },
                    cutout: '70%'
                }
            });

            // Menu item click handler
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function() {
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Login button functionality
            const loginBtn = document.querySelector('.login-btn');
            loginBtn.addEventListener('click', function() {
                alert('Redirecting to login page...');
            });
        });
    </script>
</body>
</html>