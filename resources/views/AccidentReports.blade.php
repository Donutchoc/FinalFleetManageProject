<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Accident Reports</title>

    <!-- Add Font Awesome and Dashboard CSS -->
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
            <a href="{{ route('dashboard') }}" class="menu-item">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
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
            <a href="{{ route('AccidentReports') }}" class="menu-item active">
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
                <h1>Accident Reports</h1>
                <p>Manage vehicle accident reports</p>
            </div>
            <div class="header-actions">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search reports...">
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

        <div class="dashboard-grid">
            <div class="card">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium card-title">Accident Reports</h3>
                        <button id="addReportBtn" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Report
                        </button>
                    </div>
                </div>

                <!-- Enhanced Search and Filter Section -->
                <div class="accident-search-section">
                    <div class="search-grid">
                        <div class="search-field">
                            <label>Search Reports</label>
                            <div class="search-input">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchInput" placeholder="Search by report ID, vehicle, location, or description...">
                            </div>
                        </div>
                        <div class="search-field">
                            <label>Filter by Status</label>
                            <select id="statusFilter" class="search-select">
                                <option value="">All Statuses</option>
                                <option value="open">Open</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                        <div class="search-field">
                            <div style="display: flex; gap: 12px;">
                                <button id="searchBtn" class="search-btn">
                                    <i class="fas fa-search"></i>
                                    Search
                                </button>
                                <button id="clearBtn" class="clear-btn">
                                    <i class="fas fa-times"></i>
                                    Clear
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reports Table -->
                <div class="px-6 pb-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Report ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="reportsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Reports rows will be populated here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="pagination" class="mt-4 flex justify-between items-center">
                        <!-- Pagination will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Report Modal -->
<div id="addReportModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Accident Report</h2>
            <span class="close" onclick="closeModal('addReportModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addReportForm" class="form-grid">
                <div class="form-group">
                    <label for="add_vehicle">Vehicle</label>
                    <input type="text" id="add_vehicle" required placeholder="e.g., FL-001">
                </div>
                <div class="form-group">
                    <label for="add_date">Date</label>
                    <input type="date" id="add_date" required>
                </div>
                <div class="form-group">
                    <label for="add_location">Location</label>
                    <input type="text" id="add_location" required placeholder="e.g., Main St & 5th Ave">
                </div>
                <div class="form-group">
                    <label for="add_status">Status</label>
                    <select id="add_status" required>
                        <option value="">Select Status</option>
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_driver">Driver</label>
                    <input type="text" id="add_driver" required placeholder="Driver name">
                </div>
                <div class="form-group">
                    <label for="add_severity">Severity</label>
                    <select id="add_severity" required>
                        <option value="">Select Severity</option>
                        <option value="minor">Minor</option>
                        <option value="moderate">Moderate</option>
                        <option value="major">Major</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="form-group form-group-full">
                    <label for="add_description">Description</label>
                    <textarea id="add_description" rows="3" placeholder="Describe the accident..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addReportModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="addReport()">Add Report</button>
        </div>
    </div>
</div>

<!-- Edit Report Modal -->
<div id="editReportModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Accident Report</h2>
            <span class="close" onclick="closeModal('editReportModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editReportForm" class="form-grid">
                <input type="hidden" id="edit_report_id">
                <div class="form-group">
                    <label for="edit_vehicle">Vehicle</label>
                    <input type="text" id="edit_vehicle" required>
                </div>
                <div class="form-group">
                    <label for="edit_date">Date</label>
                    <input type="date" id="edit_date" required>
                </div>
                <div class="form-group">
                    <label for="edit_location">Location</label>
                    <input type="text" id="edit_location" required>
                </div>
                <div class="form-group">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" required>
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_driver">Driver</label>
                    <input type="text" id="edit_driver" required>
                </div>
                <div class="form-group">
                    <label for="edit_severity">Severity</label>
                    <select id="edit_severity" required>
                        <option value="minor">Minor</option>
                        <option value="moderate">Moderate</option>
                        <option value="major">Major</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="form-group form-group-full">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" rows="3"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editReportModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="updateReport()">Update Report</button>
        </div>
    </div>
</div>

<!-- Custom Confirmation Modal -->
<div id="confirmationModal" class="modal">
    <div class="modal-content" style="max-width: 400px;">
        <div class="modal-header">
            <h2 id="confirmTitle">Confirm Action</h2>
            <span class="close" onclick="closeConfirmation()">&times;</span>
        </div>
        <div class="modal-body">
            <p id="confirmMessage">Are you sure you want to proceed?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeConfirmation()">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmButton" onclick="executeConfirmAction()">Confirm</button>
        </div>
    </div>
</div>

<style>
/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    overflow-y: auto;
}

.modal-content {
    background: linear-gradient(135deg, #1e293b, #334155);
    margin: 2% auto;
    padding: 0;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    width: 95%;
    max-width: 600px;
    max-height: 95vh;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.modal-header {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    padding: 1.5rem 2rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
}

.modal-header h2 {
    color: white;
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}

.close {
    color: rgba(255, 255, 255, 0.8);
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s ease;
}

.close:hover {
    color: white;
}

.modal-body {
    padding: 2rem;
    flex: 1;
    overflow-y: auto;
    min-height: 0;
}

.modal-footer {
    background: rgba(30, 41, 59, 0.3);
    padding: 1.5rem 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    flex-shrink: 0;
    position: sticky;
    bottom: 0;
}

/* Form Styles */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group-full {
    grid-column: 1 / -1;
}

.form-group label {
    color: #e2e8f0;
    font-weight: 500;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-group input,
.form-group select,
.form-group textarea {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 8px;
    padding: 0.75rem;
    color: white;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    background: rgba(255, 255, 255, 0.15);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

/* Button Styles */
.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    font-size: 0.875rem;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

.btn-edit {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
}

.btn-edit:hover {
    background: linear-gradient(135deg, #d97706, #b45309);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
}

.btn-delete {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
}

.btn-delete:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

/* Status Badge Styles */
.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
}

.status-open {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.3);
}

.status-in_progress {
    background: rgba(245, 158, 11, 0.2);
    color: #fcd34d;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.status-resolved {
    background: rgba(34, 197, 94, 0.2);
    color: #86efac;
    border: 1px solid rgba(34, 197, 94, 0.3);
}

.status-closed {
    background: rgba(107, 114, 128, 0.2);
    color: #d1d5db;
    border: 1px solid rgba(107, 114, 128, 0.3);
}

/* Severity Badge Styles */
.severity-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
}

.severity-minor {
    background: rgba(34, 197, 94, 0.2);
    color: #86efac;
    border: 1px solid rgba(34, 197, 94, 0.3);
}

.severity-moderate {
    background: rgba(245, 158, 11, 0.2);
    color: #fcd34d;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.severity-major {
    background: rgba(249, 115, 22, 0.2);
    color: #fdba74;
    border: 1px solid rgba(249, 115, 22, 0.3);
}

.severity-critical {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .modal-content {
        width: 98%;
        margin: 1% auto;
        max-height: 98vh;
    }
    
    .modal-header,
    .modal-body,
    .modal-footer {
        padding: 1rem;
    }
    
    .modal-footer {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .modal-footer .btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-height: 600px) {
    .modal-content {
        margin: 1% auto;
        max-height: 98vh;
    }
    
    .modal-header {
        padding: 1rem;
    }
    
    .modal-body {
        padding: 1rem;
    }
    
    .modal-footer {
        padding: 1rem;
    }
    
    .form-grid {
        gap: 1rem;
    }
}
</style>

<script>
// Demo accident reports data
const demoReports = [
    {
        id: 1,
        vehicle: 'FL-001',
        date: '2024-01-15',
        location: 'Main St & 5th Ave',
        status: 'resolved',
        driver: 'John Smith',
        severity: 'minor',
        description: 'Minor fender bender at intersection. No injuries reported.'
    },
    {
        id: 2,
        vehicle: 'FL-003',
        date: '2024-01-20',
        location: 'Highway 101, Mile 45',
        status: 'in_progress',
        driver: 'Sarah Johnson',
        severity: 'moderate',
        description: 'Vehicle collision with guardrail due to weather conditions.'
    },
    {
        id: 3,
        vehicle: 'FL-007',
        date: '2024-01-25',
        location: 'Downtown Parking Lot',
        status: 'open',
        driver: 'Mike Wilson',
        severity: 'minor',
        description: 'Backing accident in parking lot. Minor damage to rear bumper.'
    },
    {
        id: 4,
        vehicle: 'FL-012',
        date: '2024-02-01',
        location: 'Industrial District',
        status: 'closed',
        driver: 'Emily Davis',
        severity: 'major',
        description: 'Collision with delivery truck. Significant front-end damage.'
    },
    {
        id: 5,
        vehicle: 'FL-005',
        date: '2024-02-10',
        location: 'City Center Bridge',
        status: 'resolved',
        driver: 'Robert Brown',
        severity: 'moderate',
        description: 'Side-impact collision during lane change. Driver sustained minor injuries.'
    }
];

// Global variables
let reportsData = [...demoReports];
let confirmationCallback = null;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Initializing Accident Reports');
    loadReports();
    
    // Event listeners
    document.getElementById('addReportBtn').addEventListener('click', function() {
        openModal('addReportModal');
    });
    
    document.getElementById('searchBtn').addEventListener('click', function() {
        searchReports();
    });
    
    // Clear button functionality
    document.getElementById('clearBtn').addEventListener('click', function() {
        clearSearch();
    });
    
    // Real-time search on input
    document.getElementById('searchInput').addEventListener('input', function() {
        searchReports();
    });
    
    // Search on status filter change
    document.getElementById('statusFilter').addEventListener('change', function() {
        searchReports();
    });
    
    // Search on Enter key
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchReports();
        }
    });
    
    // Status filter change
    document.getElementById('statusFilter').addEventListener('change', function() {
        searchReports();
    });
});

function loadReports() {
    console.log('Loading reports...');
    const searchQuery = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    
    let filteredReports = reportsData;
    
    // Apply search filter
    if (searchQuery) {
        filteredReports = filteredReports.filter(report => 
            report.vehicle.toLowerCase().includes(searchQuery) ||
            report.location.toLowerCase().includes(searchQuery) ||
            report.driver.toLowerCase().includes(searchQuery) ||
            report.description.toLowerCase().includes(searchQuery)
        );
    }
    
    // Apply status filter
    if (statusFilter) {
        filteredReports = filteredReports.filter(report => report.status === statusFilter);
    }
    
    displayReports(filteredReports);
}

function displayReports(reports) {
    const tbody = document.getElementById('reportsTableBody');
    
    if (reports.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No accident reports found</td></tr>';
        return;
    }
    
    tbody.innerHTML = reports.map(report => `
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">AR-${String(report.id).padStart(3, '0')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${report.vehicle}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDate(report.date)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${report.location}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="status-badge status-${report.status}">${formatStatus(report.status)}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="btn btn-edit" onclick="editReport(${report.id})">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-delete" onclick="deleteReport(${report.id})" style="margin-left: 0.5rem;">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        </tr>
    `).join('');
    
    console.log('Displayed reports:', reports.length);
}

function searchReports() {
    loadReports();
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
}

function formatStatus(status) {
    return status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
}

// Modal functions
function openModal(modalId) {
    console.log('Opening modal:', modalId);
    document.getElementById(modalId).style.display = 'block';
    
    if (modalId === 'addReportModal') {
        resetAddForm();
    }
}

function closeModal(modalId) {
    console.log('Closing modal:', modalId);
    document.getElementById(modalId).style.display = 'none';
}

function resetAddForm() {
    document.getElementById('addReportForm').reset();
    document.getElementById('add_date').value = new Date().toISOString().split('T')[0];
}

// CRUD Functions
function addReport() {
    console.log('Adding new report...');
    
    showConfirmation(
        'Add New Report',
        'Are you sure you want to add this accident report?',
        function() {
            performAddReport();
        },
        'Add Report'
    );
}

function performAddReport() {
    const newReport = {
        id: Math.max(...reportsData.map(report => report.id)) + 1,
        vehicle: document.getElementById('add_vehicle').value,
        date: document.getElementById('add_date').value,
        location: document.getElementById('add_location').value,
        status: document.getElementById('add_status').value,
        driver: document.getElementById('add_driver').value,
        severity: document.getElementById('add_severity').value,
        description: document.getElementById('add_description').value
    };
    
    reportsData.push(newReport);
    closeModal('addReportModal');
    loadReports();
    showMessage('Accident report added successfully!', 'success');
}

function editReport(reportId) {
    console.log('Editing report:', reportId);
    
    const report = reportsData.find(r => r.id === reportId);
    if (!report) {
        showMessage('Report not found', 'error');
        return;
    }
    
    // Populate edit form
    document.getElementById('edit_report_id').value = report.id;
    document.getElementById('edit_vehicle').value = report.vehicle;
    document.getElementById('edit_date').value = report.date;
    document.getElementById('edit_location').value = report.location;
    document.getElementById('edit_status').value = report.status;
    document.getElementById('edit_driver').value = report.driver;
    document.getElementById('edit_severity').value = report.severity;
    document.getElementById('edit_description').value = report.description;
    
    openModal('editReportModal');
}

function updateReport() {
    console.log('Updating report...');
    
    showConfirmation(
        'Update Report',
        'Are you sure you want to update this accident report?',
        function() {
            performUpdateReport();
        },
        'Update Report'
    );
}

function performUpdateReport() {
    const reportId = parseInt(document.getElementById('edit_report_id').value);
    const reportIndex = reportsData.findIndex(report => report.id === reportId);
    
    if (reportIndex === -1) {
        showMessage('Report not found', 'error');
        return;
    }
    
    reportsData[reportIndex] = {
        ...reportsData[reportIndex],
        vehicle: document.getElementById('edit_vehicle').value,
        date: document.getElementById('edit_date').value,
        location: document.getElementById('edit_location').value,
        status: document.getElementById('edit_status').value,
        driver: document.getElementById('edit_driver').value,
        severity: document.getElementById('edit_severity').value,
        description: document.getElementById('edit_description').value
    };
    
    closeModal('editReportModal');
    loadReports();
    showMessage('Accident report updated successfully!', 'success');
}

function deleteReport(reportId) {
    console.log('Deleting report:', reportId);
    
    const report = reportsData.find(r => r.id === reportId);
    if (!report) {
        showMessage('Report not found', 'error');
        return;
    }
    
    showConfirmation(
        'Delete Report',
        `Are you sure you want to delete report AR-${String(reportId).padStart(3, '0')} for vehicle ${report.vehicle}?\n\nThis action cannot be undone.`,
        function() {
            performDeleteReport(reportId);
        },
        'Delete Report'
    );
}

function performDeleteReport(reportId) {
    reportsData = reportsData.filter(report => report.id !== reportId);
    loadReports();
    showMessage('Accident report deleted successfully!', 'success');
}

// Custom confirmation dialog functions
function showConfirmation(title, message, callback, buttonText = 'Confirm') {
    document.getElementById('confirmTitle').textContent = title;
    document.getElementById('confirmMessage').textContent = message;
    document.getElementById('confirmButton').textContent = buttonText;
    confirmationCallback = callback;
    document.getElementById('confirmationModal').style.display = 'block';
}

function closeConfirmation() {
    document.getElementById('confirmationModal').style.display = 'none';
    confirmationCallback = null;
}

function executeConfirmAction() {
    if (confirmationCallback) {
        confirmationCallback();
        confirmationCallback = null;
    }
    closeConfirmation();
}

function showMessage(message, type = 'info') {
    console.log('Message:', message, 'Type:', type);
    
    // Create or update message element
    let messageEl = document.getElementById('message');
    if (!messageEl) {
        messageEl = document.createElement('div');
        messageEl.id = 'message';
        messageEl.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        `;
        document.body.appendChild(messageEl);
    }
    
    // Set message and style based on type
    messageEl.textContent = message;
    const colors = {
        success: '#10b981',
        error: '#ef4444',
        warning: '#f59e0b',
        info: '#3b82f6'
    };
    messageEl.style.backgroundColor = colors[type] || colors.info;
    messageEl.style.display = 'block';
    
    // Auto hide after 3 seconds
    setTimeout(() => {
        messageEl.style.display = 'none';
    }, 3000);
}
</script>
</body>
</html>