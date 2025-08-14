<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer Dashboard - Fleet Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Prevent body scroll when modal is open */
        body.modal-open {
            overflow: hidden;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar .user-info {
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .navbar .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .dashboard-header {
            text-align: center;
            color: white;
            margin-bottom: 2rem;
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .dashboard-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            color: white;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #ffd700;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-card .label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .orders-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            color: white;
        }

        .section-header h2 {
            font-size: 1.8rem;
        }

        .btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: transform 0.3s, box-shadow 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-danger {
            background: linear-gradient(45deg, #ff6b6b, #ee5a52);
        }

        .btn-success {
            background: linear-gradient(45deg, #51cf66, #40c057);
        }

        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            color: white;
            font-size: 1rem;
            min-width: 200px;
        }

        .filter-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .filter-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .orders-table th,
        .orders-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .orders-table th {
            background: rgba(255, 255, 255, 0.1);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .orders-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid #ffc107;
        }

        .status-confirmed {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }

        .status-in-transit {
            background: rgba(0, 123, 255, 0.2);
            color: #007bff;
            border: 1px solid #007bff;
        }

        .status-delivered {
            background: rgba(108, 117, 125, 0.2);
            color: #6c757d;
            border: 1px solid #6c757d;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333, #a71e2a);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        .btn-danger:active {
            transform: translateY(0);
        }
        
        @media (max-width: 768px) {
            .btn-text {
                display: none;
            }
            .btn-sm {
                padding: 0.5rem;
                min-width: 40px;
                justify-content: center;
            }
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            overflow-y: auto;
        }

        .modal-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 2% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease-out;
            position: relative;
            top: 50px;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            color: white;
            margin: 0;
            font-size: 1.5rem;
        }

        .close {
            color: white;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close:hover {
            color: #ffd700;
        }

        .modal-body {
            padding: 2rem;
            color: white;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: white;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 1rem;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
        }

        .message.success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }

        .message.error {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .dashboard-header p {
                font-size: 1.1rem;
                opacity: 0.9;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 1.5rem;
                margin-bottom: 2rem;
            }

            .stat-card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 15px;
                padding: 1.5rem;
                text-align: center;
                color: white;
                transition: transform 0.3s, box-shadow 0.3s;
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            }

            .stat-card .icon {
                font-size: 2.5rem;
                margin-bottom: 1rem;
                color: #ffd700;
            }

            .stat-card .number {
                font-size: 2rem;
                font-weight: bold;
                margin-bottom: 0.5rem;
            }

            .stat-card .label {
                font-size: 1rem;
                opacity: 0.9;
            }

            .orders-section {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 15px;
                padding: 2rem;
                margin-bottom: 2rem;
            }

            .section-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1.5rem;
                color: white;
            }

            .section-header h2 {
                font-size: 1.8rem;
            }

            .btn {
                background: linear-gradient(45deg, #667eea, #764ba2);
                color: white;
                border: none;
                padding: 0.75rem 1.5rem;
                border-radius: 8px;
                cursor: pointer;
                font-size: 1rem;
                transition: transform 0.3s, box-shadow 0.3s;
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                min-height: 40px;
                visibility: visible !important;
                opacity: 1 !important;
                z-index: 10;
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            }

            .btn-danger {
                background: linear-gradient(45deg, #ff6b6b, #ee5a52);
            }

            .btn-success {
                background: linear-gradient(45deg, #51cf66, #40c057);
            }

            .filters {
                display: flex;
                gap: 1rem;
                margin-bottom: 1.5rem;
                flex-wrap: wrap;
            }

            .filter-input {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
                border-radius: 8px;
                padding: 0.5rem 1rem;
                color: white;
                font-size: 1rem;
                min-width: 200px;
            }

            .filter-input::placeholder {
                color: rgba(255, 255, 255, 0.7);
            }

            .filter-input:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
            }

            /* Enhanced styling for filter controls */
            .filters {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 12px;
                padding: 1.5rem;
                margin-bottom: 2rem;
            }

            .filters > div {
                flex: 1;
                min-width: 200px;
            }

            .filters label {
                display: block;
                color: white;
                font-weight: 600;
                margin-bottom: 0.5rem;
                font-size: 0.9rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            #statusFilter,
            #searchInput {
                width: 100%;
                padding: 0.75rem 1rem;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
                border-radius: 8px;
                color: white;
                font-size: 1rem;
                transition: all 0.3s ease;
            }

            #statusFilter:focus,
            #searchInput:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 15px rgba(102, 126, 234, 0.4);
                background: rgba(255, 255, 255, 0.15);
            }

            #searchInput::placeholder {
                color: rgba(255, 255, 255, 0.6);
                font-style: italic;
            }

            #statusFilter option {
                background: #2c3e50;
                color: white;
                padding: 0.5rem;
            }

            /* Hover effects for filter inputs */
            #statusFilter:hover,
            #searchInput:hover {
                border-color: rgba(255, 255, 255, 0.5);
                background: rgba(255, 255, 255, 0.12);
            }

            /* Custom select arrow styling */
            #statusFilter {
                appearance: none;
                background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="white" d="M2 0L0 2h4zm0 5L0 3h4z"/></svg>');
                background-repeat: no-repeat;
                background-position: right 1rem center;
                background-size: 12px;
                padding-right: 2.5rem;
            }

            /* Override Tailwind classes for filter elements */
            .w-full.px-3.py-2.border.border-gray-300.rounded-md {
                width: 100% !important;
                padding: 0.75rem 1rem !important;
                background: rgba(255, 255, 255, 0.1) !important;
                border: 1px solid rgba(255, 255, 255, 0.3) !important;
                border-radius: 8px !important;
                color: white !important;
                font-size: 1rem !important;
                transition: all 0.3s ease !important;
            }

            .w-full.px-3.py-2.border.border-gray-300.rounded-md:focus {
                outline: none !important;
                border-color: #667eea !important;
                box-shadow: 0 0 15px rgba(102, 126, 234, 0.4) !important;
                background: rgba(255, 255, 255, 0.15) !important;
                ring: none !important;
            }

            .w-full.px-3.py-2.border.border-gray-300.rounded-md:hover {
                border-color: rgba(255, 255, 255, 0.5) !important;
                background: rgba(255, 255, 255, 0.12) !important;
            }

            .w-full.px-3.py-2.border.border-gray-300.rounded-md::placeholder {
                color: rgba(255, 255, 255, 0.6) !important;
                font-style: italic !important;
            }

            /* Style for labels with Tailwind classes */
            .block.text-sm.font-medium.mb-2 {
                display: block !important;
                color: white !important;
                font-weight: 600 !important;
                margin-bottom: 0.5rem !important;
                font-size: 0.9rem !important;
                text-transform: uppercase !important;
                letter-spacing: 0.5px !important;
            }

            /* Select dropdown specific styling */
            select.w-full.px-3.py-2.border.border-gray-300.rounded-md {
                appearance: none !important;
                background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="white" d="M2 0L0 2h4zm0 5L0 3h4z"/></svg>') !important;
                background-repeat: no-repeat !important;
                background-position: right 1rem center !important;
                background-size: 12px !important;
                padding-right: 2.5rem !important;
            }

            select.w-full.px-3.py-2.border.border-gray-300.rounded-md option {
                background: #2c3e50 !important;
                color: white !important;
                padding: 0.5rem !important;
            }

            .orders-table {
                width: 100%;
                min-width: 700px;
                table-layout: auto;
                border-collapse: collapse;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 10px;
                overflow: hidden;
            }

            .orders-table th,
            .orders-table td {
                padding: 1rem;
                text-align: left;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                color: white;
            }

            .orders-table th {
                background: rgba(255, 255, 255, 0.1);
                font-weight: 600;
                font-size: 0.9rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .orders-table tr:hover {
                background: rgba(255, 255, 255, 0.05);
            }

            .status-badge {
                padding: 0.25rem 0.75rem;
                border-radius: 20px;
                font-size: 0.8rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .status-pending {
                background: rgba(255, 193, 7, 0.2);
                color: #ffc107;
                border: 1px solid #ffc107;
            }

            .status-confirmed {
                background: rgba(40, 167, 69, 0.2);
                color: #28a745;
                border: 1px solid #28a745;
            }

            .status-in-transit {
                background: rgba(0, 123, 255, 0.2);
                color: #007bff;
                border: 1px solid #007bff;
            }

            .status-delivered {
                background: rgba(108, 117, 125, 0.2);
                color: #6c757d;
                border: 1px solid #6c757d;
            }

            .status-cancelled {
                background: rgba(220, 53, 69, 0.2);
                color: #dc3545;
                border: 1px solid #dc3545;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.25rem;
                min-width: 80px;
            }
            
            .btn-sm {
                padding: 0.4rem 0.6rem;
                font-size: 0.7rem;
                min-width: 60px;
            }
            
            /* Make table horizontally scrollable */
            .orders-section {
                overflow-x: auto;
            }
            
            /* Ensure table doesn't break layout */
            .orders-table {
                table-layout: fixed;
                width: 100%;
                min-width: 800px;
            }
            
            /* Specific column widths for mobile */
            .orders-table th:nth-child(1),
            .orders-table td:nth-child(1) { width: 80px; }
            .orders-table th:nth-child(2),
            .orders-table td:nth-child(2) { width: 120px; }
            .orders-table th:nth-child(3),
            .orders-table td:nth-child(3) { width: 120px; }
            .orders-table th:nth-child(4),
            .orders-table td:nth-child(4) { width: 100px; }
            .orders-table th:nth-child(5),
            .orders-table td:nth-child(5) { width: 80px; }
            .orders-table th:nth-child(6),
            .orders-table td:nth-child(6) { width: 80px; }
            .orders-table th:nth-child(7),
            .orders-table td:nth-child(7) { width: 120px; }
        }
        
        /* Responsive table wrapper */
        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 10px;
            max-width: 100%;
            position: relative;
        }
        
        /* Sticky action buttons for mobile */
        .orders-table th:last-child,
        .orders-table td:last-child {
            position: sticky;
            right: 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-left: 1px solid rgba(255, 255, 255, 0.2);
            z-index: 10;
            min-width: 120px;
        }
        
        /* Action buttons styling */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            align-items: center;
            min-width: 120px;
        }
        
        .btn-sm {
            min-height: 32px;
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            white-space: nowrap;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .navbar {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }

            .filters {
                flex-direction: column;
            }

            .filter-input {
                min-width: 100%;
            }

            .orders-table {
                font-size: 0.8rem;
                min-width: 100%;
            }

            .orders-table th,
            .orders-table td {
                padding: 0.5rem 0.25rem;
                white-space: nowrap;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.25rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 0.5rem;
            }
            
            .dashboard-header h1 {
                font-size: 1.8rem;
            }
            
            .dashboard-header p {
                font-size: 0.9rem;
            }
            
            .modal-content {
                margin: 10px auto;
                width: calc(100% - 20px);
                max-height: 80vh;
                overflow-y: auto;
                top: 20px;
            }
            
            .modal {
                padding: 10px;
            }
            
            /* Force buttons to be visible and clickable */
            .action-buttons {
                display: flex !important;
                flex-direction: row !important;
                gap: 0.25rem;
                justify-content: center;
                min-width: 100px;
            }
            
            .btn-sm {
                padding: 0.3rem 0.5rem !important;
                font-size: 0.65rem !important;
                min-width: 45px !important;
                white-space: nowrap;
            }
            
            .btn-sm .btn-text {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-truck"></i> Fleet Management - Customer Portal
        </div>
        <div class="user-info">
            <span><i class="fas fa-user"></i> {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <h1>Welcome, {{ Auth::user()->name }}!</h1>
            <p>Manage your transportation orders and track deliveries</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="number" id="totalOrders">0</div>
                <div class="label">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="number" id="pendingOrders">0</div>
                <div class="label">Pending Orders</div>
            </div>
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-truck-moving"></i>
                </div>
                <div class="number" id="inTransitOrders">0</div>
                <div class="label">In Transit</div>
            </div>
            <div class="stat-card">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="number" id="deliveredOrders">0</div>
                <div class="label">Delivered</div>
            </div>
        </div>

        <!-- Orders Section -->
        <div class="orders-section">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> My Orders</h2>
                <button class="btn" onclick="openNewOrderModal()">
                    <i class="fas fa-plus"></i> New Order
                </button>
            </div>

            <!-- Message Display -->
            <div id="message" class="message"></div>

            <!-- Filters -->
            <div class="filters">
                <div>
                    <label class="block text-sm font-medium mb-2">Search Orders</label>
                    <input type="text" id="searchInput" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Search by order ID, pickup, or delivery..." onkeyup="filterOrders()">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Filter by Status</label>
                    <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary" onchange="filterOrders()">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="in-transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="table-wrapper">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Pickup Location</th>
                            <th>Delivery Location</th>
                            <th>Service Type</th>
                            <th>Status</th>
                            <th>Order Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        <!-- Orders will be populated by JavaScript -->
                    </tbody>
                </table>
                <div id="emptyState" class="empty-state" style="display: none;">
                    <i class="fas fa-inbox"></i>
                    <h3>No orders found</h3>
                    <p>You haven't placed any orders yet. Click "New Order" to get started!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- New/Edit Order Modal -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">New Order</h3>
                <span class="close" onclick="closeOrderModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="orderForm">
                    <div class="form-group">
                        <label for="pickupLocation">Pickup Location *</label>
                        <input type="text" id="pickupLocation" class="form-control" required placeholder="Enter pickup address">
                        <div class="filters">
                            <div>
                                <label>Search Orders</label>
                                <input type="text" id="searchInput" placeholder="Search by order ID, pickup, or delivery location..." onkeyup="filterOrders()">
                            </div>
                            <div>
                                <label>Filter by Status</label>
                                <select id="statusFilter" onchange="filterOrders()">
                                    <option value="">All Statuses</option>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="in-transit">In Transit</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" class="form-control" rows="3" placeholder="Additional details about your order"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="preferredDate">Preferred Date</label>
                        <input type="date" id="preferredDate" class="form-control">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeOrderModal()">Cancel</button>
                <button type="button" class="btn" onclick="saveOrder()">
                    <i class="fas fa-save"></i> Save Order
                </button>
            </div>
        </div>
    </div>

    <script>
        // Sample orders data (in a real app, this would come from the backend)
        let orders = [
            {
                id: 'ORD-001',
                pickupLocation: '123 Main St, Downtown',
                deliveryLocation: '456 Oak Ave, Uptown',
                serviceType: 'standard',
                status: 'pending',
                orderDate: '2024-01-15',
                description: 'Office furniture delivery'
            },
            {
                id: 'ORD-002',
                pickupLocation: '789 Pine Rd, Westside',
                deliveryLocation: '321 Elm St, Eastside',
                serviceType: 'express',
                status: 'in-transit',
                orderDate: '2024-01-14',
                description: 'Urgent documents'
            },
            {
                id: 'ORD-003',
                pickupLocation: '555 Broadway, Central',
                deliveryLocation: '777 Park Ave, North',
                serviceType: 'freight',
                status: 'delivered',
                orderDate: '2024-01-12',
                description: 'Heavy machinery parts'
            }
        ];

        let editingOrderId = null;

        // Initialize the dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadOrders();
            updateStats();
        });

        function loadOrders() {
            const tbody = document.getElementById('ordersTableBody');
            const emptyState = document.getElementById('emptyState');
            
            if (orders.length === 0) {
                tbody.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }

            emptyState.style.display = 'none';
            tbody.innerHTML = orders.map(order => `
                <tr>
                    <td><strong>${order.id}</strong></td>
                    <td>${order.pickupLocation}</td>
                    <td>${order.deliveryLocation}</td>
                    <td>${getServiceTypeLabel(order.serviceType)}</td>
                    <td><span class="status-badge status-${order.status}">${order.status.replace('-', ' ')}</span></td>
                    <td>${formatDate(order.orderDate)}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm" onclick="editOrder('${order.id}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteOrder('${order.id}')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStats() {
            const total = orders.length;
            const pending = orders.filter(o => o.status === 'pending').length;
            const inTransit = orders.filter(o => o.status === 'in-transit').length;
            const delivered = orders.filter(o => o.status === 'delivered').length;

            document.getElementById('totalOrders').textContent = total;
            document.getElementById('pendingOrders').textContent = pending;
            document.getElementById('inTransitOrders').textContent = inTransit;
            document.getElementById('deliveredOrders').textContent = delivered;
        }

        function getServiceTypeLabel(type) {
            const labels = {
                'standard': 'Standard Delivery',
                'express': 'Express Delivery',
                'freight': 'Freight Transport',
                'moving': 'Moving Service'
            };
            return labels[type] || type;
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        }

        function openNewOrderModal() {
            console.log('Opening new order modal...');
            editingOrderId = null;
            const modal = document.getElementById('orderModal');
            const modalTitle = document.getElementById('modalTitle');
            const orderForm = document.getElementById('orderForm');
            
            if (!modal) {
                console.error('Modal element not found!');
                return;
            }
            
            modalTitle.textContent = 'New Order';
            orderForm.reset();
            modal.style.display = 'block';
            document.body.classList.add('modal-open');
            console.log('Modal should now be visible');
        }

        function editOrder(orderId) {
            const order = orders.find(o => o.id === orderId);
            if (!order) return;

            console.log('Editing order:', orderId);
            editingOrderId = orderId;
            const modal = document.getElementById('orderModal');
            const modalTitle = document.getElementById('modalTitle');
            const orderForm = document.getElementById('orderForm');
            
            if (!modal) {
                console.error('Modal element not found!');
                return;
            }
            
            modalTitle.textContent = 'Edit Order';
            orderForm.pickupLocation.value = order.pickupLocation;
            orderForm.deliveryLocation.value = order.deliveryLocation;
            orderForm.serviceType.value = order.serviceType;
            orderForm.description.value = order.description || '';
            orderForm.preferredDate.value = order.preferredDate || '';
            modal.style.display = 'block';
            document.getElementById('modalTitle').textContent = 'Edit Order';
            document.getElementById('pickupLocation').value = order.pickupLocation;
            document.getElementById('deliveryLocation').value = order.deliveryLocation;
            document.getElementById('serviceType').value = order.serviceType;
            document.getElementById('description').value = order.description || '';
            document.getElementById('preferredDate').value = order.preferredDate || '';
            document.getElementById('orderModal').style.display = 'block';
            document.body.classList.add('modal-open');
        }

        function closeOrderModal() {
            document.getElementById('orderModal').style.display = 'none';
            document.body.classList.remove('modal-open');
            editingOrderId = null;
        }

        function saveOrder() {
            const form = document.getElementById('orderForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const orderData = {
                pickupLocation: document.getElementById('pickupLocation').value,
                deliveryLocation: document.getElementById('deliveryLocation').value,
                serviceType: document.getElementById('serviceType').value,
                description: document.getElementById('description').value,
                preferredDate: document.getElementById('preferredDate').value
            };

            if (editingOrderId) {
                // Update existing order
                const orderIndex = orders.findIndex(o => o.id === editingOrderId);
                if (orderIndex !== -1) {
                    orders[orderIndex] = { ...orders[orderIndex], ...orderData };
                    showMessage('Order updated successfully!', 'success');
                }
            } else {
                // Create new order
                const newOrder = {
                    id: 'ORD-' + String(orders.length + 1).padStart(3, '0'),
                    ...orderData,
                    status: 'pending',
                    orderDate: new Date().toISOString().split('T')[0]
                };
                orders.push(newOrder);
                showMessage('Order created successfully!', 'success');
            }

            closeOrderModal();
            loadOrders();
            updateStats();
        }

        function deleteOrder(orderId) {
            console.log('=== DELETE ORDER CLICKED ===');
            console.log('Order ID:', orderId);
            
            const orderToDelete = orders.find(o => o.id === orderId);
            
            if (!orderToDelete) {
                console.error('Order not found with ID:', orderId);
                showMessage('Order not found!', 'error');
                return;
            }
            
            // Delete immediately without confirmation
            const originalLength = orders.length;
            orders = orders.filter(o => o.id !== orderId);
            console.log('Orders after deletion:', orders.length, 'items (was', originalLength, ')');
            
            loadOrders();
            updateStats();
            showMessage(`Order ${orderId} deleted successfully!`, 'success');
            console.log('Delete operation completed');
        }

        function filterOrders() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;

            let filteredOrders = orders.filter(order => {
                const matchesSearch = !searchTerm || 
                    order.id.toLowerCase().includes(searchTerm) ||
                    order.pickupLocation.toLowerCase().includes(searchTerm) ||
                    order.deliveryLocation.toLowerCase().includes(searchTerm) ||
                    order.serviceType.toLowerCase().includes(searchTerm);

                const matchesStatus = !statusFilter || order.status === statusFilter;

                return matchesSearch && matchesStatus;
            });

            const tbody = document.getElementById('ordersTableBody');
            const emptyState = document.getElementById('emptyState');
            
            if (filteredOrders.length === 0) {
                tbody.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }

            emptyState.style.display = 'none';
            tbody.innerHTML = filteredOrders.map(order => `
                <tr>
                    <td><strong>${order.id}</strong></td>
                    <td>${order.pickupLocation}</td>
                    <td>${order.deliveryLocation}</td>
                    <td>${getServiceTypeLabel(order.serviceType)}</td>
                    <td><span class="status-badge status-${order.status}">${order.status.replace('-', ' ')}</span></td>
                    <td>${formatDate(order.orderDate)}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm" onclick="editOrder('${order.id}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteOrder('${order.id}')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function showMessage(text, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = text;
            messageDiv.className = `message ${type}`;
            messageDiv.style.display = 'block';
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 3000);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('orderModal');
            if (event.target === modal) {
                closeOrderModal();
            }
        }

        // Handle Enter key in search input
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterOrders();
            }
        });
    </script>
</body>
</html>
