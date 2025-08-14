<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Driver Management</title>

    <!-- Add Font Awesome and Dashboard CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Driver Management Styles */
        .driver-table {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            overflow: hidden;
        }

        .driver-table th {
            background: rgba(30, 41, 59, 0.8);
            color: #e2e8f0;
            font-weight: 600;
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .driver-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
        }

        .driver-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active { background: #10b981; color: white; }
        .status-inactive { background: #ef4444; color: white; }
        .status-on-leave { background: #f59e0b; color: white; }
        .status-suspended { background: #6b7280; color: white; }

        .license-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .license-regular { background: #3b82f6; color: white; }
        .license-commercial { background: #8b5cf6; color: white; }
        .license-motorcycle { background: #06b6d4; color: white; }
        .license-heavy { background: #f97316; color: white; }

        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 20px;
            padding: 0;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-body {
            padding: 20px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.2);
            position: sticky;
            bottom: 0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            color: #e2e8f0;
            font-weight: 500;
            font-size: 14px;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: #e2e8f0;
            font-size: 14px;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Button Styles */
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Search and Filter Styles */
        .search-filter-bar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .search-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 10px 15px;
            color: #e2e8f0;
            width: 100%;
        }

        .search-input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .filter-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 10px 15px;
            color: #e2e8f0;
            min-width: 150px;
        }

        .filter-select:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        /* Message Styles */
        .message {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            z-index: 1100;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        }

        .message.show {
            transform: translateX(0);
        }

        .message-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .message-error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        /* Confirmation Dialog */
        .confirmation-dialog {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .confirmation-dialog.show {
            display: flex !important;
            opacity: 1;
        }

        .confirmation-content {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            padding: 30px;
            max-width: 400px;
            min-width: 300px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        
        .confirmation-dialog.show .confirmation-content {
            transform: scale(1);
        }

        .confirmation-icon {
            font-size: 48px;
            color: #ef4444;
            margin-bottom: 20px;
        }

        .confirmation-title {
            font-size: 20px;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 10px;
        }

        .confirmation-message {
            color: #94a3b8;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .confirmation-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        /* Responsive Design Fixes */
        @media (max-width: 1200px) {
            .header-actions {
                flex-direction: column;
                gap: 10px;
                align-items: stretch;
            }
            
            .btn {
                min-width: 120px;
                white-space: nowrap;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .header-actions {
                width: 100%;
                justify-content: center;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .search-filter-bar {
                padding: 15px;
            }
            
            .search-filter-bar > div {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-input,
            .filter-select {
                width: 100%;
                min-width: auto;
            }
            
            .driver-table {
                font-size: 12px;
            }
            
            .driver-table th,
            .driver-table td {
                padding: 8px 4px;
            }
            
            .btn-sm {
                padding: 6px 10px;
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 10px;
            }
            
            .page-title h1 {
                font-size: 20px;
            }
            
            .page-title p {
                font-size: 12px;
            }
            
            .modal-content {
                margin: 10px;
                width: calc(100% - 20px);
                max-height: 90vh;
                overflow-y: auto;
            }
        }

        /* Ensure buttons are always visible */
        .btn {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            visibility: visible !important;
            opacity: 1 !important;
            z-index: 10;
        }
        
        .header-actions {
            display: flex !important;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: fit-content;
        }
    </style>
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
            <a href="{{ route('dashboard') }}" class="menu-item">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('DriverManagement') }}" class="menu-item active">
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
                <h1>Driver Management</h1>
                <p>Manage your fleet drivers</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="openAddDriverModal()">
                    <i class="fas fa-plus"></i>
                    Add Driver
                </button>
                <button class="btn btn-secondary" onclick="testDelete()" style="margin-left: 10px;">
                    <i class="fas fa-bug"></i>
                    Test Delete
                </button>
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

        <!-- Content -->
        <div class="content">
            <!-- Search and Filter Bar -->
            <div class="search-filter-bar">
                <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 200px;">
                        <label style="display: block; margin-bottom: 5px; color: #e2e8f0; font-weight: 500;">Search Drivers</label>
                        <input type="text" id="searchInput" placeholder="Search by name, email, or employee ID..." class="search-input">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; color: #e2e8f0; font-weight: 500;">Status</label>
                        <select id="statusFilter" class="filter-select">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on-leave">On Leave</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; color: #e2e8f0; font-weight: 500;">License Type</label>
                        <select id="licenseFilter" class="filter-select">
                            <option value="">All License Types</option>
                            <option value="regular">Regular</option>
                            <option value="commercial">Commercial</option>
                            <option value="motorcycle">Motorcycle</option>
                            <option value="heavy">Heavy Vehicle</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" onclick="searchDrivers()">
                        <i class="fas fa-search"></i>
                        Search
                    </button>
                </div>
            </div>

            <!-- Drivers Table -->
            <div class="driver-table">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>License Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="driversTableBody">
                        <!-- Driver rows will be populated here -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div id="pagination" style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
                <!-- Pagination will be populated here -->
            </div>
        </div>
    </div>
</div>

<!-- Add Driver Modal -->
<div id="addDriverModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 style="margin: 0; font-size: 18px; font-weight: 600;">
                <i class="fas fa-user-plus"></i>
                Add New Driver
            </h2>
            <button onclick="closeAddDriverModal()" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="addDriverForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Employee ID</label>
                        <input type="text" id="addEmployeeId" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" id="addFirstName" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" id="addLastName" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" id="addEmail" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" id="addPhone" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" id="addDateOfBirth" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">License Number</label>
                        <input type="text" id="addLicenseNumber" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">License Type</label>
                        <select id="addLicenseType" class="form-select" required>
                            <option value="">Select License Type</option>
                            <option value="regular">Regular</option>
                            <option value="commercial">Commercial</option>
                            <option value="motorcycle">Motorcycle</option>
                            <option value="heavy">Heavy Vehicle</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">License Expiry</label>
                        <input type="date" id="addLicenseExpiry" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select id="addStatus" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on-leave">On Leave</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <input type="text" id="addAddress" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Emergency Contact</label>
                    <input type="text" id="addEmergencyContact" class="form-input" placeholder="Name and phone number">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeAddDriverModal()">
                <i class="fas fa-times"></i>
                Cancel
            </button>
            <button type="button" class="btn btn-success" onclick="addDriver()">
                <i class="fas fa-save"></i>
                Add Driver
            </button>
        </div>
    </div>
</div>

<!-- Edit Driver Modal -->
<div id="editDriverModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 style="margin: 0; font-size: 18px; font-weight: 600;">
                <i class="fas fa-user-edit"></i>
                Edit Driver
            </h2>
            <button onclick="closeEditDriverModal()" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="editDriverForm">
                <input type="hidden" id="editDriverId">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Employee ID</label>
                        <input type="text" id="editEmployeeId" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" id="editFirstName" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" id="editLastName" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" id="editEmail" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" id="editPhone" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" id="editDateOfBirth" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">License Number</label>
                        <input type="text" id="editLicenseNumber" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">License Type</label>
                        <select id="editLicenseType" class="form-select" required>
                            <option value="regular">Regular</option>
                            <option value="commercial">Commercial</option>
                            <option value="motorcycle">Motorcycle</option>
                            <option value="heavy">Heavy Vehicle</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">License Expiry</label>
                        <input type="date" id="editLicenseExpiry" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select id="editStatus" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on-leave">On Leave</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <input type="text" id="editAddress" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Emergency Contact</label>
                    <input type="text" id="editEmergencyContact" class="form-input" placeholder="Name and phone number">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeEditDriverModal()">
                <i class="fas fa-times"></i>
                Cancel
            </button>
            <button type="button" class="btn btn-success" onclick="updateDriver()">
                <i class="fas fa-save"></i>
                Update Driver
            </button>
        </div>
    </div>
</div>

<!-- Confirmation Dialog -->
<div id="confirmationDialog" class="confirmation-dialog" style="display: none;">
    <div class="confirmation-content">
        <div class="confirmation-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="confirmation-title" id="confirmationTitle">Confirm Action</div>
        <div class="confirmation-message" id="confirmationMessage">Are you sure you want to perform this action?</div>
        <div class="confirmation-buttons">
            <button class="btn btn-secondary" onclick="closeConfirmationDialog()">
                <i class="fas fa-times"></i>
                Cancel
            </button>
            <button class="btn btn-danger" id="confirmationConfirmBtn">
                <i class="fas fa-check"></i>
                Confirm
            </button>
        </div>
    </div>
</div>

<!-- Message Toast -->
<div id="messageToast" class="message" style="display: none;">
    <span id="messageText"></span>
</div>


<script>
    // Driver Management JavaScript
    let drivers = [
        {
            id: 1,
            employeeId: 'DRV001',
            firstName: 'John',
            lastName: 'Smith',
            email: 'john.smith@fleet.com',
            phone: '+1-555-0101',
            dateOfBirth: '1985-03-15',
            licenseNumber: 'DL123456789',
            licenseType: 'commercial',
            licenseExpiry: '2025-12-31',
            status: 'active',
            address: '123 Main St, Springfield, IL 62701',
            emergencyContact: 'Jane Smith - +1-555-0102'
        },
        {
            id: 2,
            employeeId: 'DRV002',
            firstName: 'Maria',
            lastName: 'Garcia',
            email: 'maria.garcia@fleet.com',
            phone: '+1-555-0201',
            dateOfBirth: '1990-07-22',
            licenseNumber: 'DL987654321',
            licenseType: 'regular',
            licenseExpiry: '2024-08-15',
            status: 'active',
            address: '456 Oak Ave, Chicago, IL 60601',
            emergencyContact: 'Carlos Garcia - +1-555-0202'
        },
        {
            id: 3,
            employeeId: 'DRV003',
            firstName: 'David',
            lastName: 'Johnson',
            email: 'david.johnson@fleet.com',
            phone: '+1-555-0301',
            dateOfBirth: '1982-11-08',
            licenseNumber: 'DL456789123',
            licenseType: 'heavy',
            licenseExpiry: '2025-06-30',
            status: 'on-leave',
            address: '789 Pine St, Milwaukee, WI 53201',
            emergencyContact: 'Sarah Johnson - +1-555-0302'
        },
        {
            id: 4,
            employeeId: 'DRV004',
            firstName: 'Lisa',
            lastName: 'Chen',
            email: 'lisa.chen@fleet.com',
            phone: '+1-555-0401',
            dateOfBirth: '1988-05-12',
            licenseNumber: 'DL789123456',
            licenseType: 'motorcycle',
            licenseExpiry: '2024-11-20',
            status: 'active',
            address: '321 Elm Dr, Madison, WI 53703',
            emergencyContact: 'Michael Chen - +1-555-0402'
        },
        {
            id: 5,
            employeeId: 'DRV005',
            firstName: 'Robert',
            lastName: 'Williams',
            email: 'robert.williams@fleet.com',
            phone: '+1-555-0501',
            dateOfBirth: '1975-09-30',
            licenseNumber: 'DL321654987',
            licenseType: 'commercial',
            licenseExpiry: '2025-03-15',
            status: 'suspended',
            address: '654 Maple Ln, Detroit, MI 48201',
            emergencyContact: 'Nancy Williams - +1-555-0502'
        },
        {
            id: 6,
            employeeId: 'DRV006',
            firstName: 'Jennifer',
            lastName: 'Brown',
            email: 'jennifer.brown@fleet.com',
            phone: '+1-555-0601',
            dateOfBirth: '1992-01-18',
            licenseNumber: 'DL654321098',
            licenseType: 'regular',
            licenseExpiry: '2025-09-12',
            status: 'active',
            address: '987 Cedar Ave, Indianapolis, IN 46201',
            emergencyContact: 'Mark Brown - +1-555-0602'
        },
        {
            id: 7,
            employeeId: 'DRV007',
            firstName: 'Michael',
            lastName: 'Davis',
            email: 'michael.davis@fleet.com',
            phone: '+1-555-0701',
            dateOfBirth: '1987-06-25',
            licenseNumber: 'DL098765432',
            licenseType: 'commercial',
            licenseExpiry: '2024-12-08',
            status: 'active',
            address: '159 Birch St, Columbus, OH 43201',
            emergencyContact: 'Lisa Davis - +1-555-0702'
        },
        {
            id: 8,
            employeeId: 'DRV008',
            firstName: 'Sarah',
            lastName: 'Wilson',
            email: 'sarah.wilson@fleet.com',
            phone: '+1-555-0801',
            dateOfBirth: '1991-12-03',
            licenseNumber: 'DL567890123',
            licenseType: 'heavy',
            licenseExpiry: '2025-04-22',
            status: 'active',
            address: '753 Spruce Rd, Louisville, KY 40201',
            emergencyContact: 'Tom Wilson - +1-555-0802'
        },
        {
            id: 9,
            employeeId: 'DRV009',
            firstName: 'James',
            lastName: 'Miller',
            email: 'james.miller@fleet.com',
            phone: '+1-555-0901',
            dateOfBirth: '1983-04-14',
            licenseNumber: 'DL234567890',
            licenseType: 'regular',
            licenseExpiry: '2024-10-05',
            status: 'inactive',
            address: '852 Willow Way, Nashville, TN 37201',
            emergencyContact: 'Amy Miller - +1-555-0902'
        },
    ];

    let filteredDrivers = [...drivers];
    let currentPage = 1;
    const itemsPerPage = 10;

    // DOM Elements
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const licenseFilter = document.getElementById('licenseFilter');
    const driversTableBody = document.getElementById('driversTableBody');

    // Test function to verify JavaScript is working
    function testDelete() {
        console.log('=== TEST DELETE FUNCTION ===');
        console.log('Drivers array length:', drivers.length);
        console.log('First driver:', drivers[0]);
        alert('JavaScript is working! Drivers count: ' + drivers.length);
        
        if (drivers.length > 0) {
            confirmDeleteDriver(drivers[0].id);
        }
    }

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing drivers...');
        console.log('Drivers data:', drivers.length, 'drivers');
        console.log('Table body element:', document.getElementById('driversTableBody'));
        renderDriversTable();
        setupEventListeners();
    });

    function setupEventListeners() {
        // Search on Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchDrivers();
            }
        });
    }

    function searchDrivers() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const licenseValue = licenseFilter.value;

        filteredDrivers = drivers.filter(driver => {
            const matchesSearch = !searchTerm || 
                driver.firstName.toLowerCase().includes(searchTerm) ||
                driver.lastName.toLowerCase().includes(searchTerm) ||
                driver.email.toLowerCase().includes(searchTerm) ||
                driver.employeeId.toLowerCase().includes(searchTerm);
            
            const matchesStatus = !statusValue || driver.status === statusValue;
            const matchesLicense = !licenseValue || driver.licenseType === licenseValue;
            
            return matchesSearch && matchesStatus && matchesLicense;
        });

        currentPage = 1;
        renderDriversTable();
    }

    function renderDriversTable() {
        if (filteredDrivers.length === 0) {
            driversTableBody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                        <i class="fas fa-users" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                        No drivers found
                    </td>
                </tr>
            `;
            return;
        }

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const pageDrivers = filteredDrivers.slice(startIndex, endIndex);

        driversTableBody.innerHTML = pageDrivers.map(driver => `
            <tr>
                <td>${driver.employeeId}</td>
                <td>${driver.firstName} ${driver.lastName}</td>
                <td>${driver.email}</td>
                <td>${driver.phone}</td>
                <td><span class="license-badge license-${driver.licenseType}">${driver.licenseType}</span></td>
                <td><span class="status-badge status-${driver.status}">${driver.status}</span></td>
                <td>
                    <button class="btn btn-primary" onclick="openEditDriverModal(${driver.id})" style="margin-right: 5px;">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-danger" onclick="confirmDeleteDriver(${driver.id})" title="Delete Driver">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </td>
            </tr>
        `).join('');

        renderPagination();
    }

    function renderPagination() {
        const totalPages = Math.ceil(filteredDrivers.length / itemsPerPage);
        const pagination = document.getElementById('pagination');
        
        if (totalPages <= 1) {
            pagination.innerHTML = '';
            return;
        }

        let paginationHTML = '';
        
        // Previous button
        if (currentPage > 1) {
            paginationHTML += `<button class="btn btn-secondary" onclick="changePage(${currentPage - 1})"><i class="fas fa-chevron-left"></i></button>`;
        }
        
        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === currentPage) {
                paginationHTML += `<button class="btn btn-primary">${i}</button>`;
            } else {
                paginationHTML += `<button class="btn btn-secondary" onclick="changePage(${i})">${i}</button>`;
            }
        }
        
        // Next button
        if (currentPage < totalPages) {
            paginationHTML += `<button class="btn btn-secondary" onclick="changePage(${currentPage + 1})"><i class="fas fa-chevron-right"></i></button>`;
        }
        
        pagination.innerHTML = paginationHTML;
    }

    function changePage(page) {
        currentPage = page;
        renderDriversTable();
    }

    // Modal Functions
    function openAddDriverModal() {
        document.getElementById('addDriverModal').style.display = 'flex';
        resetAddForm();
    }

    function closeAddDriverModal() {
        document.getElementById('addDriverModal').style.display = 'none';
    }

    function openEditDriverModal(driverId) {
        const driver = drivers.find(d => d.id === driverId);
        if (!driver) return;

        document.getElementById('editDriverId').value = driver.id;
        document.getElementById('editEmployeeId').value = driver.employeeId;
        document.getElementById('editFirstName').value = driver.firstName;
        document.getElementById('editLastName').value = driver.lastName;
        document.getElementById('editEmail').value = driver.email;
        document.getElementById('editPhone').value = driver.phone;
        document.getElementById('editDateOfBirth').value = driver.dateOfBirth;
        document.getElementById('editLicenseNumber').value = driver.licenseNumber;
        document.getElementById('editLicenseType').value = driver.licenseType;
        document.getElementById('editLicenseExpiry').value = driver.licenseExpiry;
        document.getElementById('editStatus').value = driver.status;
        document.getElementById('editAddress').value = driver.address;
        document.getElementById('editEmergencyContact').value = driver.emergencyContact;

        document.getElementById('editDriverModal').style.display = 'flex';
    }

    function closeEditDriverModal() {
        document.getElementById('editDriverModal').style.display = 'none';
    }

    function resetAddForm() {
        document.getElementById('addDriverForm').reset();
        document.getElementById('addStatus').value = 'active';
    }

    function addDriver() {
        const formData = {
            employeeId: document.getElementById('addEmployeeId').value,
            firstName: document.getElementById('addFirstName').value,
            lastName: document.getElementById('addLastName').value,
            email: document.getElementById('addEmail').value,
            phone: document.getElementById('addPhone').value,
            dateOfBirth: document.getElementById('addDateOfBirth').value,
            licenseNumber: document.getElementById('addLicenseNumber').value,
            licenseType: document.getElementById('addLicenseType').value,
            licenseExpiry: document.getElementById('addLicenseExpiry').value,
            status: document.getElementById('addStatus').value,
            address: document.getElementById('addAddress').value,
            emergencyContact: document.getElementById('addEmergencyContact').value
        };

        // Validate required fields
        const requiredFields = ['employeeId', 'firstName', 'lastName', 'email', 'phone', 'dateOfBirth', 'licenseNumber', 'licenseType', 'licenseExpiry', 'address'];
        for (let field of requiredFields) {
            if (!formData[field]) {
                showMessage('Please fill in all required fields', 'error');
                return;
            }
        }

        // Check for duplicate employee ID
        if (drivers.some(d => d.employeeId === formData.employeeId)) {
            showMessage('Employee ID already exists', 'error');
            return;
        }

        // Check for duplicate email
        if (drivers.some(d => d.email === formData.email)) {
            showMessage('Email address already exists', 'error');
            return;
        }

        // Add new driver
        const newDriver = {
            id: Math.max(...drivers.map(d => d.id)) + 1,
            ...formData
        };

        drivers.push(newDriver);
        filteredDrivers = [...drivers];
        renderDriversTable();
        closeAddDriverModal();
        showMessage('Driver added successfully', 'success');
    }

    function updateDriver() {
        const driverId = parseInt(document.getElementById('editDriverId').value);
        const formData = {
            employeeId: document.getElementById('editEmployeeId').value,
            firstName: document.getElementById('editFirstName').value,
            lastName: document.getElementById('editLastName').value,
            email: document.getElementById('editEmail').value,
            phone: document.getElementById('editPhone').value,
            dateOfBirth: document.getElementById('editDateOfBirth').value,
            licenseNumber: document.getElementById('editLicenseNumber').value,
            licenseType: document.getElementById('editLicenseType').value,
            licenseExpiry: document.getElementById('editLicenseExpiry').value,
            status: document.getElementById('editStatus').value,
            address: document.getElementById('editAddress').value,
            emergencyContact: document.getElementById('editEmergencyContact').value
        };

        // Validate required fields
        const requiredFields = ['employeeId', 'firstName', 'lastName', 'email', 'phone', 'dateOfBirth', 'licenseNumber', 'licenseType', 'licenseExpiry', 'address'];
        for (let field of requiredFields) {
            if (!formData[field]) {
                showMessage('Please fill in all required fields', 'error');
                return;
            }
        }

        // Check for duplicate employee ID (excluding current driver)
        if (drivers.some(d => d.employeeId === formData.employeeId && d.id !== driverId)) {
            showMessage('Employee ID already exists', 'error');
            return;
        }

        // Update driver
        const driverIndex = drivers.findIndex(d => d.id === driverId);
        if (driverIndex !== -1) {
            drivers[driverIndex] = { id: driverId, ...formData };
            filteredDrivers = [...drivers];
            renderDriversTable();
            closeEditDriverModal();
            showMessage('Driver updated successfully', 'success');
        }
    }

    function confirmDeleteDriver(driverId) {
        console.log('=== DELETE BUTTON CLICKED ===');
        console.log('Driver ID:', driverId);
        console.log('Drivers array:', drivers);
        
        const driver = drivers.find(d => d.id === driverId);
        console.log('Found driver:', driver);
        
        if (!driver) {
            console.error('Driver not found with ID:', driverId);
            alert('Driver not found!');
            return;
        }

        // Use simple confirm dialog for now to test
        const confirmed = confirm(`Are you sure you want to delete ${driver.firstName} ${driver.lastName}?\n\nThis action cannot be undone.`);
        
        if (confirmed) {
            console.log('User confirmed deletion');
            deleteDriver(driverId);
        } else {
            console.log('User cancelled deletion');
        }
    }

    function deleteDriver(driverId) {
        console.log('Deleting driver with ID:', driverId);
        const driverIndex = drivers.findIndex(d => d.id === driverId);
        if (driverIndex === -1) {
            console.error('Driver not found for deletion:', driverId);
            showMessage('Driver not found', 'error');
            return;
        }
        
        const deletedDriver = drivers[driverIndex];
        drivers = drivers.filter(d => d.id !== driverId);
        filteredDrivers = [...drivers];
        renderDriversTable();
        closeConfirmationDialog();
        showMessage(`Driver ${deletedDriver.firstName} ${deletedDriver.lastName} deleted successfully`, 'success');
        console.log('Driver deleted successfully');
    }

    function closeConfirmationDialog() {
        const confirmationDialog = document.getElementById('confirmationDialog');
        if (confirmationDialog) {
            confirmationDialog.classList.remove('show');
            setTimeout(() => {
                confirmationDialog.style.display = 'none';
            }, 300);
        }
    }

    function showMessage(message, type) {
        console.log('Showing message:', message, 'Type:', type);
        const messageToast = document.getElementById('messageToast');
        const messageText = document.getElementById('messageText');
        
        if (!messageToast || !messageText) {
            console.error('Message elements not found, using alert fallback');
            alert(message);
            return;
        }
        
        messageText.textContent = message;
        messageToast.className = `message message-${type} show`;
        messageToast.style.display = 'block';
        
        setTimeout(() => {
            messageToast.classList.remove('show');
            setTimeout(() => {
                messageToast.style.display = 'none';
            }, 300);
        }, 3000);
    }

    function formatDateForInput(dateString) {
        if (!dateString) return '';
        // Handle both 'YYYY-MM-DD' and 'YYYY-MM-DD HH:MM:SS' formats
        return dateString.split(' ')[0];
    }

    function closeEditDriverModal() {
        editDriverModal.classList.add('hidden');
        editDriverModal.style.display = 'none';
        editDriverForm.reset();
        document.body.style.overflow = 'auto'; // Re-enable scrolling
    }

    async function handleEditDriverSubmit(e) {
        e.preventDefault();

        const formData = new FormData(editDriverForm);
        const driverId = formData.get('id');

        // Convert FormData to regular object
        const data = {};
        for (let [key, value] of formData.entries()) {
            if (key !== 'id') { // Don't include the ID in the data
                data[key] = value;
            }
        }

        showLoading();

        try {
            // Use POST with method override for better compatibility
            const formDataToSend = new URLSearchParams();
            formDataToSend.append('_method', 'PUT');

            for (let [key, value] of Object.entries(data)) {
                formDataToSend.append(key, value);
            }

            const response = await fetch(`${DRIVER_API_BASE}/${driverId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formDataToSend.toString(),
                credentials: 'same-origin'
            });

            let result = null;
            const contentType = response.headers.get('content-type') || '';

            if (response.status === 204) {
                result = { message: 'Updated successfully' };
            } else if (contentType.includes('application/json')) {
                result = await response.json();
            } else {
                const text = await response.text();
                result = { message: text };
            }

            if (response.ok) {
                alert('Driver updated successfully!');
                closeEditDriverModal();
                await loadDrivers(currentPage);
            } else {
                // Handle validation errors
                if (result.errors) {
                    let errorMessage = 'Validation errors:\n';
                    for (let field in result.errors) {
                        errorMessage += `${field}: ${result.errors[field].join(', ')}\n`;
                    }
                    alert(errorMessage);
                } else {
                    throw new Error(result.message || `Failed to update driver (status ${response.status})`);
                }
            }
        } catch (error) {
            console.error('Error updating driver:', error);
            alert('Error updating driver: ' + error.message);
        } finally {
            hideLoading();
        }
    }
</script>
</body>
</html>