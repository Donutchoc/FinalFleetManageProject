<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetSync - Driver Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#2563eb',
                        darkbg: '#0f172a',
                        darkcard: '#1e293b',
                        darkborder: '#334155',
                        darktext: '#e2e8f0'
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: #e2e8f0;
        }
        
        .driver-photo {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #3b82f6;
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
        }
        
        .card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(55, 65, 81, 0.5);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.4);
        }
        
        .header-gradient {
            background: linear-gradient(90deg, #1e3a8a 0%, #1e40af 100%);
        }
        
        .sidebar {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(55, 65, 81, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        }
        
        .btn-secondary {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(55, 65, 81, 0.5);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(30, 41, 59, 1);
            border: 1px solid rgba(59, 130, 246, 0.5);
        }
        
        .logo-glow {
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.7);
        }
        
        .back-btn {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(55, 65, 81, 0.3);
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(59, 130, 246, 0.5);
        }
        
        .table-row:hover {
            background: rgba(30, 41, 59, 0.6);
        }
        
        .search-input {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(55, 65, 81, 0.5);
        }
        
        .search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body class="dark:bg-darkbg min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 sidebar min-h-screen fixed">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-blue-400 logo-glow">FleetSync</h1>
                <p class="text-gray-400 text-sm mt-1">Fleet Management System</p>
            </div>
            <nav class="mt-8">
                <a href="dashboard.html" class="menu-item block py-3 px-6 hover:bg-gray-800/30">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="driver-management.html" class="menu-item active block py-3 px-6 bg-blue-900/30 border-l-4 border-blue-500">
                    <i class="fas fa-users mr-3"></i> Driver Management
                </a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4">
                <div class="flex items-center">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-8 rounded-full border border-blue-500">
                    <div class="ml-2">
                        <p class="font-medium text-gray-200">Admin</p>
                        <p class="text-gray-400 text-sm">admin@fleetsync.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8 ml-64">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <div class="flex items-center">
                        <a href="dashboard.html" class="back-btn px-4 py-2 rounded-lg flex items-center mr-4">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-white">Driver Management</h1>
                            <p class="text-gray-400 mt-1">Manage your drivers and their assignments</p>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-4">                   
                    <button class="btn-secondary px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-filter mr-2"></i> Filters
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">Total Drivers</p>
                            <h3 class="text-2xl font-bold text-white">24</h3>
                        </div>
                        <div class="bg-blue-900/30 p-3 rounded-full">
                            <i class="fas fa-users text-blue-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-green-400 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i> 1.5% from last month
                    </p>
                </div>
                
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">Active Drivers</p>
                            <h3 class="text-2xl font-bold text-white">18</h3>
                        </div>
                        <div class="bg-green-900/30 p-3 rounded-full">
                            <i class="fas fa-check-circle text-green-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-green-400 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i> 7.9% from last month
                    </p>
                </div>
                
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">On Route</p>
                            <h3 class="text-2xl font-bold text-white">12</h3>
                        </div>
                        <div class="bg-yellow-900/30 p-3 rounded-full">
                            <i class="fas fa-road text-yellow-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-red-400 text-sm mt-2">
                        <i class="fas fa-arrow-down mr-1"></i> 4.3% from yesterday
                    </p>
                </div>
                
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">New Requests</p>
                            <h3 class="text-2xl font-bold text-white">3</h3>
                        </div>
                        <div class="bg-purple-900/30 p-3 rounded-full">
                            <i class="fas fa-envelope text-purple-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-green-400 text-sm mt-2">
                        <i class="fas fa-circle text-green-400 mr-1"></i> Received today
                    </p>
                </div>
            </div>

            <!-- Driver Table -->
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-white">Driver List</h2>
                    <div class="relative">
                        <input type="text" placeholder="Search drivers..." class="search-input text-white w-64 px-4 py-2 rounded-lg pl-10 focus:outline-none">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Driver</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Vehicle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Route</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Start Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <!-- Driver 1 -->
                            <tr class="table-row">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="https://randomuser.me/api/portraits/men/41.jpg" class="driver-photo">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-white">Michael Johnson</div>
                                            <div class="text-sm text-gray-400">DL-789456</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Ford Transit (TR-789)</div>
                                    <div class="text-sm text-gray-400">Van</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Warehouse A → Downtown</div>
                                    <div class="text-sm text-gray-400">32 km</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    05:00 AM
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-blue-900/50 text-blue-300 status-badge">
                                        <i class="fas fa-truck-moving mr-1"></i> In Progress
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-400 hover:text-blue-300 mr-4">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Driver 2 -->
                            <tr class="table-row">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="https://randomuser.me/api/portraits/women/32.jpg" class="driver-photo">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-white">Sarah Williams</div>
                                            <div class="text-sm text-gray-400">DL-321654</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Mercedes Sprinter (SP-456)</div>
                                    <div class="text-sm text-gray-400">Truck</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Port → Distribution Center</div>
                                    <div class="text-sm text-gray-400">78 km</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    06:30 AM
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-green-900/50 text-green-300 status-badge">
                                        <i class="fas fa-check-circle mr-1"></i> Completed
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-400 hover:text-blue-300 mr-4">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Driver 3 -->
                            <tr class="table-row">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="https://randomuser.me/api/portraits/men/22.jpg" class="driver-photo">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-white">Robert Chen</div>
                                            <div class="text-sm text-gray-400">DL-987123</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Volvo FH16 (VH-112)</div>
                                    <div class="text-sm text-gray-400">Heavy Truck</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Factory → Regional Hub</div>
                                    <div class="text-sm text-gray-400">154 km</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    04:00 AM
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-yellow-900/50 text-yellow-300 status-badge">
                                        <i class="fas fa-clock mr-1"></i> Delayed
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-400 hover:text-blue-300 mr-4">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Driver 4 -->
                            <tr class="table-row">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="https://randomuser.me/api/portraits/women/65.jpg" class="driver-photo">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-white">Emma Rodriguez</div>
                                            <div class="text-sm text-gray-400">DL-654789</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Renault Master (RM-321)</div>
                                    <div class="text-sm text-gray-400">Van</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">City Center → Suburbs</div>
                                    <div class="text-sm text-gray-400">24 km</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    08:00 AM
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-purple-900/50 text-purple-300 status-badge">
                                        <i class="fas fa-hourglass-half mr-1"></i> Scheduled
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-400 hover:text-blue-300 mr-4">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Footer with Add Button -->
                <div class="px-6 py-4 border-t border-gray-700 flex items-center justify-between">
                    <div class="text-sm text-gray-400">
                        Showing 4 of 24 drivers
                    </div>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i> Add Driver
                    </button>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="card p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-white">Recent Activity</h2>
                        <button class="text-blue-400 hover:text-blue-300 text-sm">
                            View All
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="bg-blue-900/30 p-2 rounded-full mr-3">
                                <i class="fas fa-user-plus text-blue-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-white">New driver added to the system</p>
                                <p class="text-xs text-gray-400">Michael Johnson joined the team</p>
                                <p class="text-xs text-gray-500 mt-1">2 hours ago</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-green-900/30 p-2 rounded-full mr-3">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-white">Route completed successfully</p>
                                <p class="text-xs text-gray-400">Sarah Williams completed her delivery</p>
                                <p class="text-xs text-gray-500 mt-1">4 hours ago</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-yellow-900/30 p-2 rounded-full mr-3">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-white">Route delay reported</p>
                                <p class="text-xs text-gray-400">Robert Chen is running 45 mins late</p>
                                <p class="text-xs text-gray-500 mt-1">6 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-white">Driver Status Distribution</h2>
                        <button class="text-blue-400 hover:text-blue-300 text-sm">
                            Full Report
                        </button>
                    </div>
                    
                    <div class="flex justify-center mt-6">
                        <div class="relative w-40 h-40">
                            <svg viewBox="0 0 100 100" class="w-full h-full">
                                <!-- Active -->
                                <circle cx="50" cy="50" r="45" fill="none"
                                    stroke="#3b82f6" stroke-width="10"
                                    stroke-dasharray="70 100" 
                                    stroke-dashoffset="25" />
                                
                                <!-- On Route -->
                                <circle cx="50" cy="50" r="45" fill="none"
                                    stroke="#10b981" stroke-width="10"
                                    stroke-dasharray="30 100" 
                                    stroke-dashoffset="95" />
                                
                                <!-- Idle -->
                                <circle cx="50" cy="50" r="45" fill="none"
                                    stroke="#f59e0b" stroke-width="10"
                                    stroke-dasharray="40 100" 
                                    stroke-dashoffset="65" />
                                
                                <!-- Out of Service -->
                                <circle cx="50" cy="50" r="45" fill="none"
                                    stroke="#ef4444" stroke-width="10"
                                    stroke-dasharray="20 100" 
                                    stroke-dashoffset="45" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-2xl font-bold text-white">24</span>
                                <span class="text-xs text-gray-400">Drivers</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mt-8">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                            <span class="text-sm text-gray-400">Active</span>
                            <span class="ml-auto text-sm text-white">14</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span class="text-sm text-gray-400">On Route</span>
                            <span class="ml-auto text-sm text-white">7</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                            <span class="text-sm text-gray-400">Idle</span>
                            <span class="ml-auto text-sm text-white">2</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                            <span class="text-sm text-gray-400">Out of Service</span>
                            <span class="ml-auto text-sm text-white">1</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-8 text-center text-gray-500 text-sm">
                <p>© 2023 FleetSync. All rights reserved. | Version 2.1.5</p>
            </div>
        </div>
    </div>
</body>
</html>