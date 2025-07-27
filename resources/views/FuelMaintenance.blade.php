<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetSync - Fuel & Maintenance</title>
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
                        darktext: '#e2e8f0',
                        fuel: '#f59e0b',
                        maintenance: '#10b981'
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
        
        .search-input {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(55, 65, 81, 0.5);
        }
        
        .search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }
        
        .progress-bar {
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .tab-active {
            background: rgba(59, 130, 246, 0.2);
            border-bottom: 3px solid #3b82f6;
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
                <a href="driver-management.html" class="menu-item block py-3 px-6 hover:bg-gray-800/30">
                    <i class="fas fa-users mr-3"></i> Driver Management
                </a>
                <a href="#" class="menu-item active block py-3 px-6 bg-blue-900/30 border-l-4 border-blue-500">
                    <i class="fas fa-gas-pump mr-3"></i> Fuel & Maintenance
                </a>
                <a href="#" class="menu-item block py-3 px-6 hover:bg-gray-800/30">
                    <i class="fas fa-route mr-3"></i> Routes
                </a>
                <a href="#" class="menu-item block py-3 px-6 hover:bg-gray-800/30">
                    <i class="fas fa-chart-bar mr-3"></i> Reports
                </a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4">
                <div class="flex items-center">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-10 rounded-full border border-blue-500">
                    <div class="ml-3">
                        <p class="font-medium text-gray-200">Admin User</p>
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
                            <h1 class="text-3xl font-bold text-white">Fuel & Maintenance Management</h1>
                            <p class="text-gray-400 mt-1">Monitor fuel consumption and vehicle maintenance</p>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <button class="btn-primary text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i> Add Record
                    </button>
                    <button class="btn-secondary px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-download mr-2"></i> Export
                    </button>
                </div>
            </div>
            
            <!-- Tabs -->
            <div class="flex border-b border-gray-700 mb-8">
                <button class="tab-active px-6 py-3 text-white font-medium">
                    <i class="fas fa-gas-pump mr-2"></i> Fuel Consumption
                </button>
                <button class="px-6 py-3 text-gray-400 hover:text-white font-medium">
                    <i class="fas fa-wrench mr-2"></i> Maintenance
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">Total Fuel Used</p>
                            <h3 class="text-2xl font-bold text-white">1,845 L</h3>
                        </div>
                        <div class="bg-yellow-900/30 p-3 rounded-full">
                            <i class="fas fa-fire text-yellow-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-red-400 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i> 3.2% from last month
                    </p>
                </div>
                
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">Fuel Cost</p>
                            <h3 class="text-2xl font-bold text-white">$8,245</h3>
                        </div>
                        <div class="bg-orange-900/30 p-3 rounded-full">
                            <i class="fas fa-dollar-sign text-orange-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-green-400 text-sm mt-2">
                        <i class="fas fa-arrow-down mr-1"></i> 1.7% savings
                    </p>
                </div>
                
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">Avg. Efficiency</p>
                            <h3 class="text-2xl font-bold text-white">8.7 km/L</h3>
                        </div>
                        <div class="bg-green-900/30 p-3 rounded-full">
                            <i class="fas fa-chart-line text-green-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-green-400 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i> 0.5% improvement
                    </p>
                </div>
                
                <div class="card p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400">Upcoming Services</p>
                            <h3 class="text-2xl font-bold text-white">7</h3>
                        </div>
                        <div class="bg-blue-900/30 p-3 rounded-full">
                            <i class="fas fa-tools text-blue-400 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-yellow-400 text-sm mt-2">
                        <i class="fas fa-exclamation-circle mr-1"></i> 3 overdue
                    </p>
                </div>
            </div>

            <!-- Fuel Consumption Section -->
            <div class="card p-6 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-white">Fuel Consumption</h2>
                    <div class="flex space-x-3">
                        <div class="relative">
                            <select class="search-input text-white px-4 py-2 rounded-lg focus:outline-none">
                                <option>All Vehicles</option>
                                <option>Ford Transit (TR-789)</option>
                                <option>Mercedes Sprinter (SP-456)</option>
                                <option>Volvo FH16 (VH-112)</option>
                            </select>
                        </div>
                        <div class="relative">
                            <select class="search-input text-white px-4 py-2 rounded-lg focus:outline-none">
                                <option>Last 30 Days</option>
                                <option>Last 7 Days</option>
                                <option>Last 90 Days</option>
                                <option>Custom Range</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Chart Placeholder -->
                <div class="h-64 bg-gray-800/50 rounded-xl mb-6 flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-chart-bar text-4xl text-blue-400 mb-3"></i>
                        <p class="text-gray-400">Fuel consumption visualization</p>
                    </div>
                </div>
                
                <!-- Fuel Entries Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Vehicle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Driver</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Fuel (L)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Cost</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Mileage</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Efficiency</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <!-- Entry 1 -->
                            <tr class="hover:bg-gray-800/30">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Jul 27, 2023</div>
                                    <div class="text-sm text-gray-400">08:45 AM</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Ford Transit (TR-789)</div>
                                    <div class="text-sm text-gray-400">Van</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Michael Johnson</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">42.5 L</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">$189.75</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">352 km</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-green-400">8.3 km/L</div>
                                </td>
                            </tr>
                            
                            <!-- Entry 2 -->
                            <tr class="hover:bg-gray-800/30">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Jul 26, 2023</div>
                                    <div class="text-sm text-gray-400">05:30 PM</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Mercedes Sprinter (SP-456)</div>
                                    <div class="text-sm text-gray-400">Truck</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Sarah Williams</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">68.2 L</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">$304.50</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">612 km</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-green-400">9.0 km/L</div>
                                </td>
                            </tr>
                            
                            <!-- Entry 3 -->
                            <tr class="hover:bg-gray-800/30">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Jul 25, 2023</div>
                                    <div class="text-sm text-gray-400">03:15 PM</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Volvo FH16 (VH-112)</div>
                                    <div class="text-sm text-gray-400">Heavy Truck</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Robert Chen</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">92.7 L</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">$414.25</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">798 km</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-yellow-400">8.6 km/L</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Footer -->
                <div class="px-6 py-4 border-t border-gray-700 flex items-center justify-between mt-4">
                    <div class="text-sm text-gray-400">
                        Showing 3 of 48 entries
                    </div>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i> Add Fuel Entry
                    </button>
                </div>
            </div>
            
            <!-- Maintenance Section -->
            <div class="card p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-white">Maintenance Records</h2>
                    <div class="relative">
                        <input type="text" placeholder="Search maintenance..." class="search-input text-white w-64 px-4 py-2 rounded-lg pl-10 focus:outline-none">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Maintenance Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Vehicle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Service Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Last Service</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Cost</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <!-- Record 1 -->
                            <tr class="hover:bg-gray-800/30">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Ford Transit (TR-789)</div>
                                    <div class="text-sm text-gray-400">Van</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Oil Change</div>
                                    <div class="text-sm text-gray-400">Regular Service</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Jun 25, 2023</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Sep 25, 2023</div>
                                    <div class="text-sm text-yellow-400">Due in 60 days</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-green-900/50 text-green-300 px-3 py-1 rounded-full text-xs">
                                        Scheduled
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">$120.00</div>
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
                            
                            <!-- Record 2 -->
                            <tr class="hover:bg-gray-800/30">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Mercedes Sprinter (SP-456)</div>
                                    <div class="text-sm text-gray-400">Truck</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Brake Inspection</div>
                                    <div class="text-sm text-gray-400">Safety Check</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">May 15, 2023</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Aug 15, 2023</div>
                                    <div class="text-sm text-red-400">Overdue</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-red-900/50 text-red-300 px-3 py-1 rounded-full text-xs">
                                        Urgent
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">$350.00</div>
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
                            
                            <!-- Record 3 -->
                            <tr class="hover:bg-gray-800/30">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Volvo FH16 (VH-112)</div>
                                    <div class="text-sm text-gray-400">Heavy Truck</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Tire Replacement</div>
                                    <div class="text-sm text-gray-400">Critical</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Mar 20, 2023</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">Jul 30, 2023</div>
                                    <div class="text-sm text-yellow-400">Due in 3 days</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-yellow-900/50 text-yellow-300 px-3 py-1 rounded-full text-xs">
                                        Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-white">$875.50</div>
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
                
                <!-- Footer -->
                <div class="px-6 py-4 border-t border-gray-700 flex items-center justify-between mt-4">
                    <div class="text-sm text-gray-400">
                        Showing 3 of 12 maintenance records
                    </div>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i> Add Maintenance
                    </button>
                </div>
            </div>
            
            <!-- Vehicle Health Cards -->
            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="card p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-white">Vehicle Health Status</h2>
                        <button class="text-blue-400 hover:text-blue-300 text-sm">
                            View All
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-white">Ford Transit (TR-789)</span>
                                <span class="text-sm font-medium text-green-400">85%</span>
                            </div>
                            <div class="progress-bar bg-gray-700 w-full">
                                <div class="bg-green-500 h-full" style="width:85%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-white">Mercedes Sprinter (SP-456)</span>
                                <span class="text-sm font-medium text-yellow-400">65%</span>
                            </div>
                            <div class="progress-bar bg-gray-700 w-full">
                                <div class="bg-yellow-500 h-full" style="width:65%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-white">Volvo FH16 (VH-112)</span>
                                <span class="text-sm font-medium text-red-400">42%</span>
                            </div>
                            <div class="progress-bar bg-gray-700 w-full">
                                <div class="bg-red-500 h-full" style="width:42%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-white">Renault Master (RM-321)</span>
                                <span class="text-sm font-medium text-green-400">92%</span>
                            </div>
                            <div class="progress-bar bg-gray-700 w-full">
                                <div class="bg-green-500 h-full" style="width:92%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-white">Maintenance Schedule</h2>
                        <button class="text-blue-400 hover:text-blue-300 text-sm">
                            Full Calendar
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="bg-yellow-900/30 p-2 rounded-full mr-3">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-white">Tire Replacement - Volvo FH16 (VH-112)</p>
                                <p class="text-xs text-gray-400">Due: Jul 30, 2023 (in 3 days)</p>
                                <p class="text-xs text-gray-500 mt-1">Assigned to: City Auto Service</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-red-900/30 p-2 rounded-full mr-3">
                                <i class="fas fa-tools text-red-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-white">Brake Inspection - Mercedes Sprinter (SP-456)</p>
                                <p class="text-xs text-gray-400">Overdue since Aug 15, 2023</p>
                                <p class="text-xs text-gray-500 mt-1">Assigned to: Central Garage</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-blue-900/30 p-2 rounded-full mr-3">
                                <i class="fas fa-oil-can text-blue-400"></i>
                            </div>
                            <div>
                                <p class="text-sm text-white">Oil Change - Ford Transit (TR-789)</p>
                                <p class="text-xs text-gray-400">Due: Sep 25, 2023</p>
                                <p class="text-xs text-gray-500 mt-1">Assigned to: Quick Lube Center</p>
                            </div>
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