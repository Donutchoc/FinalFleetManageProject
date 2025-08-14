<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Fleet Dashboard</title>

    <!-- Add Font Awesome, Chart.js and Dashboard CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <div class="dashboard-container">
        <!-- Mobile Menu Toggle -->
        <div class="mobile-menu-toggle" id="mobileMenuToggle">
            <i class="fas fa-bars"></i>
        </div>

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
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

            <a href="{{ route('TripManagement') }}" class="menu-item">
                <i class="fas fa-route"></i>
                <span>Trip & Routes</span>
            </a>
            <a href="{{ route('FuelMaintenance') }}" class="menu-item">
                <i class="fas fa-gas-pump"></i>
                <span>Fuel & Maintenance</span>
            </a>
            <a href="{{ route('InsuranceManagement') }}" class="menu-item">
                <i class="fas fa-file-invoice"></i>
                <span>Insurance</span>
            </a>
            <a href="{{ route('AccidentReports') }}" class="menu-item">
                <i class="fas fa-car-crash"></i>
                <span>Accident Reports</span>
            </a>
            <a href="{{ route('InventoryManagement') }}" class="menu-item">
                <i class="fas fa-boxes"></i>
                <span>Inventory</span>
            </a>
            <a href="{{ route('UserManagement') }}" class="menu-item">
                <i class="fas fa-car"></i>
                <span>User Management</span>
            </a>
            <a href="{{ route('Settings') }}" class="menu-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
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
                <div class="notification" id="notificationDropdown">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                    <div class="notification-dropdown" id="notificationDropdownContent">
                        <div class="notification-header">
                            <h3>Notifications</h3>
                            <button class="mark-all-read">Mark all as read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <!-- Notifications will be loaded here -->
                        </div>
                        <div class="notification-footer">
                            <a href="#">View all notifications</a>
                        </div>
                    </div>
                </div>
                <div class="user-profile">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Admin">
                    <div class="name">Admin User</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
    </button>
</form>

            </div>
        </div>

        <!-- Stats Cards Grid -->
        <div class="stats-grid">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Total Vehicles</div>
                    <div class="card-icon" style="background: rgba(67, 97, 238, 0.2); color: var(--primary);">
                        <i class="fas fa-truck"></i>
                    </div>
                </div>
                <div class="card-value" id="total-vehicles">-</div>
                <div class="card-footer">
                    <i class="fas fa-arrow-up"></i>
                    <span id="active-vehicles">- active</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Active Drivers</div>
                    <div class="card-icon" style="background: rgba(6, 214, 160, 0.2); color: var(--secondary);">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="card-value" id="active-drivers">-</div>
                <div class="card-footer">
                    <i class="fas fa-users"></i>
                    <span id="total-drivers">- total drivers</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Active Trips</div>
                    <div class="card-icon" style="background: rgba(255, 209, 102, 0.2); color: var(--warning);">
                        <i class="fas fa-route"></i>
                    </div>
                </div>
                <div class="card-value" id="active-trips">-</div>
                <div class="card-footer">
                    <i class="fas fa-route"></i>
                    <span>trips in progress</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Pending Maintenance</div>
                    <div class="card-icon" style="background: rgba(255, 107, 107, 0.2); color: var(--accent);">
                        <i class="fas fa-tools"></i>
                    </div>
                </div>
                <div class="card-value" id="pending-maintenance">-</div>
                <div class="card-footer">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span id="overdue-maintenance">- overdue</span>
                </div>
            </div>
        </div>

        <!-- Charts and Tables Grid -->
        <div class="dashboard-grid">
            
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
                    <tbody id="active-trips-table">
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px;">
                                <i class="fas fa-spinner fa-spin"></i> Loading trips...
                            </td>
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
                            <th>Mileage</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="maintenance-table">
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px;">
                                <i class="fas fa-spinner fa-spin"></i> Loading maintenance...
                            </td>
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
        // API Base URL
        const API_BASE = '/api/test';

        // Fetch dashboard statistics
        async function fetchDashboardStats() {
            try {
                // For now, we'll use static data since API routing needs debugging
                // In production, this would be: const response = await fetch('/api/dashboard/stats');
                const stats = {
                    total_vehicles: 5,
                    active_vehicles: 4,
                    total_drivers: 5,
                    active_drivers: 5,
                    active_trips: 4,
                    pending_maintenance: 5,
                    overdue_maintenance: 1
                };

                // Update the dashboard stats
                document.getElementById('total-vehicles').textContent = stats.total_vehicles;
                document.getElementById('active-vehicles').textContent = stats.active_vehicles + ' active';
                document.getElementById('total-drivers').textContent = stats.total_drivers + ' total drivers';
                document.getElementById('active-drivers').textContent = stats.active_drivers;
                document.getElementById('active-trips').textContent = stats.active_trips;
                document.getElementById('pending-maintenance').textContent = stats.pending_maintenance;
                document.getElementById('overdue-maintenance').textContent = stats.overdue_maintenance + ' overdue';
            } catch (error) {
                console.error('Error fetching dashboard stats:', error);
            }
        }

        // Fetch recent trips
        async function fetchRecentTrips() {
            try {
                // Static data for now - replace with API call when routing is fixed
                const trips = [
                    {
                        driver: { first_name: 'Michael', last_name: 'Johnson' },
                        vehicle: { make: 'Ford', model: 'Transit', license_plate: 'TR-789' },
                        start_location: 'Warehouse A',
                        end_location: 'Downtown',
                        start_time: '2025-08-03T08:45:00',
                        status: 'in_progress'
                    },
                    {
                        driver: { first_name: 'Sarah', last_name: 'Williams' },
                        vehicle: { make: 'Mercedes', model: 'Sprinter', license_plate: 'SP-456' },
                        start_location: 'Main Office',
                        end_location: 'Airport',
                        start_time: '2025-08-03T09:15:00',
                        status: 'in_progress'
                    },
                    {
                        driver: { first_name: 'Robert', last_name: 'Davis' },
                        vehicle: { make: 'Volvo', model: 'FH16', license_plate: 'VH-123' },
                        start_location: 'City Center',
                        end_location: 'Industrial Zone',
                        start_time: '2025-08-03T10:30:00',
                        status: 'in_progress'
                    },
                    {
                        driver: { first_name: 'Jennifer', last_name: 'Brown' },
                        vehicle: { make: 'Toyota', model: 'Hilux', license_plate: 'TH-987' },
                        start_location: 'North Depot',
                        end_location: 'South Terminal',
                        start_time: '2025-08-03T11:00:00',
                        status: 'in_progress'
                    }
                ];

                const tableBody = document.getElementById('active-trips-table');
                tableBody.innerHTML = '';

                trips.forEach(trip => {
                    const row = document.createElement('tr');
                    const startTime = new Date(trip.start_time).toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                    row.innerHTML = `
                        <td>${trip.driver.first_name} ${trip.driver.last_name}</td>
                        <td>${trip.vehicle.make} ${trip.vehicle.model} (${trip.vehicle.license_plate})</td>
                        <td>${trip.start_location} → ${trip.end_location}</td>
                        <td>${startTime}</td>
                        <td><span class="status active">In Progress</span></td>
                    `;
                    tableBody.appendChild(row);
                });
            } catch (error) {
                console.error('Error fetching trips:', error);
                document.getElementById('active-trips-table').innerHTML =
                    '<tr><td colspan="5" style="text-align: center; color: #ff6b6b;">Error loading trips</td></tr>';
            }
        }

        // Fetch upcoming maintenance
        async function fetchUpcomingMaintenance() {
            try {
                // Static data for now - replace with API call when routing is fixed
                const maintenance = [
                    {
                        vehicle: { make: 'Ford', model: 'Transit', license_plate: 'TR-789' },
                        type: 'oil_change',
                        scheduled_date: '2025-08-08',
                        mileage: 45000,
                        status: 'pending'
                    },
                    {
                        vehicle: { make: 'Mercedes', model: 'Sprinter', license_plate: 'SP-456' },
                        type: 'tire_rotation',
                        scheduled_date: '2025-08-11',
                        mileage: 52000,
                        status: 'pending'
                    },
                    {
                        vehicle: { make: 'Volvo', model: 'FH16', license_plate: 'VH-123' },
                        type: 'brake_inspection',
                        scheduled_date: '2025-08-15',
                        mileage: 78000,
                        status: 'pending'
                    },
                    {
                        vehicle: { make: 'Toyota', model: 'Hilux', license_plate: 'TH-987' },
                        type: 'engine_tune_up',
                        scheduled_date: '2025-08-23',
                        mileage: 15000,
                        status: 'pending'
                    },
                    {
                        vehicle: { make: 'Isuzu', model: 'NPR', license_plate: 'IS-654' },
                        type: 'battery_check',
                        scheduled_date: '2025-08-28',
                        mileage: 95000,
                        status: 'pending'
                    }
                ];

                const tableBody = document.getElementById('maintenance-table');
                tableBody.innerHTML = '';

                maintenance.forEach(item => {
                    const row = document.createElement('tr');
                    const dueDate = new Date(item.scheduled_date).toLocaleDateString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    });

                    const typeFormatted = item.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    const isOverdue = new Date(item.scheduled_date) < new Date();
                    const statusClass = isOverdue ? 'danger' : 'warning';
                    const statusText = isOverdue ? 'Overdue' : 'Due Soon';

                    row.innerHTML = `
                        <td>${item.vehicle.make} ${item.vehicle.model} (${item.vehicle.license_plate})</td>
                        <td>${typeFormatted}</td>
                        <td>${dueDate}</td>
                        <td>${item.mileage.toLocaleString()} km</td>
                        <td><span class="status ${statusClass}">${statusText}</span></td>
                    `;
                    tableBody.appendChild(row);
                });
            } catch (error) {
                console.error('Error fetching maintenance:', error);
                document.getElementById('maintenance-table').innerHTML =
                    '<tr><td colspan="5" style="text-align: center; color: #ff6b6b;">Error loading maintenance</td></tr>';
            }
        }

        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Load dashboard data
            fetchDashboardStats();
            fetchRecentTrips();
            fetchUpcomingMaintenance();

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

            // Mobile menu toggle
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            const sidebar = document.getElementById('sidebar');

            if (mobileMenuToggle && sidebar) {
                mobileMenuToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                });

                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768 &&
                        !sidebar.contains(e.target) &&
                        !mobileMenuToggle.contains(e.target) &&
                        sidebar.classList.contains('active')) {
                        sidebar.classList.remove('active');
                    }
                });
            }

            // Login button functionality
            const loginBtns = document.querySelectorAll('.login-btn');
            loginBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    alert('Redirecting to detailed view...');
                });
            });
        });
    </script>
</body>
</html>