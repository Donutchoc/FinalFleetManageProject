<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Maintenance Management') }}
        </h2>
    </x-slot>

    <!-- Add Font Awesome and Dashboard CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <div class="dashboard-grid">
        <div class="card">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium card-title">Maintenance Records</h3>
                    <button id="addMaintenanceBtn" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Schedule Maintenance
                    </button>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="px-6 pb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="form-label">Search</label>
                        <input type="text" id="searchInput" placeholder="Search maintenance..."
                               class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <select id="statusFilter" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Type</label>
                        <select id="typeFilter" class="form-select">
                            <option value="">All Types</option>
                            <option value="oil_change">Oil Change</option>
                            <option value="tire_rotation">Tire Rotation</option>
                            <option value="brake_inspection">Brake Inspection</option>
                            <option value="engine_tune_up">Engine Tune Up</option>
                            <option value="battery_check">Battery Check</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button id="searchBtn" class="btn btn-secondary">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </div>

            <!-- Maintenance Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scheduled Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="maintenanceTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Maintenance rows will be populated here -->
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

    <!-- Maintenance Modal -->
    <div id="maintenanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modalTitle" class="text-lg font-medium text-gray-900">Schedule Maintenance</h3>
                    <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <form id="maintenanceForm">
                    <input type="hidden" id="maintenanceId" name="id">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Vehicle *</label>
                            <select id="vehicleId" name="vehicle_id" required
                                    class="form-select">
                                <option value="">Select Vehicle</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Type *</label>
                            <select id="type" name="type" required
                                    class="form-select">
                                <option value="">Select Type</option>
                                <option value="oil_change">Oil Change</option>
                                <option value="tire_rotation">Tire Rotation</option>
                                <option value="brake_inspection">Brake Inspection</option>
                                <option value="engine_tune_up">Engine Tune Up</option>
                                <option value="battery_check">Battery Check</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Description *</label>
                            <textarea id="description" name="description" required rows="3"
                                      class="form-textarea"></textarea>
                        </div>
                        <div>
                            <label class="form-label">Scheduled Date *</label>
                            <input type="date" id="scheduledDate" name="scheduled_date" required
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Completed Date</label>
                            <input type="date" id="completedDate" name="completed_date"
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Cost</label>
                            <input type="number" id="cost" name="cost" step="0.01" min="0"
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Mileage</label>
                            <input type="number" id="mileage" name="mileage" min="0"
                                   class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select id="status" name="status"
                                    class="form-select">
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Service Provider</label>
                            <input type="text" id="serviceProvider" name="service_provider"
                                   class="form-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Notes</label>
                            <textarea id="notes" name="notes" rows="3"
                                      class="form-textarea"></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" id="cancelBtn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Cancel
                        </button>
                        <button type="submit" id="saveBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Save Maintenance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white p-4 rounded-lg">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
        </div>
    </div>

    <script>
        // Maintenance Management JavaScript
        let currentPage = 1;
        let isEditing = false;
        let editingId = null;
        let vehicles = [];

        // DOM Elements
        const maintenanceModal = document.getElementById('maintenanceModal');
        const maintenanceForm = document.getElementById('maintenanceForm');
        const addMaintenanceBtn = document.getElementById('addMaintenanceBtn');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const searchBtn = document.getElementById('searchBtn');
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const typeFilter = document.getElementById('typeFilter');
        const maintenanceTableBody = document.getElementById('maintenanceTableBody');
        const pagination = document.getElementById('pagination');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const modalTitle = document.getElementById('modalTitle');

        // Event Listeners
        addMaintenanceBtn.addEventListener('click', openAddModal);
        closeModal.addEventListener('click', closeMaintenanceModal);
        cancelBtn.addEventListener('click', closeMaintenanceModal);
        maintenanceForm.addEventListener('submit', saveMaintenance);
        searchBtn.addEventListener('click', loadMaintenance);
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                loadMaintenance();
            }
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadVehicles();
            loadMaintenance();
        });

        function showLoading() {
            loadingSpinner.classList.remove('hidden');
        }

        function hideLoading() {
            loadingSpinner.classList.add('hidden');
        }

        async function loadVehicles() {
            try {
                const response = await fetch('/api/public/vehicles');
                const data = await response.json();
                vehicles = data.data || [];

                // Populate vehicle dropdown
                const vehicleSelect = document.getElementById('vehicleId');
                vehicleSelect.innerHTML = '<option value="">Select Vehicle</option>';
                vehicles.forEach(vehicle => {
                    const option = document.createElement('option');
                    option.value = vehicle.id;
                    option.textContent = `${vehicle.license_plate} - ${vehicle.make} ${vehicle.model}`;
                    vehicleSelect.appendChild(option);
                });
            } catch (error) {
                console.error('Error loading vehicles:', error);
            }
        }

        function openAddModal() {
            isEditing = false;
            editingId = null;
            modalTitle.textContent = 'Schedule Maintenance';
            maintenanceForm.reset();
            document.getElementById('maintenanceId').value = '';
            maintenanceModal.classList.remove('hidden');
        }

        function openEditModal(maintenance) {
            isEditing = true;
            editingId = maintenance.id;
            modalTitle.textContent = 'Edit Maintenance';

            // Populate form fields
            document.getElementById('maintenanceId').value = maintenance.id;
            document.getElementById('vehicleId').value = maintenance.vehicle_id || '';
            document.getElementById('type').value = maintenance.type || '';
            document.getElementById('description').value = maintenance.description || '';
            document.getElementById('scheduledDate').value = maintenance.scheduled_date || '';
            document.getElementById('completedDate').value = maintenance.completed_date || '';
            document.getElementById('cost').value = maintenance.cost || '';
            document.getElementById('mileage').value = maintenance.mileage || '';
            document.getElementById('status').value = maintenance.status || 'pending';
            document.getElementById('serviceProvider').value = maintenance.service_provider || '';
            document.getElementById('notes').value = maintenance.notes || '';

            maintenanceModal.classList.remove('hidden');
        }

        function closeMaintenanceModal() {
            maintenanceModal.classList.add('hidden');
            maintenanceForm.reset();
            isEditing = false;
            editingId = null;
        }

        async function loadMaintenance(page = 1) {
            showLoading();

            try {
                const search = searchInput.value;
                const status = statusFilter.value;
                const type = typeFilter.value;

                let url = `/api/maintenances?page=${page}`;
                if (search) url += `&search=${encodeURIComponent(search)}`;
                if (status) url += `&status=${encodeURIComponent(status)}`;
                if (type) url += `&type=${encodeURIComponent(type)}`;

                const response = await fetch(url, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await response.json();

                if (response.ok) {
                    renderMaintenanceTable(data.data);
                    renderPagination(data);
                    currentPage = page;
                } else {
                    throw new Error(data.message || 'Failed to load maintenance records');
                }
            } catch (error) {
                console.error('Error loading maintenance:', error);
                alert('Error loading maintenance: ' + error.message);
            } finally {
                hideLoading();
            }
        }

        function renderMaintenanceTable(maintenanceRecords) {
            maintenanceTableBody.innerHTML = '';

            if (maintenanceRecords.length === 0) {
                maintenanceTableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No maintenance records found</td>
                    </tr>
                `;
                return;
            }

            maintenanceRecords.forEach(maintenance => {
                const vehicle = maintenance.vehicle ? `${maintenance.vehicle.license_plate} - ${maintenance.vehicle.make} ${maintenance.vehicle.model}` : 'N/A';
                const scheduledDate = maintenance.scheduled_date ? new Date(maintenance.scheduled_date).toLocaleDateString() : 'N/A';
                const cost = maintenance.cost ? `$${parseFloat(maintenance.cost).toFixed(2)}` : 'N/A';

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${vehicle}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="capitalize">${maintenance.type.replace('_', ' ')}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        <div class="max-w-xs truncate">${maintenance.description}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${scheduledDate}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusColor(maintenance.status)}">
                            ${maintenance.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${cost}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="openEditModal(${JSON.stringify(maintenance).replace(/"/g, '&quot;')})"
                                class="text-indigo-600 hover:text-indigo-900 mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="deleteMaintenance(${maintenance.id})"
                                class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                `;
                maintenanceTableBody.appendChild(row);
            });
        }

        function getStatusColor(status) {
            switch (status) {
                case 'pending': return 'bg-yellow-100 text-yellow-800';
                case 'in_progress': return 'bg-blue-100 text-blue-800';
                case 'completed': return 'bg-green-100 text-green-800';
                case 'cancelled': return 'bg-red-100 text-red-800';
                default: return 'bg-gray-100 text-gray-800';
            }
        }

        function renderPagination(data) {
            pagination.innerHTML = '';

            if (data.last_page <= 1) return;

            const paginationHTML = `
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Showing ${data.from} to ${data.to} of ${data.total} results
                    </div>
                    <div class="flex space-x-1">
                        ${data.current_page > 1 ? `<button onclick="loadMaintenance(${data.current_page - 1})" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50">Previous</button>` : ''}
                        ${data.current_page < data.last_page ? `<button onclick="loadMaintenance(${data.current_page + 1})" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50">Next</button>` : ''}
                    </div>
                </div>
            `;

            pagination.innerHTML = paginationHTML;
        }

        async function saveMaintenance(e) {
            e.preventDefault();
            showLoading();

            try {
                const formData = new FormData(maintenanceForm);
                const maintenanceData = Object.fromEntries(formData.entries());

                // Remove empty values
                Object.keys(maintenanceData).forEach(key => {
                    if (maintenanceData[key] === '') {
                        delete maintenanceData[key];
                    }
                });

                const url = isEditing ? `/api/maintenances/${editingId}` : '/api/maintenances';
                const method = isEditing ? 'PUT' : 'POST';

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(maintenanceData)
                });

                const result = await response.json();

                if (response.ok) {
                    closeMaintenanceModal();
                    loadMaintenance(currentPage);
                    alert(isEditing ? 'Maintenance updated successfully!' : 'Maintenance scheduled successfully!');
                } else {
                    throw new Error(result.message || 'Failed to save maintenance');
                }
            } catch (error) {
                console.error('Error saving maintenance:', error);
                alert('Error saving maintenance: ' + error.message);
            } finally {
                hideLoading();
            }
        }

        async function deleteMaintenance(id) {
            if (!confirm('Are you sure you want to delete this maintenance record?')) {
                return;
            }

            showLoading();

            try {
                const response = await fetch(`/api/maintenances/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    loadMaintenance(currentPage);
                    alert('Maintenance record deleted successfully!');
                } else {
                    throw new Error(result.message || 'Failed to delete maintenance');
                }
            } catch (error) {
                console.error('Error deleting maintenance:', error);
                alert('Error deleting maintenance: ' + error.message);
            } finally {
                hideLoading();
            }
        }
    </script>
</x-app-layout>
