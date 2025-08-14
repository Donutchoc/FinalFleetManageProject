<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Inventory Management</title>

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
            <a href="{{ route('AccidentReports') }}" class="menu-item">
                <i class="fas fa-car-crash"></i>
                <span>Accident Reports</span>
            </a>
            <a href="{{ route('InventoryManagement') }}" class="menu-item active">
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
                <h1>Inventory Management</h1>
                <p>Manage fleet parts and inventory</p>
            </div>
            <div class="header-actions">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search inventory...">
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
                        <h3 class="text-lg font-medium card-title">Inventory Items</h3>
                        <button id="addItemBtn" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Item
                        </button>
                    </div>
                </div>

                <!-- Search and Filter Section -->
                <div class="search-filter-section">
                    <div class="search-grid">
                        <div class="search-group">
                            <label class="search-label">Search</label>
                            <input type="text" id="searchInput" class="search-input" placeholder="Search items...">
                        </div>
                        <div class="search-group">
                            <label class="search-label">Category</label>
                            <select id="categoryFilter" class="search-select">
                                <option value="">All Categories</option>
                                <option value="engine">Engine Parts</option>
                                <option value="brakes">Brake System</option>
                                <option value="electrical">Electrical</option>
                                <option value="suspension">Suspension</option>
                                <option value="tires">Tires</option>
                                <option value="fluids">Fluids & Oils</option>
                                <option value="tools">Tools</option>
                            </select>
                        </div>
                        <div class="search-group search-button-group">
                            <button id="searchBtn" class="btn btn-search">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Inventory Table -->
                <div class="px-6 pb-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ITEM</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CATEGORY</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">QUANTITY</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PRICE</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Inventory rows will be populated here -->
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

<!-- Add Item Modal -->
<div id="addItemModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Item</h3>
            <span class="close">&times;</span>
        </div>
        <form id="addItemForm">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" id="add_name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select id="add_category" required>
                            <option value="">Select Category</option>
                            <option value="engine">Engine Parts</option>
                            <option value="brakes">Brake System</option>
                            <option value="electrical">Electrical</option>
                            <option value="suspension">Suspension</option>
                            <option value="tires">Tires</option>
                            <option value="fluids">Fluids & Oils</option>
                            <option value="tools">Tools</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" id="add_quantity" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Unit Price ($)</label>
                        <input type="number" id="add_price" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Minimum Stock Level</label>
                        <input type="number" id="add_min_stock" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Supplier</label>
                        <input type="text" id="add_supplier">
                    </div>
                    <div class="form-group form-group-full">
                        <label>Description</label>
                        <textarea id="add_description" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addItemModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Item</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Item Modal -->
<div id="editItemModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Item</h2>
            <span class="close" onclick="closeModal('editItemModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editItemForm" class="form-grid">
                <input type="hidden" id="edit_item_id">
                <div class="form-group">
                    <label for="edit_name">Item Name</label>
                    <input type="text" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_category">Category</label>
                    <select id="edit_category" required>
                        <option value="">Select Category</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Tools">Tools</option>
                        <option value="Safety">Safety</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Office">Office</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_quantity">Quantity</label>
                    <input type="number" id="edit_quantity" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_price">Price ($)</label>
                    <input type="number" id="edit_price" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_min_stock">Minimum Stock</label>
                    <input type="number" id="edit_min_stock" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_supplier">Supplier</label>
                    <input type="text" id="edit_supplier" required>
                </div>
                <div class="form-group form-group-full">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" rows="3"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('editItemModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="updateItem()">Update Item</button>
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
/* Inventory Management Page Styles */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    padding: 2rem;
}

.card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.card-title {
    color: #e2e8f0;
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0;
}

/* Search and Filter Section */
.search-filter-section {
    padding: 0 1.5rem 1.5rem;
    background: rgba(30, 41, 59, 0.3);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.search-grid {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 1.5rem;
    align-items: end;
}

.search-group {
    display: flex;
    flex-direction: column;
}

.search-label {
    color: #cbd5e1;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.search-input, .search-select {
    background: rgba(51, 65, 85, 0.8);
    border: 1px solid rgba(100, 116, 139, 0.3);
    border-radius: 12px;
    color: #e2e8f0;
    padding: 0.75rem 1rem;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.search-input:focus, .search-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    background: rgba(51, 65, 85, 0.9);
}

.search-input::placeholder {
    color: #94a3b8;
}

.search-select option {
    background: #334155;
    color: #e2e8f0;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.btn-search {
    background: linear-gradient(135deg, #64748b, #475569);
    color: white;
    padding: 0.75rem 1rem;
}

.btn-search:hover {
    background: linear-gradient(135deg, #475569, #334155);
    transform: translateY(-2px);
}

.btn-edit {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
}

.btn-edit:hover {
    background: linear-gradient(135deg, #0891b2, #0e7490);
    transform: translateY(-1px);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    transform: translateY(-1px);
}

.btn-secondary {
    background: linear-gradient(135deg, #6b7280, #4b5563);
    color: white;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #4b5563, #374151);
}

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: rgba(30, 41, 59, 0.5);
}

th {
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 1rem 1.5rem;
    text-align: left;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

tbody tr {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    transition: background-color 0.2s ease;
}

tbody tr:hover {
    background: rgba(255, 255, 255, 0.05);
}

td {
    padding: 1rem 1.5rem;
    color: #e2e8f0;
    vertical-align: middle;
}

/* Item Info Styles */
.item-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.item-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.125rem;
}

.item-details h4 {
    color: #e2e8f0;
    font-weight: 600;
    margin: 0;
    font-size: 0.875rem;
}

.item-details p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.75rem;
}

/* Category Badge */
.category-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: capitalize;
}

.category-engine { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }
.category-brakes { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
.category-electrical { background: rgba(59, 130, 246, 0.2); color: #93c5fd; }
.category-suspension { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
.category-tires { background: rgba(139, 92, 246, 0.2); color: #c4b5fd; }
.category-fluids { background: rgba(6, 182, 212, 0.2); color: #67e8f9; }
.category-tools { background: rgba(156, 163, 175, 0.2); color: #d1d5db; }

/* Status Badge */
.status-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: capitalize;
}

.status-in-stock { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
.status-low-stock { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
.status-out-of-stock { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }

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
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 1.5rem 2rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    color: #e2e8f0;
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}

.close {
    color: #94a3b8;
    font-size: 2rem;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s ease;
}

.close:hover {
    color: #e2e8f0;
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
    color: #cbd5e1;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.form-group input,
.form-group select,
.form-group textarea {
    background: rgba(51, 65, 85, 0.8);
    border: 1px solid rgba(100, 116, 139, 0.3);
    border-radius: 12px;
    color: #e2e8f0;
    padding: 0.75rem 1rem;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    background: rgba(51, 65, 85, 0.9);
}

.form-group textarea {
    resize: vertical;
    min-height: 80px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .search-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .search-button-group {
        justify-self: stretch;
    }
    
    .btn-search {
        width: 100%;
        justify-content: center;
    }
    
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
// Demo inventory data
const demoInventory = [
    {
        id: 1,
        name: 'Engine Oil Filter',
        category: 'engine',
        quantity: 25,
        price: 15.99,
        min_stock: 10,
        supplier: 'AutoParts Plus',
        description: 'High-quality oil filter for diesel engines'
    },
    {
        id: 2,
        name: 'Brake Pads Set',
        category: 'brakes',
        quantity: 8,
        price: 89.99,
        min_stock: 5,
        supplier: 'BrakeMaster Inc',
        description: 'Premium ceramic brake pads for heavy-duty vehicles'
    },
    {
        id: 3,
        name: 'LED Headlight Bulb',
        category: 'electrical',
        quantity: 15,
        price: 45.50,
        min_stock: 8,
        supplier: 'LightTech Solutions',
        description: 'Energy-efficient LED headlight replacement'
    },
    {
        id: 4,
        name: 'Shock Absorber',
        category: 'suspension',
        quantity: 3,
        price: 125.00,
        min_stock: 6,
        supplier: 'SuspensionPro',
        description: 'Heavy-duty shock absorber for commercial vehicles'
    },
    {
        id: 5,
        name: 'All-Season Tire',
        category: 'tires',
        quantity: 12,
        price: 180.00,
        min_stock: 8,
        supplier: 'TireWorld',
        description: '295/75R22.5 all-season commercial tire'
    },
    {
        id: 6,
        name: 'Hydraulic Fluid',
        category: 'fluids',
        quantity: 0,
        price: 25.99,
        min_stock: 5,
        supplier: 'FluidMaster',
        description: 'Premium hydraulic fluid for lift systems'
    },
    {
        id: 7,
        name: 'Torque Wrench Set',
        category: 'tools',
        quantity: 4,
        price: 299.99,
        min_stock: 2,
        supplier: 'ToolCraft',
        description: 'Professional torque wrench set with case'
    }
];

let inventoryData = [...demoInventory];
let currentEditingId = null;
let confirmationCallback = null;
let currentPage = 1;
let searchQuery = '';
let categoryFilter = '';

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Initializing Inventory Management');
    
    // Load initial inventory data
    loadInventory();
    
    // Add event listeners
    document.getElementById('addItemBtn').addEventListener('click', function() {
        openModal('addItemModal');
    });
    
    document.getElementById('searchBtn').addEventListener('click', function() {
        searchQuery = document.getElementById('searchInput').value;
        categoryFilter = document.getElementById('categoryFilter').value;
        loadInventory();
    });
    
    // Add form submit listeners
    document.getElementById('addItemForm').addEventListener('submit', function(e) {
        e.preventDefault();
        addItem();
    });
    
    document.getElementById('editItemForm').addEventListener('submit', function(e) {
        e.preventDefault();
        updateItem();
    });
    
    // Add modal close listeners
    document.querySelectorAll('.close').forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            closeModal(modal.id);
        });
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            closeModal(e.target.id);
        }
    });
});

function loadInventory() {
    console.log('Loading inventory...');
    
    let filteredData = inventoryData;
    
    // Apply search filter
    if (searchQuery) {
        filteredData = filteredData.filter(item => 
            item.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
            item.description.toLowerCase().includes(searchQuery.toLowerCase()) ||
            item.supplier.toLowerCase().includes(searchQuery.toLowerCase())
        );
    }
    
    // Apply category filter
    if (categoryFilter) {
        filteredData = filteredData.filter(item => item.category === categoryFilter);
    }
    
    displayInventory(filteredData);
}

function displayInventory(items) {
    const tbody = document.getElementById('inventoryTableBody');
    
    if (items.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No inventory items found</td></tr>';
        return;
    }
    
    tbody.innerHTML = items.map(item => `
        <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4">
                <div class="item-info">
                    <div class="item-icon">
                        <i class="fas ${getCategoryIcon(item.category)}"></i>
                    </div>
                    <div class="item-details">
                        <h4>${item.name}</h4>
                        <p>${item.description}</p>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4">
                <span class="category-badge category-${item.category}">${item.category}</span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-900">${item.quantity}</td>
            <td class="px-6 py-4 text-sm text-gray-900">$${item.price.toFixed(2)}</td>
            <td class="px-6 py-4">
                <span class="status-badge ${getStatusClass(item.quantity, item.min_stock)}">${getStatusText(item.quantity, item.min_stock)}</span>
            </td>
            <td class="px-6 py-4 text-sm font-medium">
                <div class="flex space-x-2">
                    <button onclick="editItem(${item.id})" class="btn btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button onclick="deleteItem(${item.id})" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
    
    console.log('Displayed inventory items:', items.length);
}

function getCategoryIcon(category) {
    const icons = {
        engine: 'fa-cog',
        brakes: 'fa-stop-circle',
        electrical: 'fa-bolt',
        suspension: 'fa-arrows-alt-v',
        tires: 'fa-circle',
        fluids: 'fa-tint',
        tools: 'fa-wrench'
    };
    return icons[category] || 'fa-box';
}

function getStatusClass(quantity, minStock) {
    if (quantity === 0) return 'status-out-of-stock';
    if (quantity <= minStock) return 'status-low-stock';
    return 'status-in-stock';
}

function getStatusText(quantity, minStock) {
    if (quantity === 0) return 'Out of Stock';
    if (quantity <= minStock) return 'Low Stock';
    return 'In Stock';
}

function openModal(modalId) {
    console.log('Opening modal:', modalId);
    document.getElementById(modalId).style.display = 'block';
}

function closeModal(modalId) {
    console.log('Closing modal:', modalId);
    document.getElementById(modalId).style.display = 'none';
    
    // Reset forms
    if (modalId === 'addItemModal') {
        document.getElementById('addItemForm').reset();
    } else if (modalId === 'editItemModal') {
        document.getElementById('editItemForm').reset();
    }
}

function addItem() {
    console.log('Adding new item...');
    
    // Show custom confirmation dialog
    showConfirmation(
        'Add New Item',
        'Are you sure you want to add this item to the inventory?',
        function() {
            performAddItem();
        },
        'Add Item'
    );
}

function performAddItem() {
    
    const newItem = {
        id: Math.max(...inventoryData.map(item => item.id)) + 1,
        name: document.getElementById('add_name').value,
        category: document.getElementById('add_category').value,
        quantity: parseInt(document.getElementById('add_quantity').value),
        price: parseFloat(document.getElementById('add_price').value),
        min_stock: parseInt(document.getElementById('add_min_stock').value),
        supplier: document.getElementById('add_supplier').value,
        description: document.getElementById('add_description').value
    };
    
    inventoryData.push(newItem);
    closeModal('addItemModal');
    loadInventory();
    showMessage('Item added successfully!', 'success');
}

function editItem(itemId) {
    console.log('Editing item:', itemId);
    
    const item = inventoryData.find(item => item.id === itemId);
    if (!item) {
        showMessage('Item not found', 'error');
        return;
    }
    
    // Populate edit form
    document.getElementById('edit_item_id').value = item.id;
    document.getElementById('edit_name').value = item.name;
    document.getElementById('edit_category').value = item.category;
    document.getElementById('edit_quantity').value = item.quantity;
    document.getElementById('edit_price').value = item.price;
    document.getElementById('edit_min_stock').value = item.min_stock;
    document.getElementById('edit_supplier').value = item.supplier;
    document.getElementById('edit_description').value = item.description;
    
    openModal('editItemModal');
}

function updateItem() {
    console.log('Updating item...');
    
    // Show custom confirmation dialog
    showConfirmation(
        'Update Item',
        'Are you sure you want to update this item?',
        function() {
            performUpdateItem();
        },
        'Update Item'
    );
}

function performUpdateItem() {
    
    const itemId = parseInt(document.getElementById('edit_item_id').value);
    const itemIndex = inventoryData.findIndex(item => item.id === itemId);
    
    if (itemIndex === -1) {
        showMessage('Item not found', 'error');
        return;
    }
    
    inventoryData[itemIndex] = {
        ...inventoryData[itemIndex],
        name: document.getElementById('edit_name').value,
        category: document.getElementById('edit_category').value,
        quantity: parseInt(document.getElementById('edit_quantity').value),
        price: parseFloat(document.getElementById('edit_price').value),
        min_stock: parseInt(document.getElementById('edit_min_stock').value),
        supplier: document.getElementById('edit_supplier').value,
        description: document.getElementById('edit_description').value
    };
    
    closeModal('editItemModal');
    loadInventory();
    showMessage('Item updated successfully!', 'success');
}

function deleteItem(itemId) {
    console.log('Deleting item:', itemId);
    
    const item = inventoryData.find(item => item.id === itemId);
    if (!item) {
        showMessage('Item not found', 'error');
        return;
    }
    
    // Show custom confirmation dialog for delete
    showConfirmation(
        'Delete Item',
        `Are you sure you want to delete "${item.name}"?\n\nThis action cannot be undone and will permanently remove the item from inventory.`,
        function() {
            performDeleteItem(itemId);
        },
        'Delete Item'
    );
}

function performDeleteItem(itemId) {
    
    inventoryData = inventoryData.filter(item => item.id !== itemId);
    loadInventory();
    showMessage('Item deleted successfully!', 'success');
}

function showMessage(message, type) {
    console.log('Message:', message, 'Type:', type);
    if (type === 'error') {
        alert('Error: ' + message);
    } else {
        alert(message);
    }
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
</script>
</body>
</html>