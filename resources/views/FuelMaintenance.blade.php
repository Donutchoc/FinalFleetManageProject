<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Fuel & Maintenance</title>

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
            <a href="{{ route('FuelMaintenance') }}" class="menu-item active">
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
                <h1>Fuel & Maintenance</h1>
                <p>Manage fuel records and maintenance activities</p>
            </div>
            <div class="header-actions">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search records...">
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
                        <h3 class="text-lg font-medium card-title">Fuel Records</h3>
                        <button id="addFuelRecordBtn" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Fuel Record
                        </button>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="px-6 pb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="form-label">Search</label>
                            <input type="text" id="searchInput" placeholder="Search fuel records..."
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Vehicle</label>
                            <select id="vehicleFilter" class="form-select">
                                <option value="">All Vehicles</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Fuel Type</label>
                            <select id="fuelTypeFilter" class="form-select">
                                <option value="">All Types</option>
                                <option value="gasoline">Gasoline</option>
                                <option value="diesel">Diesel</option>
                                <option value="electric">Electric</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button id="searchBtn" class="btn btn-secondary">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Fuel Records Table -->
                <div class="px-6 pb-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fuel Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity (L)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mileage</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="fuelRecordsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Fuel records rows will be populated here -->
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

<!-- Add Fuel Record Modal -->
<div id="addFuelRecordModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Fuel Record</h2>
            <span class="close" onclick="closeModal('addFuelRecordModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addFuelRecordForm" class="form-grid">
                <div class="form-group">
                    <label for="add_vehicle">Vehicle</label>
                    <input type="text" id="add_vehicle" required placeholder="e.g., FL-001">
                </div>
                <div class="form-group">
                    <label for="add_date">Date</label>
                    <input type="date" id="add_date" required>
                </div>
                <div class="form-group">
                    <label for="add_fuel_type">Fuel Type</label>
                    <select id="add_fuel_type" required>
                        <option value="">Select Fuel Type</option>
                        <option value="gasoline">Gasoline</option>
                        <option value="diesel">Diesel</option>
                        <option value="electric">Electric</option>
                        <option value="hybrid">Hybrid</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_quantity">Quantity (L)</label>
                    <input type="number" id="add_quantity" step="0.01" min="0" required placeholder="e.g., 45.5">
                </div>
                <div class="form-group">
                    <label for="add_cost">Total Cost ($)</label>
                    <input type="number" id="add_cost" step="0.01" min="0" required placeholder="e.g., 65.75">
                </div>
                <div class="form-group">
                    <label for="add_mileage">Current Mileage (km)</label>
                    <input type="number" id="add_mileage" min="0" required placeholder="e.g., 125000">
                </div>
                <div class="form-group">
                    <label for="add_station">Gas Station</label>
                    <input type="text" id="add_station" placeholder="e.g., Shell, BP, Exxon">
                </div>
                <div class="form-group">
                    <label for="add_driver">Driver</label>
                    <input type="text" id="add_driver" placeholder="Driver name">
                </div>
                <div class="form-group form-group-full">
                    <label for="add_notes">Notes</label>
                    <textarea id="add_notes" rows="3" placeholder="Additional notes..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addFuelRecordModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="addFuelRecord()">Add Record</button>
        </div>
    </div>
</div>

<!-- Edit Fuel Record Modal -->
<div id="editFuelRecordModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Fuel Record</h2>
            <span class="close" onclick="closeModal('editFuelRecordModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editFuelRecordForm" class="form-grid">
                <input type="hidden" id="edit_record_id">
                <div class="form-group">
                    <label for="edit_vehicle">Vehicle</label>
                    <input type="text" id="edit_vehicle" required>
                </div>
                <div class="form-group">
                    <label for="edit_date">Date</label>
                    <input type="date" id="edit_date" required>
                </div>
                <div class="form-group">
                    <label for="edit_fuel_type">Fuel Type</label>
                    <select id="edit_fuel_type" required>
                        <option value="gasoline">Gasoline</option>
                        <option value="diesel">Diesel</option>
                        <option value="electric">Electric</option>
                        <option value="hybrid">Hybrid</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_quantity">Quantity (L)</label>
                    <input type="number" id="edit_quantity" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_cost">Total Cost ($)</label>
                    <input type="number" id="edit_cost" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_mileage">Current Mileage (km)</label>
                    <input type="number" id="edit_mileage" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_station">Gas Station</label>
                    <input type="text" id="edit_station">
                </div>
                <div class="form-group">
                    <label for="edit_driver">Driver</label>
                    <input type="text" id="edit_driver">
                </div>
                <div class="form-group form-group-full">
                    <label for="edit_notes">Notes</label>
                    <textarea id="edit_notes" rows="3"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editFuelRecordModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="updateFuelRecord()">Update Record</button>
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
</style>

<script>
// Demo fuel records data
const demoFuelRecords = [
    { id: 1, vehicle: 'FL-001', date: '2024-01-15', fuel_type: 'gasoline', quantity: 45.2, cost: 67.80, mileage: 125000, station: 'Shell Station', driver: 'John Smith', notes: 'Regular fill-up during route inspection' },
    { id: 2, vehicle: 'FL-003', date: '2024-01-18', fuel_type: 'diesel', quantity: 52.7, cost: 78.45, mileage: 98500, station: 'BP Truck Stop', driver: 'Sarah Johnson', notes: 'Long haul refuel' },
    { id: 3, vehicle: 'FL-007', date: '2024-01-20', fuel_type: 'electric', quantity: 0, cost: 25.30, mileage: 45000, station: 'Tesla Supercharger', driver: 'Mike Wilson', notes: 'Fast charging session - 80% capacity' },
    { id: 4, vehicle: 'FL-012', date: '2024-01-22', fuel_type: 'gasoline', quantity: 38.9, cost: 58.35, mileage: 87200, station: 'Exxon', driver: 'Emily Davis', notes: 'Emergency refuel during delivery' },
    { id: 5, vehicle: 'FL-005', date: '2024-01-25', fuel_type: 'hybrid', quantity: 35.1, cost: 52.65, mileage: 112000, station: 'Chevron', driver: 'Robert Brown', notes: 'Hybrid system performing well' },
    { id: 6, vehicle: 'FL-009', date: '2024-01-28', fuel_type: 'diesel', quantity: 48.3, cost: 71.20, mileage: 156000, station: 'Shell Truck Stop', driver: 'Lisa Garcia', notes: 'Scheduled maintenance route fuel-up' }
];

let fuelRecordsData = [...demoFuelRecords];
let confirmationCallback = null;

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Initializing Fuel & Maintenance');
    loadFuelRecords();
    populateVehicleFilter();
    
    document.getElementById('addFuelRecordBtn').addEventListener('click', function() {
        openModal('addFuelRecordModal');
    });
    
    document.getElementById('searchBtn').addEventListener('click', function() {
        searchFuelRecords();
    });
    
    // Search on Enter key
    const searchInputs = document.querySelectorAll('#searchInput');
    searchInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchFuelRecords();
            }
        });
    });
    
    // Filter change events
    document.getElementById('vehicleFilter').addEventListener('change', function() {
        searchFuelRecords();
    });
    
    document.getElementById('fuelTypeFilter').addEventListener('change', function() {
        searchFuelRecords();
    });
});

function loadFuelRecords() {
    const searchInputs = document.querySelectorAll('#searchInput');
    const searchQuery = searchInputs[1] ? searchInputs[1].value.toLowerCase() : '';
    const vehicleFilter = document.getElementById('vehicleFilter').value;
    const fuelTypeFilter = document.getElementById('fuelTypeFilter').value;
    
    let filteredRecords = fuelRecordsData;
    
    // Apply search filter
    if (searchQuery) {
        filteredRecords = filteredRecords.filter(record => 
            record.vehicle.toLowerCase().includes(searchQuery) ||
            record.station.toLowerCase().includes(searchQuery) ||
            record.driver.toLowerCase().includes(searchQuery) ||
            record.notes.toLowerCase().includes(searchQuery)
        );
    }
    
    // Apply vehicle filter
    if (vehicleFilter) {
        filteredRecords = filteredRecords.filter(record => record.vehicle === vehicleFilter);
    }
    
    // Apply fuel type filter
    if (fuelTypeFilter) {
        filteredRecords = filteredRecords.filter(record => record.fuel_type === fuelTypeFilter);
    }
    
    displayFuelRecords(filteredRecords);
}

function displayFuelRecords(records) {
    const tbody = document.getElementById('fuelRecordsTableBody');
    
    if (records.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No fuel records found</td></tr>';
        return;
    }
    
    tbody.innerHTML = records.map(record => `
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${record.vehicle}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDate(record.date)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatFuelType(record.fuel_type)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${record.fuel_type === 'electric' ? 'N/A' : record.quantity.toFixed(1)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">$${record.cost.toFixed(2)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${record.mileage.toLocaleString()} km</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="btn btn-edit" onclick="editFuelRecord(${record.id})">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-delete" onclick="deleteFuelRecord(${record.id})" style="margin-left: 0.5rem;">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        </tr>
    `).join('');
}

function populateVehicleFilter() {
    const vehicleFilter = document.getElementById('vehicleFilter');
    const vehicles = [...new Set(fuelRecordsData.map(record => record.vehicle))].sort();
    
    // Clear existing options except "All Vehicles"
    vehicleFilter.innerHTML = '<option value="">All Vehicles</option>';
    
    vehicles.forEach(vehicle => {
        const option = document.createElement('option');
        option.value = vehicle;
        option.textContent = vehicle;
        vehicleFilter.appendChild(option);
    });
}

function searchFuelRecords() {
    loadFuelRecords();
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
}

function formatFuelType(fuelType) {
    return fuelType.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    
    if (modalId === 'addFuelRecordModal') {
        resetAddForm();
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function resetAddForm() {
    document.getElementById('addFuelRecordForm').reset();
    document.getElementById('add_date').value = new Date().toISOString().split('T')[0];
}

// CRUD Functions
function addFuelRecord() {
    showConfirmation(
        'Add New Record',
        'Are you sure you want to add this fuel record?',
        function() {
            performAddFuelRecord();
        },
        'Add Record'
    );
}

function performAddFuelRecord() {
    const newRecord = {
        id: Math.max(...fuelRecordsData.map(record => record.id)) + 1,
        vehicle: document.getElementById('add_vehicle').value,
        date: document.getElementById('add_date').value,
        fuel_type: document.getElementById('add_fuel_type').value,
        quantity: parseFloat(document.getElementById('add_quantity').value) || 0,
        cost: parseFloat(document.getElementById('add_cost').value),
        mileage: parseInt(document.getElementById('add_mileage').value),
        station: document.getElementById('add_station').value,
        driver: document.getElementById('add_driver').value,
        notes: document.getElementById('add_notes').value
    };
    
    fuelRecordsData.push(newRecord);
    closeModal('addFuelRecordModal');
    loadFuelRecords();
    populateVehicleFilter();
    showMessage('Fuel record added successfully!', 'success');
}

function editFuelRecord(recordId) {
    const record = fuelRecordsData.find(r => r.id === recordId);
    if (!record) {
        showMessage('Record not found', 'error');
        return;
    }
    
    // Populate edit form
    document.getElementById('edit_record_id').value = record.id;
    document.getElementById('edit_vehicle').value = record.vehicle;
    document.getElementById('edit_date').value = record.date;
    document.getElementById('edit_fuel_type').value = record.fuel_type;
    document.getElementById('edit_quantity').value = record.quantity;
    document.getElementById('edit_cost').value = record.cost;
    document.getElementById('edit_mileage').value = record.mileage;
    document.getElementById('edit_station').value = record.station;
    document.getElementById('edit_driver').value = record.driver;
    document.getElementById('edit_notes').value = record.notes;
    
    openModal('editFuelRecordModal');
}

function updateFuelRecord() {
    showConfirmation(
        'Update Record',
        'Are you sure you want to update this fuel record?',
        function() {
            performUpdateFuelRecord();
        },
        'Update Record'
    );
}

function performUpdateFuelRecord() {
    const recordId = parseInt(document.getElementById('edit_record_id').value);
    const recordIndex = fuelRecordsData.findIndex(record => record.id === recordId);
    
    if (recordIndex === -1) {
        showMessage('Record not found', 'error');
        return;
    }
    
    fuelRecordsData[recordIndex] = {
        ...fuelRecordsData[recordIndex],
        vehicle: document.getElementById('edit_vehicle').value,
        date: document.getElementById('edit_date').value,
        fuel_type: document.getElementById('edit_fuel_type').value,
        quantity: parseFloat(document.getElementById('edit_quantity').value) || 0,
        cost: parseFloat(document.getElementById('edit_cost').value),
        mileage: parseInt(document.getElementById('edit_mileage').value),
        station: document.getElementById('edit_station').value,
        driver: document.getElementById('edit_driver').value,
        notes: document.getElementById('edit_notes').value
    };
    
    closeModal('editFuelRecordModal');
    loadFuelRecords();
    populateVehicleFilter();
    showMessage('Fuel record updated successfully!', 'success');
}

function deleteFuelRecord(recordId) {
    const record = fuelRecordsData.find(r => r.id === recordId);
    if (!record) {
        showMessage('Record not found', 'error');
        return;
    }
    
    showConfirmation(
        'Delete Record',
        `Are you sure you want to delete the fuel record for vehicle ${record.vehicle} on ${formatDate(record.date)}?\n\nThis action cannot be undone.`,
        function() {
            performDeleteFuelRecord(recordId);
        },
        'Delete Record'
    );
}

function performDeleteFuelRecord(recordId) {
    fuelRecordsData = fuelRecordsData.filter(record => record.id !== recordId);
    loadFuelRecords();
    populateVehicleFilter();
    showMessage('Fuel record deleted successfully!', 'success');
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
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        `;
        document.body.appendChild(messageEl);
    }
    
    // Set message style based on type
    if (type === 'success') {
        messageEl.style.background = 'linear-gradient(135deg, #10b981, #059669)';
    } else if (type === 'error') {
        messageEl.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
    } else {
        messageEl.style.background = 'linear-gradient(135deg, #3b82f6, #1d4ed8)';
    }
    
    messageEl.textContent = message;
    messageEl.style.display = 'block';
    
    // Auto-hide after 3 seconds
    setTimeout(() => {
        if (messageEl) {
            messageEl.style.display = 'none';
        }
    }, 3000);
}
</script>
</body>
</html>