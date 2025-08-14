<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Trip Management</title>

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
            <a href="{{ route('TripManagement') }}" class="menu-item active">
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
                <h1>Trip Management</h1>
                <p>Manage vehicle trips and routes</p>
            </div>
            <div class="header-actions">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search trips...">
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
                        <h3 class="text-lg font-medium card-title">Trips</h3>
                        <button id="addTripBtn" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Trip
                        </button>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="px-6 pb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="form-label">Search</label>
                            <input type="text" id="searchInput" placeholder="Search trips..."
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select id="statusFilter" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Vehicle</label>
                            <select id="vehicleFilter" class="form-select">
                                <option value="">All Vehicles</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button id="searchBtn" class="btn btn-secondary">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Trips Table -->
                <div class="px-6 pb-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tripsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Trip rows will be populated here -->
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

<!-- Add Trip Modal -->
<div id="addTripModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Trip</h2>
            <span class="close" onclick="closeModal('addTripModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addTripForm" class="form-grid">
                <div class="form-group">
                    <label for="add_vehicle">Vehicle</label>
                    <input type="text" id="add_vehicle" required placeholder="e.g., FL-001">
                </div>
                <div class="form-group">
                    <label for="add_driver">Driver</label>
                    <input type="text" id="add_driver" required placeholder="Driver name">
                </div>
                <div class="form-group">
                    <label for="add_origin">Origin</label>
                    <input type="text" id="add_origin" required placeholder="Starting location">
                </div>
                <div class="form-group">
                    <label for="add_destination">Destination</label>
                    <input type="text" id="add_destination" required placeholder="End location">
                </div>
                <div class="form-group">
                    <label for="add_start_time">Start Time</label>
                    <input type="datetime-local" id="add_start_time" required>
                </div>
                <div class="form-group">
                    <label for="add_estimated_duration">Estimated Duration (hours)</label>
                    <input type="number" id="add_estimated_duration" step="0.5" min="0" required placeholder="e.g., 3.5">
                </div>
                <div class="form-group">
                    <label for="add_distance">Distance (km)</label>
                    <input type="number" id="add_distance" step="0.1" min="0" required placeholder="e.g., 150.5">
                </div>
                <div class="form-group">
                    <label for="add_status">Status</label>
                    <select id="add_status" required>
                        <option value="">Select Status</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_cargo_type">Cargo Type</label>
                    <input type="text" id="add_cargo_type" placeholder="e.g., Electronics, Food, etc.">
                </div>
                <div class="form-group">
                    <label for="add_cargo_weight">Cargo Weight (kg)</label>
                    <input type="number" id="add_cargo_weight" step="0.1" min="0" placeholder="e.g., 500.5">
                </div>
                <div class="form-group form-group-full">
                    <label for="add_notes">Notes</label>
                    <textarea id="add_notes" rows="3" placeholder="Additional trip notes..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('addTripModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="addTrip()">Add Trip</button>
        </div>
    </div>
</div>

<!-- Edit Trip Modal -->
<div id="editTripModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Trip</h2>
            <span class="close" onclick="closeModal('editTripModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editTripForm" class="form-grid">
                <input type="hidden" id="edit_trip_id">
                <div class="form-group">
                    <label for="edit_vehicle">Vehicle</label>
                    <input type="text" id="edit_vehicle" required>
                </div>
                <div class="form-group">
                    <label for="edit_driver">Driver</label>
                    <input type="text" id="edit_driver" required>
                </div>
                <div class="form-group">
                    <label for="edit_origin">Origin</label>
                    <input type="text" id="edit_origin" required>
                </div>
                <div class="form-group">
                    <label for="edit_destination">Destination</label>
                    <input type="text" id="edit_destination" required>
                </div>
                <div class="form-group">
                    <label for="edit_start_time">Start Time</label>
                    <input type="datetime-local" id="edit_start_time" required>
                </div>
                <div class="form-group">
                    <label for="edit_estimated_duration">Estimated Duration (hours)</label>
                    <input type="number" id="edit_estimated_duration" step="0.5" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_distance">Distance (km)</label>
                    <input type="number" id="edit_distance" step="0.1" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" required>
                        <option value="scheduled">Scheduled</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_cargo_type">Cargo Type</label>
                    <input type="text" id="edit_cargo_type">
                </div>
                <div class="form-group">
                    <label for="edit_cargo_weight">Cargo Weight (kg)</label>
                    <input type="number" id="edit_cargo_weight" step="0.1" min="0">
                </div>
                <div class="form-group form-group-full">
                    <label for="edit_notes">Notes</label>
                    <textarea id="edit_notes" rows="3"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editTripModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="updateTrip()">Update Trip</button>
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

.status-scheduled {
    background: rgba(59, 130, 246, 0.2);
    color: #93c5fd;
    border: 1px solid rgba(59, 130, 246, 0.3);
}

.status-in_progress {
    background: rgba(245, 158, 11, 0.2);
    color: #fcd34d;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.status-completed {
    background: rgba(34, 197, 94, 0.2);
    color: #86efac;
    border: 1px solid rgba(34, 197, 94, 0.3);
}

.status-cancelled {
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
</style>

<script>
// Demo trips data
const demoTrips = [
    { id: 1, vehicle: 'FL-001', driver: 'John Smith', origin: 'New York, NY', destination: 'Boston, MA', start_time: '2024-01-15T08:00', estimated_duration: 4.5, distance: 215.3, status: 'completed', cargo_type: 'Electronics', cargo_weight: 850.5, notes: 'Delivery completed on time' },
    { id: 2, vehicle: 'FL-003', driver: 'Sarah Johnson', origin: 'Los Angeles, CA', destination: 'San Francisco, CA', start_time: '2024-01-18T06:30', estimated_duration: 6.0, distance: 382.7, status: 'in_progress', cargo_type: 'Food Products', cargo_weight: 1200.0, notes: 'Currently en route, ETA 2 hours' },
    { id: 3, vehicle: 'FL-007', driver: 'Mike Wilson', origin: 'Chicago, IL', destination: 'Detroit, MI', start_time: '2024-01-20T09:15', estimated_duration: 4.0, distance: 283.5, status: 'scheduled', cargo_type: 'Automotive Parts', cargo_weight: 950.2, notes: 'Scheduled for tomorrow morning' },
    { id: 4, vehicle: 'FL-012', driver: 'Emily Davis', origin: 'Miami, FL', destination: 'Orlando, FL', start_time: '2024-01-22T07:00', estimated_duration: 3.5, distance: 235.8, status: 'cancelled', cargo_type: 'Medical Supplies', cargo_weight: 425.0, notes: 'Cancelled due to weather conditions' },
    { id: 5, vehicle: 'FL-005', driver: 'Robert Brown', origin: 'Houston, TX', destination: 'Dallas, TX', start_time: '2024-01-25T10:30', estimated_duration: 3.0, distance: 239.4, status: 'completed', cargo_type: 'Construction Materials', cargo_weight: 1500.0, notes: 'Heavy load delivery successful' },
    { id: 6, vehicle: 'FL-009', driver: 'Lisa Garcia', origin: 'Seattle, WA', destination: 'Portland, OR', start_time: '2024-01-28T11:00', estimated_duration: 3.0, distance: 173.2, status: 'scheduled', cargo_type: 'Furniture', cargo_weight: 780.5, notes: 'Fragile items - handle with care' }
];

let tripsData = [...demoTrips];
let confirmationCallback = null;

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Initializing Trip Management');
    loadTrips();
    populateVehicleFilter();
    
    document.getElementById('addTripBtn').addEventListener('click', function() {
        openModal('addTripModal');
    });
    
    document.getElementById('searchBtn').addEventListener('click', function() {
        searchTrips();
    });
    
    // Search on Enter key
    const searchInputs = document.querySelectorAll('#searchInput');
    searchInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchTrips();
            }
        });
    });
    
    // Filter change events
    document.getElementById('statusFilter').addEventListener('change', function() {
        searchTrips();
    });
    
    document.getElementById('vehicleFilter').addEventListener('change', function() {
        searchTrips();
    });
});

function loadTrips() {
    const searchInputs = document.querySelectorAll('#searchInput');
    const searchQuery = searchInputs[1] ? searchInputs[1].value.toLowerCase() : '';
    const statusFilter = document.getElementById('statusFilter').value;
    const vehicleFilter = document.getElementById('vehicleFilter').value;
    
    let filteredTrips = tripsData;
    
    // Apply search filter
    if (searchQuery) {
        filteredTrips = filteredTrips.filter(trip => 
            trip.vehicle.toLowerCase().includes(searchQuery) ||
            trip.driver.toLowerCase().includes(searchQuery) ||
            trip.origin.toLowerCase().includes(searchQuery) ||
            trip.destination.toLowerCase().includes(searchQuery) ||
            trip.cargo_type.toLowerCase().includes(searchQuery) ||
            trip.notes.toLowerCase().includes(searchQuery)
        );
    }
    
    // Apply status filter
    if (statusFilter) {
        filteredTrips = filteredTrips.filter(trip => trip.status === statusFilter);
    }
    
    // Apply vehicle filter
    if (vehicleFilter) {
        filteredTrips = filteredTrips.filter(trip => trip.vehicle === vehicleFilter);
    }
    
    displayTrips(filteredTrips);
}

function displayTrips(trips) {
    const tbody = document.getElementById('tripsTableBody');
    
    if (trips.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No trips found</td></tr>';
        return;
    }
    
    tbody.innerHTML = trips.map(trip => `
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${trip.vehicle}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${trip.driver}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${trip.origin} → ${trip.destination}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDateTime(trip.start_time)}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="status-badge status-${trip.status}">${formatStatus(trip.status)}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="btn btn-edit" onclick="editTrip(${trip.id})">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-delete" onclick="deleteTrip(${trip.id})" style="margin-left: 0.5rem;">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        </tr>
    `).join('');
}

function populateVehicleFilter() {
    const vehicleFilter = document.getElementById('vehicleFilter');
    const vehicles = [...new Set(tripsData.map(trip => trip.vehicle))].sort();
    
    // Clear existing options except "All Vehicles"
    vehicleFilter.innerHTML = '<option value="">All Vehicles</option>';
    
    vehicles.forEach(vehicle => {
        const option = document.createElement('option');
        option.value = vehicle;
        option.textContent = vehicle;
        vehicleFilter.appendChild(option);
    });
}

function searchTrips() {
    loadTrips();
}

function formatDateTime(dateTimeString) {
    const date = new Date(dateTimeString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatStatus(status) {
    return status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    
    if (modalId === 'addTripModal') {
        resetAddForm();
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function resetAddForm() {
    document.getElementById('addTripForm').reset();
    // Set default start time to current time
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    document.getElementById('add_start_time').value = now.toISOString().slice(0, 16);
}

// CRUD Functions
function addTrip() {
    showConfirmation(
        'Add New Trip',
        'Are you sure you want to add this trip?',
        function() {
            performAddTrip();
        },
        'Add Trip'
    );
}

function performAddTrip() {
    const newTrip = {
        id: Math.max(...tripsData.map(trip => trip.id)) + 1,
        vehicle: document.getElementById('add_vehicle').value,
        driver: document.getElementById('add_driver').value,
        origin: document.getElementById('add_origin').value,
        destination: document.getElementById('add_destination').value,
        start_time: document.getElementById('add_start_time').value,
        estimated_duration: parseFloat(document.getElementById('add_estimated_duration').value),
        distance: parseFloat(document.getElementById('add_distance').value),
        status: document.getElementById('add_status').value,
        cargo_type: document.getElementById('add_cargo_type').value,
        cargo_weight: parseFloat(document.getElementById('add_cargo_weight').value) || 0,
        notes: document.getElementById('add_notes').value
    };
    
    tripsData.push(newTrip);
    closeModal('addTripModal');
    loadTrips();
    populateVehicleFilter();
    showMessage('Trip added successfully!', 'success');
}

function editTrip(tripId) {
    const trip = tripsData.find(t => t.id === tripId);
    if (!trip) {
        showMessage('Trip not found', 'error');
        return;
    }
    
    // Populate edit form
    document.getElementById('edit_trip_id').value = trip.id;
    document.getElementById('edit_vehicle').value = trip.vehicle;
    document.getElementById('edit_driver').value = trip.driver;
    document.getElementById('edit_origin').value = trip.origin;
    document.getElementById('edit_destination').value = trip.destination;
    document.getElementById('edit_start_time').value = trip.start_time;
    document.getElementById('edit_estimated_duration').value = trip.estimated_duration;
    document.getElementById('edit_distance').value = trip.distance;
    document.getElementById('edit_status').value = trip.status;
    document.getElementById('edit_cargo_type').value = trip.cargo_type;
    document.getElementById('edit_cargo_weight').value = trip.cargo_weight;
    document.getElementById('edit_notes').value = trip.notes;
    
    openModal('editTripModal');
}

function updateTrip() {
    showConfirmation(
        'Update Trip',
        'Are you sure you want to update this trip?',
        function() {
            performUpdateTrip();
        },
        'Update Trip'
    );
}

function performUpdateTrip() {
    const tripId = parseInt(document.getElementById('edit_trip_id').value);
    const tripIndex = tripsData.findIndex(trip => trip.id === tripId);
    
    if (tripIndex === -1) {
        showMessage('Trip not found', 'error');
        return;
    }
    
    tripsData[tripIndex] = {
        ...tripsData[tripIndex],
        vehicle: document.getElementById('edit_vehicle').value,
        driver: document.getElementById('edit_driver').value,
        origin: document.getElementById('edit_origin').value,
        destination: document.getElementById('edit_destination').value,
        start_time: document.getElementById('edit_start_time').value,
        estimated_duration: parseFloat(document.getElementById('edit_estimated_duration').value),
        distance: parseFloat(document.getElementById('edit_distance').value),
        status: document.getElementById('edit_status').value,
        cargo_type: document.getElementById('edit_cargo_type').value,
        cargo_weight: parseFloat(document.getElementById('edit_cargo_weight').value) || 0,
        notes: document.getElementById('edit_notes').value
    };
    
    closeModal('editTripModal');
    loadTrips();
    populateVehicleFilter();
    showMessage('Trip updated successfully!', 'success');
}

function deleteTrip(tripId) {
    const trip = tripsData.find(t => t.id === tripId);
    if (!trip) {
        showMessage('Trip not found', 'error');
        return;
    }
    
    showConfirmation(
        'Delete Trip',
        `Are you sure you want to delete the trip from ${trip.origin} to ${trip.destination}?\n\nThis action cannot be undone.`,
        function() {
            performDeleteTrip(tripId);
        },
        'Delete Trip'
    );
}

function performDeleteTrip(tripId) {
    tripsData = tripsData.filter(trip => trip.id !== tripId);
    loadTrips();
    populateVehicleFilter();
    showMessage('Trip deleted successfully!', 'success');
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