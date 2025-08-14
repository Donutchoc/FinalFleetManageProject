<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Insurance Management</title>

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
            <a href="{{ route('InsuranceManagement') }}" class="menu-item active">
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
                <h1>Insurance Management</h1>
                <p>Manage vehicle insurance policies</p>
            </div>
            <div class="header-actions">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search policies...">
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
                        <h3 class="text-lg font-medium card-title">Insurance Policies</h3>
                        <button id="addPolicyBtn" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Policy
                        </button>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="px-6 pb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="form-label">Search</label>
                            <input type="text" id="searchInput" placeholder="Search policies..."
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select id="statusFilter" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="expired">Expired</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button id="searchBtn" class="btn btn-secondary">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Policies Table -->
                <div class="px-6 pb-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Policy Number</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="policiesTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Policies rows will be populated here -->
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

<!-- Add Policy Modal -->
<div id="addPolicyModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Insurance Policy</h2>
            <span class="close" onclick="closeModal('addPolicyModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addPolicyForm" class="form-grid">
                <div class="form-group">
                    <label for="add_policy_number">Policy Number</label>
                    <input type="text" id="add_policy_number" required placeholder="e.g., INS-2024-001">
                </div>
                <div class="form-group">
                    <label for="add_vehicle">Vehicle</label>
                    <input type="text" id="add_vehicle" required placeholder="e.g., FL-001">
                </div>
                <div class="form-group">
                    <label for="add_provider">Insurance Provider</label>
                    <input type="text" id="add_provider" required placeholder="e.g., State Farm">
                </div>
                <div class="form-group">
                    <label for="add_type">Policy Type</label>
                    <select id="add_type" required>
                        <option value="">Select Type</option>
                        <option value="comprehensive">Comprehensive</option>
                        <option value="liability">Liability</option>
                        <option value="collision">Collision</option>
                        <option value="full_coverage">Full Coverage</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_start_date">Start Date</label>
                    <input type="date" id="add_start_date" required>
                </div>
                <div class="form-group">
                    <label for="add_expiry_date">Expiry Date</label>
                    <input type="date" id="add_expiry_date" required>
                </div>
                <div class="form-group">
                    <label for="add_premium">Annual Premium ($)</label>
                    <input type="number" id="add_premium" step="0.01" min="0" required placeholder="e.g., 1200.00">
                </div>
                <div class="form-group">
                    <label for="add_deductible">Deductible ($)</label>
                    <input type="number" id="add_deductible" step="0.01" min="0" required placeholder="e.g., 500.00">
                </div>
                <div class="form-group form-group-full">
                    <label for="add_coverage_details">Coverage Details</label>
                    <textarea id="add_coverage_details" rows="3" placeholder="Describe coverage details..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addPolicyModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="addPolicy()">Add Policy</button>
        </div>
    </div>
</div>

<!-- Edit Policy Modal -->
<div id="editPolicyModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Insurance Policy</h2>
            <span class="close" onclick="closeModal('editPolicyModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editPolicyForm" class="form-grid">
                <input type="hidden" id="edit_policy_id">
                <div class="form-group">
                    <label for="edit_policy_number">Policy Number</label>
                    <input type="text" id="edit_policy_number" required>
                </div>
                <div class="form-group">
                    <label for="edit_vehicle">Vehicle</label>
                    <input type="text" id="edit_vehicle" required>
                </div>
                <div class="form-group">
                    <label for="edit_provider">Insurance Provider</label>
                    <input type="text" id="edit_provider" required>
                </div>
                <div class="form-group">
                    <label for="edit_type">Policy Type</label>
                    <select id="edit_type" required>
                        <option value="comprehensive">Comprehensive</option>
                        <option value="liability">Liability</option>
                        <option value="collision">Collision</option>
                        <option value="full_coverage">Full Coverage</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_start_date">Start Date</label>
                    <input type="date" id="edit_start_date" required>
                </div>
                <div class="form-group">
                    <label for="edit_expiry_date">Expiry Date</label>
                    <input type="date" id="edit_expiry_date" required>
                </div>
                <div class="form-group">
                    <label for="edit_premium">Annual Premium ($)</label>
                    <input type="number" id="edit_premium" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_deductible">Deductible ($)</label>
                    <input type="number" id="edit_deductible" step="0.01" min="0" required>
                </div>
                <div class="form-group form-group-full">
                    <label for="edit_coverage_details">Coverage Details</label>
                    <textarea id="edit_coverage_details" rows="3"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editPolicyModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="updatePolicy()">Update Policy</button>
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

.status-active {
    background: rgba(34, 197, 94, 0.2);
    color: #86efac;
    border: 1px solid rgba(34, 197, 94, 0.3);
}

.status-expired {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.3);
}

.status-pending {
    background: rgba(245, 158, 11, 0.2);
    color: #fcd34d;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.status-cancelled {
    background: rgba(107, 114, 128, 0.2);
    color: #d1d5db;
    border: 1px solid rgba(107, 114, 128, 0.3);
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
// Demo insurance policies data
const demoPolicies = [
    {
        id: 1,
        policy_number: 'INS-2024-001',
        vehicle: 'FL-001',
        provider: 'State Farm',
        type: 'comprehensive',
        start_date: '2024-01-01',
        expiry_date: '2024-12-31',
        premium: 1200.00,
        deductible: 500.00,
        status: 'active',
        coverage_details: 'Full comprehensive coverage including collision, liability, and theft protection.'
    },
    {
        id: 2,
        policy_number: 'INS-2024-002',
        vehicle: 'FL-003',
        provider: 'Allstate',
        type: 'full_coverage',
        start_date: '2024-02-15',
        expiry_date: '2025-02-14',
        premium: 1450.00,
        deductible: 750.00,
        status: 'active',
        coverage_details: 'Full coverage with roadside assistance and rental car coverage.'
    },
    {
        id: 3,
        policy_number: 'INS-2023-045',
        vehicle: 'FL-007',
        provider: 'GEICO',
        type: 'liability',
        start_date: '2023-06-01',
        expiry_date: '2024-05-31',
        premium: 800.00,
        deductible: 250.00,
        status: 'expired',
        coverage_details: 'Basic liability coverage as required by state law.'
    },
    {
        id: 4,
        policy_number: 'INS-2024-003',
        vehicle: 'FL-012',
        provider: 'Progressive',
        type: 'collision',
        start_date: '2024-03-01',
        expiry_date: '2025-02-28',
        premium: 950.00,
        deductible: 400.00,
        status: 'pending',
        coverage_details: 'Collision coverage with glass protection and emergency roadside service.'
    },
    {
        id: 5,
        policy_number: 'INS-2024-004',
        vehicle: 'FL-005',
        provider: 'Liberty Mutual',
        type: 'comprehensive',
        start_date: '2024-01-15',
        expiry_date: '2025-01-14',
        premium: 1350.00,
        deductible: 600.00,
        status: 'active',
        coverage_details: 'Comprehensive coverage with new car replacement and accident forgiveness.'
    }
];

// Global variables
let policiesData = [...demoPolicies];
let confirmationCallback = null;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Initializing Insurance Management');
    loadPolicies();
    
    // Event listeners
    document.getElementById('addPolicyBtn').addEventListener('click', function() {
        openModal('addPolicyModal');
    });
    
    document.getElementById('searchBtn').addEventListener('click', function() {
        searchPolicies();
    });
    
    // Search on Enter key
    const searchInputs = document.querySelectorAll('#searchInput');
    searchInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchPolicies();
            }
        });
    });
    
    // Status filter change
    document.getElementById('statusFilter').addEventListener('change', function() {
        searchPolicies();
    });
});

function loadPolicies() {
    console.log('Loading policies...');
    const searchInputs = document.querySelectorAll('#searchInput');
    const searchQuery = searchInputs[1] ? searchInputs[1].value.toLowerCase() : '';
    const statusFilter = document.getElementById('statusFilter').value;
    
    let filteredPolicies = policiesData;
    
    // Apply search filter
    if (searchQuery) {
        filteredPolicies = filteredPolicies.filter(policy => 
            policy.policy_number.toLowerCase().includes(searchQuery) ||
            policy.vehicle.toLowerCase().includes(searchQuery) ||
            policy.provider.toLowerCase().includes(searchQuery) ||
            policy.coverage_details.toLowerCase().includes(searchQuery)
        );
    }
    
    // Apply status filter
    if (statusFilter) {
        filteredPolicies = filteredPolicies.filter(policy => policy.status === statusFilter);
    }
    
    displayPolicies(filteredPolicies);
}

function displayPolicies(policies) {
    const tbody = document.getElementById('policiesTableBody');
    
    if (policies.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No insurance policies found</td></tr>';
        return;
    }
    
    tbody.innerHTML = policies.map(policy => `
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${policy.policy_number}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${policy.vehicle}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${policy.provider}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDate(policy.expiry_date)}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="status-badge status-${policy.status}">${formatStatus(policy.status)}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="btn btn-edit" onclick="editPolicy(${policy.id})">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-delete" onclick="deletePolicy(${policy.id})" style="margin-left: 0.5rem;">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        </tr>
    `).join('');
    
    console.log('Displayed policies:', policies.length);
}

function searchPolicies() {
    loadPolicies();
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
    
    if (modalId === 'addPolicyModal') {
        resetAddForm();
    }
}

function closeModal(modalId) {
    console.log('Closing modal:', modalId);
    document.getElementById(modalId).style.display = 'none';
}

function resetAddForm() {
    document.getElementById('addPolicyForm').reset();
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('add_start_date').value = today;
    
    // Set expiry date to one year from today
    const nextYear = new Date();
    nextYear.setFullYear(nextYear.getFullYear() + 1);
    document.getElementById('add_expiry_date').value = nextYear.toISOString().split('T')[0];
}

// CRUD Functions
function addPolicy() {
    console.log('Adding new policy...');
    
    showConfirmation(
        'Add New Policy',
        'Are you sure you want to add this insurance policy?',
        function() {
            performAddPolicy();
        },
        'Add Policy'
    );
}

function performAddPolicy() {
    const newPolicy = {
        id: Math.max(...policiesData.map(policy => policy.id)) + 1,
        policy_number: document.getElementById('add_policy_number').value,
        vehicle: document.getElementById('add_vehicle').value,
        provider: document.getElementById('add_provider').value,
        type: document.getElementById('add_type').value,
        start_date: document.getElementById('add_start_date').value,
        expiry_date: document.getElementById('add_expiry_date').value,
        premium: parseFloat(document.getElementById('add_premium').value),
        deductible: parseFloat(document.getElementById('add_deductible').value),
        status: 'active',
        coverage_details: document.getElementById('add_coverage_details').value
    };
    
    policiesData.push(newPolicy);
    closeModal('addPolicyModal');
    loadPolicies();
    showMessage('Insurance policy added successfully!', 'success');
}

function editPolicy(policyId) {
    console.log('Editing policy:', policyId);
    
    const policy = policiesData.find(p => p.id === policyId);
    if (!policy) {
        showMessage('Policy not found', 'error');
        return;
    }
    
    // Populate edit form
    document.getElementById('edit_policy_id').value = policy.id;
    document.getElementById('edit_policy_number').value = policy.policy_number;
    document.getElementById('edit_vehicle').value = policy.vehicle;
    document.getElementById('edit_provider').value = policy.provider;
    document.getElementById('edit_type').value = policy.type;
    document.getElementById('edit_start_date').value = policy.start_date;
    document.getElementById('edit_expiry_date').value = policy.expiry_date;
    document.getElementById('edit_premium').value = policy.premium;
    document.getElementById('edit_deductible').value = policy.deductible;
    document.getElementById('edit_coverage_details').value = policy.coverage_details;
    
    openModal('editPolicyModal');
}

function updatePolicy() {
    console.log('Updating policy...');
    
    showConfirmation(
        'Update Policy',
        'Are you sure you want to update this insurance policy?',
        function() {
            performUpdatePolicy();
        },
        'Update Policy'
    );
}

function performUpdatePolicy() {
    const policyId = parseInt(document.getElementById('edit_policy_id').value);
    const policyIndex = policiesData.findIndex(policy => policy.id === policyId);
    
    if (policyIndex === -1) {
        showMessage('Policy not found', 'error');
        return;
    }
    
    policiesData[policyIndex] = {
        ...policiesData[policyIndex],
        policy_number: document.getElementById('edit_policy_number').value,
        vehicle: document.getElementById('edit_vehicle').value,
        provider: document.getElementById('edit_provider').value,
        type: document.getElementById('edit_type').value,
        start_date: document.getElementById('edit_start_date').value,
        expiry_date: document.getElementById('edit_expiry_date').value,
        premium: parseFloat(document.getElementById('edit_premium').value),
        deductible: parseFloat(document.getElementById('edit_deductible').value),
        coverage_details: document.getElementById('edit_coverage_details').value
    };
    
    closeModal('editPolicyModal');
    loadPolicies();
    showMessage('Insurance policy updated successfully!', 'success');
}

function deletePolicy(policyId) {
    console.log('Deleting policy:', policyId);
    
    const policy = policiesData.find(p => p.id === policyId);
    if (!policy) {
        showMessage('Policy not found', 'error');
        return;
    }
    
    showConfirmation(
        'Delete Policy',
        `Are you sure you want to delete policy ${policy.policy_number} for vehicle ${policy.vehicle}?\n\nThis action cannot be undone.`,
        function() {
            performDeletePolicy(policyId);
        },
        'Delete Policy'
    );
}

function performDeletePolicy(policyId) {
    policiesData = policiesData.filter(policy => policy.id !== policyId);
    loadPolicies();
    showMessage('Insurance policy deleted successfully!', 'success');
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