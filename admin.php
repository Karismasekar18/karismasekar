<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BromoTrip Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #e67e22;
            --secondary: #2c3e50;
            --accent: #f39c12;
            --light: #ecf0f1;
            --dark: #34495e;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #3498db;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--secondary);
            color: white;
            transition: all 0.3s;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 20px;
            background-color: rgba(0,0,0,0.2);
            text-align: center;
        }
        
        .sidebar-header h3 {
            color: white;
            font-size: 1.3rem;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu ul {
            list-style: none;
        }
        
        .sidebar-menu li a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background-color: rgba(0,0,0,0.1);
            border-left: 4px solid var(--accent);
        }
        
        .sidebar-menu li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .header h2 {
            color: var(--secondary);
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .user-menu img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            cursor: pointer;
        }
        
        /* Card Styles */
        .card {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .card-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f9f9f9;
        }
        
        .card-header h3 {
            color: var(--secondary);
            font-size: 1.2rem;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--secondary);
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: border 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--accent);
            outline: none;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #d35400;
        }
        
        .btn-success {
            background-color: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            background-color: #27ae60;
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.9rem;
        }
        
        /* Table Styles */
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .table th {
            background-color: #f5f5f5;
            color: var(--secondary);
            font-weight: 600;
        }
        
        .table tr:hover {
            background-color: #f9f9f9;
        }
        
        .table-actions {
            display: flex;
            gap: 5px;
        }
        
        /* Alert Styles */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: white;
        }
        
        .alert-success {
            background-color: var(--success);
        }
        
        .alert-danger {
            background-color: var(--danger);
        }
        
        .alert-warning {
            background-color: var(--warning);
        }
        
        .alert-info {
            background-color: var(--info);
        }
        
        /* Dashboard Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            display: flex;
            align-items: center;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
            color: white;
        }
        
        .stat-info h3 {
            font-size: 1.8rem;
            color: var(--secondary);
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: #777;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .sidebar-header h3,
            .sidebar-menu li a span {
                display: none;
            }
            
            .sidebar-menu li a {
                text-align: center;
                padding: 15px 10px;
            }
            
            .sidebar-menu li a i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .main-content {
                margin-left: 80px;
            }
        }
        
        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
        }
        
        /* Image Upload Preview */
        .image-preview {
            width: 150px;
            height: 150px;
            border: 2px dashed #ddd;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        
        .tab.active {
            border-bottom: 3px solid var(--accent);
            color: var(--accent);
            font-weight: 500;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
    </style>
</head>
<body>
    <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>BromoTrip Admin</h3>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="#dashboard" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li><a href="#destinations"><i class="fas fa-mountain"></i> <span>Destinations</span></a></li>
                <li><a href="#facilities"><i class="fas fa-concierge-bell"></i> <span>Facilities</span></a></li>
                <li><a href="#packages"><i class="fas fa-tags"></i> <span>Tour Packages</span></a></li>
                <li><a href="#photo-packages"><i class="fas fa-camera"></i> <span>Photo Packages</span></a></li>
                <li><a href="#schedule"><i class="fas fa-calendar-alt"></i> <span>Schedule</span></a></li>
                <li><a href="#services"><i class="fas fa-plus-circle"></i> <span>Additional Services</span></a></li>
                <li><a href="#settings"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h2>Dashboard</h2>
            <div class="user-menu">
                <img src="https://via.placeholder.com/40" alt="User">
                <span>Admin</span>
            </div>
        </div>
        
        <!-- Dashboard Content -->
        <div id="dashboard" class="tab-content active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: var(--primary);">
                        <i class="fas fa-mountain"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="destinations-count">5</h3>
                        <p>Destinations</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: var(--success);">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="packages-count">3</h3>
                        <p>Tour Packages</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: var(--info);">
                        <i class="fas fa-camera"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="photo-packages-count">5</h3>
                        <p>Photo Packages</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: var(--warning);">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="schedule-count">9</h3>
                        <p>Schedule Items</p>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Recent Bookings</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Package</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="bookings-table">
                                <tr>
                                    <td>#BT001</td>
                                    <td>John Doe</td>
                                    <td>Premium Trip</td>
                                    <td>2023-06-15</td>
                                    <td><span class="badge badge-success">Confirmed</span></td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm">View</button>
                                        <button class="btn btn-danger btn-sm">Cancel</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#BT002</td>
                                    <td>Jane Smith</td>
                                    <td>Full Trip Bromo</td>
                                    <td>2023-06-18</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm">View</button>
                                        <button class="btn btn-success btn-sm">Confirm</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Destinations Management -->
        <div id="destinations" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3>Manage Destinations</h3>
                    <button class="btn btn-primary" id="addDestinationBtn">Add Destination</button>
                </div>
                <div class="card-body">
                    <div class="alert alert-success" style="display: none;" id="destinationAlert">
                        Destination updated successfully!
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="destinations-table">
                                <tr>
                                    <td>1</td>
                                    <td><img src="pp.jpeg" width="50" height="50" style="object-fit: cover;"></td>
                                    <td>Sunrise Point</td>
                                    <td>Tempat terbaik untuk menyaksikan matahari terbit...</td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm edit-destination" data-id="1">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-destination" data-id="1">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td><img src="lembah.jpeg" width="50" height="50" style="object-fit: cover;"></td>
                                    <td>Lembah Widodaren</td>
                                    <td>Lembah hijau dengan pemandangan alam yang memukau...</td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm edit-destination" data-id="2">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-destination" data-id="2">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Destination Form Modal -->
            <div class="modal" id="destinationModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="destinationModalTitle">Add New Destination</h3>
                        <button class="btn btn-danger btn-sm" id="closeDestinationModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="destinationForm">
                            <input type="hidden" id="destinationId">
                            <div class="form-group">
                                <label for="destinationTitle">Title</label>
                                <input type="text" class="form-control" id="destinationTitle" required>
                            </div>
                            <div class="form-group">
                                <label for="destinationDescription">Description</label>
                                <textarea class="form-control" id="destinationDescription" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="destinationImage">Image</label>
                                <input type="file" class="form-control" id="destinationImage">
                                <div class="image-preview" id="destinationImagePreview">
                                    <span>No image selected</span>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Destination</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Facilities Management -->
        <div id="facilities" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3>Manage Facilities</h3>
                    <button class="btn btn-primary" id="addFacilityBtn">Add Facility</button>
                </div>
                <div class="card-body">
                    <div class="alert alert-success" style="display: none;" id="facilityAlert">
                        Facility updated successfully!
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Icon</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="facilities-table">
                                <tr>
                                    <td>1</td>
                                    <td><i class="fas fa-car"></i></td>
                                    <td>Transportasi Jeep</td>
                                    <td>Jeep 4x4 dengan kondisi terbaik untuk menjelajahi Bromo</td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm edit-facility" data-id="1">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-facility" data-id="1">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Facility Form Modal -->
            <div class="modal" id="facilityModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="facilityModalTitle">Add New Facility</h3>
                        <button class="btn btn-danger btn-sm" id="closeFacilityModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="facilityForm">
                            <input type="hidden" id="facilityId">
                            <div class="form-group">
                                <label for="facilityTitle">Title</label>
                                <input type="text" class="form-control" id="facilityTitle" required>
                            </div>
                            <div class="form-group">
                                <label for="facilityDescription">Description</label>
                                <textarea class="form-control" id="facilityDescription" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="facilityIcon">Icon</label>
                                <select class="form-control" id="facilityIcon" required>
                                    <option value="fas fa-car">Car</option>
                                    <option value="fas fa-hotel">Hotel</option>
                                    <option value="fas fa-user-tie">Professional</option>
                                    <option value="fas fa-gas-pump">Gas Pump</option>
                                    <option value="fas fa-concierge-bell">Bell</option>
                                    <option value="fas fa-camera">Camera</option>
                                    <option value="fas fa-utensils">Food</option>
                                    <option value="fas fa-horse">Horse</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Facility</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tour Packages Management -->
        <div id="packages" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3>Manage Tour Packages</h3>
                    <button class="btn btn-primary" id="addPackageBtn">Add Package</button>
                </div>
                <div class="card-body">
                    <div class="alert alert-success" style="display: none;" id="packageAlert">
                        Package updated successfully!
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Capacity</th>
                                    <th>Highlight</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="packages-table">
                                <tr>
                                    <td>1</td>
                                    <td>Full Trip Bromo</td>
                                    <td>Rp 750.000</td>
                                    <td>1-5 pax/jeep</td>
                                    <td>No</td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm edit-package" data-id="1">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-package" data-id="1">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Premium Trip</td>
                                    <td>Rp 1.250.000</td>
                                    <td>1-5 pax/jeep</td>
                                    <td>Yes</td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm edit-package" data-id="2">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-package" data-id="2">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Package Form Modal -->
            <div class="modal" id="packageModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="packageModalTitle">Add New Package</h3>
                        <button class="btn btn-danger btn-sm" id="closePackageModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="packageForm">
                            <input type="hidden" id="packageId">
                            <div class="form-group">
                                <label for="packageTitle">Title</label>
                                <input type="text" class="form-control" id="packageTitle" required>
                            </div>
                            <div class="form-group">
                                <label for="packagePrice">Price</label>
                                <input type="text" class="form-control" id="packagePrice" required>
                            </div>
                            <div class="form-group">
                                <label for="packageCapacity">Capacity</label>
                                <input type="text" class="form-control" id="packageCapacity" required>
                            </div>
                            <div class="form-group">
                                <label for="packageHighlight">Highlight Package?</label>
                                <select class="form-control" id="packageHighlight">
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="packageDestinations">Destinations</label>
                                <textarea class="form-control" id="packageDestinations" required></textarea>
                                <small>Separate with commas</small>
                            </div>
                            <div class="form-group">
                                <label for="packageTickets">Ticket Information</label>
                                <textarea class="form-control" id="packageTickets" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Package</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Photo Packages Management -->
        <div id="photo-packages" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3>Manage Photo Packages</h3>
                    <button class="btn btn-primary" id="addPhotoPackageBtn">Add Package</button>
                </div>
                <div class="card-body">
                    <div class="alert alert-success" style="display: none;" id="photoPackageAlert">
                        Photo package updated successfully!
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Recommended</th>
                                    <th>Features</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="photo-packages-table">
                                <tr>
                                    <td>1</td>
                                    <td>Paket Foto</td>
                                    <td>Rp 350.000</td>
                                    <td>No</td>
                                    <td>Dokumentasi foto selama trip...</td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm edit-photo-package" data-id="1">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-photo-package" data-id="1">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Photo Package Form Modal -->
            <div class="modal" id="photoPackageModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="photoPackageModalTitle">Add New Photo Package</h3>
                        <button class="btn btn-danger btn-sm" id="closePhotoPackageModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="photoPackageForm">
                            <input type="hidden" id="photoPackageId">
                            <div class="form-group">
                                <label for="photoPackageTitle">Title</label>
                                <input type="text" class="form-control" id="photoPackageTitle" required>
                            </div>
                            <div class="form-group">
                                <label for="photoPackagePrice">Price</label>
                                <input type="text" class="form-control" id="photoPackagePrice" required>
                            </div>
                            <div class="form-group">
                                <label for="photoPackageRecommended">Recommended Package?</label>
                                <select class="form-control" id="photoPackageRecommended">
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="photoPackageFeatures">Features</label>
                                <textarea class="form-control" id="photoPackageFeatures" required></textarea>
                                <small>Separate features with new lines</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Photo Package</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Schedule Management -->
        <div id="schedule" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3>Manage Schedule</h3>
                    <button class="btn btn-primary" id="addScheduleBtn">Add Schedule Item</button>
                </div>
                <div class="card-body">
                    <div class="alert alert-success" style="display: none;" id="scheduleAlert">
                        Schedule updated successfully!
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Time</th>
                                    <th>Activity</th>
                                    <th>Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="schedule-table">
                                <tr>
                                    <td>1</td>
                                    <td>02:00 - 03:00</td>
                                    <td>Prepare and On the way Sunrise Point</td>
                                    <td>1</td>
                                    <td class="table-actions">
                                        <button class="btn btn-primary btn-sm edit-schedule" data-id="1">Edit</button>
                                        <button class="btn btn-danger btn-sm delete-schedule" data-id="1">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Schedule Form Modal -->
            <div class="modal" id="scheduleModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="scheduleModalTitle">Add New Schedule Item</h3>
                        <button class="btn btn-danger btn-sm" id="closeScheduleModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="scheduleForm">
                            <input type="hidden" id="scheduleId">
                            <div class="form-group">
                                <label for="scheduleTime">Time</label>
                                <input type="text" class="form-control" id="scheduleTime" required>
                            </div>
                            <div class="form-group">
                                <label for="scheduleActivity">Activity</label>
                                <textarea class="form-control" id="scheduleActivity" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="scheduleOrder">Order</label>
                                <input type="number" class="form-control" id="scheduleOrder" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Schedule Item</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Services Management -->
        <div id="services" class="tab-content">
            <div class="tabs">
                <div class="tab active" data-tab="picnic">Picnic Packages</div>
                <div class="tab" data-tab="accommodation">Accommodation</div>
                <div class="tab" data-tab="activity">Activity Rentals</div>
            </div>
            
            <!-- Picnic Packages -->
            <div class="tab-content active" id="picnic-tab">
                <div class="card">
                    <div class="card-header">
                        <h3>Manage Picnic Packages</h3>
                        <button class="btn btn-primary" id="addPicnicBtn">Add Package</button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success" style="display: none;" id="picnicAlert">
                            Picnic package updated successfully!
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Price</th>
                                        <th>Description</th>
                                        <th>Highlight</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="picnic-table">
                                    <tr>
                                        <td>1</td>
                                        <td>Piknik Bromo</td>
                                        <td>Rp 150.000/pax</td>
                                        <td>Paket piknik dengan pemandangan Bromo</td>
                                        <td>No</td>
                                        <td class="table-actions">
                                            <button class="btn btn-primary btn-sm edit-picnic" data-id="1">Edit</button>
                                            <button class="btn btn-danger btn-sm delete-picnic" data-id="1">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Accommodation -->
            <div class="tab-content" id="accommodation-tab">
                <div class="card">
                    <div class="card-header">
                        <h3>Manage Accommodation</h3>
                        <button class="btn btn-primary" id="addAccommodationBtn">Add Accommodation</button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success" style="display: none;" id="accommodationAlert">
                            Accommodation updated successfully!
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Price Range</th>
                                        <th>Description</th>
                                        <th>Highlight</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="accommodation-table">
                                    <tr>
                                        <td>1</td>
                                        <td>Vila Kamaran</td>
                                        <td>Rp 400.000 - 500.000</td>
                                        <td>Vila sederhana dengan fasilitas dasar</td>
                                        <td>No</td>
                                        <td class="table-actions">
                                            <button class="btn btn-primary btn-sm edit-accommodation" data-id="1">Edit</button>
                                            <button class="btn btn-danger btn-sm delete-accommodation" data-id="1">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Activity Rentals -->
            <div class="tab-content" id="activity-tab">
                <div class="card">
                    <div class="card-header">
                        <h3>Manage Activity Rentals</h3>
                        <button class="btn btn-primary" id="addActivityBtn">Add Activity</button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success" style="display: none;" id="activityAlert">
                            Activity updated successfully!
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Price</th>
                                        <th>Description</th>
                                        <th>Highlight</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="activity-table">
                                    <tr>
                                        <td>1</td>
                                        <td>Horse Riding</td>
                                        <td>Rp 100.000/pax</td>
                                        <td>Berkuda mengelilingi lautan pasir</td>
                                        <td>Yes</td>
                                        <td class="table-actions">
                                            <button class="btn btn-primary btn-sm edit-activity" data-id="1">Edit</button>
                                            <button class="btn btn-danger btn-sm delete-activity" data-id="1">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Additional Service Form Modals -->
            <!-- Picnic Package Modal -->
            <div class="modal" id="picnicModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="picnicModalTitle">Add New Picnic Package</h3>
                        <button class="btn btn-danger btn-sm" id="closePicnicModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="picnicForm">
                            <input type="hidden" id="picnicId">
                            <div class="form-group">
                                <label for="picnicTitle">Title</label>
                                <input type="text" class="form-control" id="picnicTitle" required>
                            </div>
                            <div class="form-group">
                                <label for="picnicPrice">Price</label>
                                <input type="text" class="form-control" id="picnicPrice" required>
                            </div>
                            <div class="form-group">
                                <label for="picnicDescription">Description</label>
                                <textarea class="form-control" id="picnicDescription" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="picnicHighlight">Highlight Package?</label>
                                <select class="form-control" id="picnicHighlight">
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Picnic Package</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Accommodation Modal -->
            <div class="modal" id="accommodationModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="accommodationModalTitle">Add New Accommodation</h3>
                        <button class="btn btn-danger btn-sm" id="closeAccommodationModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="accommodationForm">
                            <input type="hidden" id="accommodationId">
                            <div class="form-group">
                                <label for="accommodationTitle">Title</label>
                                <input type="text" class="form-control" id="accommodationTitle" required>
                            </div>
                            <div class="form-group">
                                <label for="accommodationPrice">Price Range</label>
                                <input type="text" class="form-control" id="accommodationPrice" required>
                            </div>
                            <div class="form-group">
                                <label for="accommodationDescription">Description</label>
                                <textarea class="form-control" id="accommodationDescription" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="accommodationHighlight">Highlight Accommodation?</label>
                                <select class="form-control" id="accommodationHighlight">
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Accommodation</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Activity Modal -->
            <div class="modal" id="activityModal">
                <div class="card">
                    <div class="card-header">
                        <h3 id="activityModalTitle">Add New Activity</h3>
                        <button class="btn btn-danger btn-sm" id="closeActivityModal">X</button>
                    </div>
                    <div class="card-body">
                        <form id="activityForm">
                            <input type="hidden" id="activityId">
                            <div class="form-group">
                                <label for="activityTitle">Title</label>
                                <input type="text" class="form-control" id="activityTitle" required>
                            </div>
                            <div class="form-group">
                                <label for="activityPrice">Price</label>
                                <input type="text" class="form-control" id="activityPrice" required>
                            </div>
                            <div class="form-group">
                                <label for="activityDescription">Description</label>
                                <textarea class="form-control" id="activityDescription" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="activityHighlight">Highlight Activity?</label>
                                <select class="form-control" id="activityHighlight">
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Activity</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Settings Management -->
        <div id="settings" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3>System Settings</h3>
                </div>
                <div class="card-body">
                    <form id="settingsForm">
                        <div class="form-group">
                            <label for="siteTitle">Site Title</label>
                            <input type="text" class="form-control" id="siteTitle" value="BromoTrip">
                        </div>
                        <div class="form-group">
                            <label for="siteLogo">Site Logo</label>
                            <input type="file" class="form-control" id="siteLogo">
                            <div class="image-preview" id="siteLogoPreview">
                                <img src="logo.png" alt="Current Logo">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="contactEmail">Contact Email</label>
                            <input type="email" class="form-control" id="contactEmail" value="info@bromotrip.com">
                        </div>
                        <div class="form-group">
                            <label for="contactPhone">Contact Phone</label>
                            <input type="text" class="form-control" id="contactPhone" value="+62 123 4567 8910">
                        </div>
                        <div class="form-group">
                            <label for="socialFacebook">Facebook URL</label>
                            <input type="url" class="form-control" id="socialFacebook" value="https://facebook.com/bromotrip">
                        </div>
                        <div class="form-group">
                            <label for="socialInstagram">Instagram URL</label>
                            <input type="url" class="form-control" id="socialInstagram" value="https://instagram.com/bromotrip">
                        </div>
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript to handle all functionality -->
<script>
// Data storage for all sections
const dataStores = {
    destinations: [
        { id: 1, title: 'Sunrise Point', description: 'Tempat terbaik untuk menyaksikan matahari terbit...', image: 'pp.jpeg' },
        { id: 2, title: 'Lembah Widodaren', description: 'Lembah hijau dengan pemandangan alam yang memukau...', image: 'lembah.jpeg' }
    ],
    facilities: [
        { id: 1, title: 'Transportasi Jeep', description: 'Jeep 4x4 dengan kondisi terbaik untuk menjelajahi Bromo', icon: 'fas fa-car' }
    ],
    packages: [
        { id: 1, title: 'Full Trip Bromo', price: 'Rp 750.000', capacity: '1-5 pax/jeep', highlight: '0', destinations: '', tickets: '' },
        { id: 2, title: 'Premium Trip', price: 'Rp 1.250.000', capacity: '1-5 pax/jeep', highlight: '1', destinations: '', tickets: '' }
    ],
    photoPackages: [
        { id: 1, title: 'Paket Foto', price: 'Rp 350.000', recommended: '0', features: 'Dokumentasi foto selama trip...' }
    ],
    schedule: [
        { id: 1, time: '02:00 - 03:00', activity: 'Prepare and On the way Sunrise Point', order: 1 }
    ],
    picnic: [
        { id: 1, title: 'Piknik Bromo', price: 'Rp 150.000/pax', description: 'Paket piknik dengan pemandangan Bromo', highlight: '0' }
    ],
    accommodation: [
        { id: 1, title: 'Vila Kamaran', price: 'Rp 400.000 - 500.000', description: 'Vila sederhana dengan fasilitas dasar', highlight: '0' }
    ],
    activity: [
        { id: 1, title: 'Horse Riding', price: 'Rp 100.000/pax', description: 'Berkuda mengelilingi lautan pasir', highlight: '1' }
    ],
    settings: {
        siteTitle: 'BromoTrip',
        contactEmail: 'info@bromotrip.com',
        contactPhone: '+62 123 4567 8910',
        socialFacebook: 'https://facebook.com/bromotrip',
        socialInstagram: 'https://instagram.com/bromotrip'
    }
};

// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the dashboard
    updateDashboardStats();
    renderAllTables();
    
    // Tab navigation
    setupTabNavigation();
    
    // Setup all form handlers
    setupFormHandlers();
    
    // Setup modal handlers
    setupModalHandlers();
});

// Update dashboard statistics
function updateDashboardStats() {
    document.getElementById('destinations-count').textContent = dataStores.destinations.length;
    document.getElementById('packages-count').textContent = dataStores.packages.length;
    document.getElementById('photo-packages-count').textContent = dataStores.photoPackages.length;
    document.getElementById('schedule-count').textContent = dataStores.schedule.length;
}

// Render all data tables
function renderAllTables() {
    renderTable('destinations-table', dataStores.destinations, renderDestinationRow);
    renderTable('facilities-table', dataStores.facilities, renderFacilityRow);
    renderTable('packages-table', dataStores.packages, renderPackageRow);
    renderTable('photo-packages-table', dataStores.photoPackages, renderPhotoPackageRow);
    renderTable('schedule-table', dataStores.schedule, renderScheduleRow);
    renderTable('picnic-table', dataStores.picnic, renderPicnicRow);
    renderTable('accommodation-table', dataStores.accommodation, renderAccommodationRow);
    renderTable('activity-table', dataStores.activity, renderActivityRow);
}

// Generic table renderer
function renderTable(tableId, data, rowRenderer) {
    const tableBody = document.getElementById(tableId);
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    data.forEach((item, index) => {
        const row = rowRenderer(item, index + 1);
        tableBody.appendChild(row);
    });
}

// Row renderers for each data type
function renderDestinationRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td><img src="${item.image}" width="50" height="50" style="object-fit: cover;"></td>
        <td>${item.title}</td>
        <td>${item.description}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-destination" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-destination" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

function renderFacilityRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td><i class="${item.icon}"></i></td>
        <td>${item.title}</td>
        <td>${item.description}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-facility" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-facility" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

function renderPackageRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td>${item.title}</td>
        <td>${item.price}</td>
        <td>${item.capacity}</td>
        <td>${item.highlight === '1' ? 'Yes' : 'No'}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-package" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-package" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

function renderPhotoPackageRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td>${item.title}</td>
        <td>${item.price}</td>
        <td>${item.recommended === '1' ? 'Yes' : 'No'}</td>
        <td>${item.features}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-photo-package" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-photo-package" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

function renderScheduleRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td>${item.time}</td>
        <td>${item.activity}</td>
        <td>${item.order}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-schedule" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-schedule" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

function renderPicnicRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td>${item.title}</td>
        <td>${item.price}</td>
        <td>${item.description}</td>
        <td>${item.highlight === '1' ? 'Yes' : 'No'}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-picnic" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-picnic" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

function renderAccommodationRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td>${item.title}</td>
        <td>${item.price}</td>
        <td>${item.description}</td>
        <td>${item.highlight === '1' ? 'Yes' : 'No'}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-accommodation" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-accommodation" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

function renderActivityRow(item, index) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${index}</td>
        <td>${item.title}</td>
        <td>${item.price}</td>
        <td>${item.description}</td>
        <td>${item.highlight === '1' ? 'Yes' : 'No'}</td>
        <td class="table-actions">
            <button class="btn btn-primary btn-sm edit-activity" data-id="${item.id}">Edit</button>
            <button class="btn btn-danger btn-sm delete-activity" data-id="${item.id}">Delete</button>
        </td>
    `;
    return row;
}

// Setup tab navigation
function setupTabNavigation() {
    // Main navigation tabs
    document.querySelectorAll('.sidebar-menu a').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('href').substring(1);
            
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(target).classList.add('active');
            
            // Update active tab in sidebar
            document.querySelectorAll('.sidebar-menu a').forEach(t => {
                t.classList.remove('active');
            });
            this.classList.add('active');
            
            // Update header title
            document.querySelector('.header h2').textContent = this.querySelector('span').textContent;
        });
    });
    
    // Additional services tabs
    document.querySelectorAll('#services .tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            
            // Update active tab
            document.querySelectorAll('#services .tab').forEach(t => {
                t.classList.remove('active');
            });
            this.classList.add('active');
            
            // Show corresponding content
            document.querySelectorAll('#services .tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById(`${tabName}-tab`).classList.add('active');
        });
    });
}

// Setup form handlers
function setupFormHandlers() {
    // Destination form
    document.getElementById('destinationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('destinationId').value;
        const title = document.getElementById('destinationTitle').value;
        const description = document.getElementById('destinationDescription').value;
        const imageInput = document.getElementById('destinationImage');
        
        let image = '';
        if (imageInput.files.length > 0) {
            image = URL.createObjectURL(imageInput.files[0]);
        } else if (id) {
            const existing = dataStores.destinations.find(d => d.id == id);
            image = existing ? existing.image : '';
        }
        
        const destination = {
            id: id || Math.max(...dataStores.destinations.map(d => d.id), 0) + 1,
            title,
            description,
            image: image || 'default-destination.jpg'
        };
        
        if (id) {
            // Update existing
            const index = dataStores.destinations.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.destinations[index] = destination;
            }
        } else {
            // Add new
            dataStores.destinations.push(destination);
        }
        
        renderTable('destinations-table', dataStores.destinations, renderDestinationRow);
        updateDashboardStats();
        showAlert('destinationAlert');
        closeModal('destinationModal');
        this.reset();
    });
    
    // Facility form
    document.getElementById('facilityForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('facilityId').value;
        const title = document.getElementById('facilityTitle').value;
        const description = document.getElementById('facilityDescription').value;
        const icon = document.getElementById('facilityIcon').value;
        
        const facility = {
            id: id || Math.max(...dataStores.facilities.map(d => d.id), 0) + 1,
            title,
            description,
            icon
        };
        
        if (id) {
            // Update existing
            const index = dataStores.facilities.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.facilities[index] = facility;
            }
        } else {
            // Add new
            dataStores.facilities.push(facility);
        }
        
        renderTable('facilities-table', dataStores.facilities, renderFacilityRow);
        showAlert('facilityAlert');
        closeModal('facilityModal');
        this.reset();
    });
    
    // Package form
    document.getElementById('packageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('packageId').value;
        const title = document.getElementById('packageTitle').value;
        const price = document.getElementById('packagePrice').value;
        const capacity = document.getElementById('packageCapacity').value;
        const highlight = document.getElementById('packageHighlight').value;
        const destinations = document.getElementById('packageDestinations').value;
        const tickets = document.getElementById('packageTickets').value;
        
        const packageItem = {
            id: id || Math.max(...dataStores.packages.map(d => d.id), 0) + 1,
            title,
            price,
            capacity,
            highlight,
            destinations,
            tickets
        };
        
        if (id) {
            // Update existing
            const index = dataStores.packages.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.packages[index] = packageItem;
            }
        } else {
            // Add new
            dataStores.packages.push(packageItem);
        }
        
        renderTable('packages-table', dataStores.packages, renderPackageRow);
        updateDashboardStats();
        showAlert('packageAlert');
        closeModal('packageModal');
        this.reset();
    });
    
    // Photo Package form
    document.getElementById('photoPackageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('photoPackageId').value;
        const title = document.getElementById('photoPackageTitle').value;
        const price = document.getElementById('photoPackagePrice').value;
        const recommended = document.getElementById('photoPackageRecommended').value;
        const features = document.getElementById('photoPackageFeatures').value;
        
        const photoPackage = {
            id: id || Math.max(...dataStores.photoPackages.map(d => d.id), 0) + 1,
            title,
            price,
            recommended,
            features
        };
        
        if (id) {
            // Update existing
            const index = dataStores.photoPackages.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.photoPackages[index] = photoPackage;
            }
        } else {
            // Add new
            dataStores.photoPackages.push(photoPackage);
        }
        
        renderTable('photo-packages-table', dataStores.photoPackages, renderPhotoPackageRow);
        updateDashboardStats();
        showAlert('photoPackageAlert');
        closeModal('photoPackageModal');
        this.reset();
    });
    
    // Schedule form
    document.getElementById('scheduleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('scheduleId').value;
        const time = document.getElementById('scheduleTime').value;
        const activity = document.getElementById('scheduleActivity').value;
        const order = document.getElementById('scheduleOrder').value;
        
        const scheduleItem = {
            id: id || Math.max(...dataStores.schedule.map(d => d.id), 0) + 1,
            time,
            activity,
            order: parseInt(order)
        };
        
        if (id) {
            // Update existing
            const index = dataStores.schedule.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.schedule[index] = scheduleItem;
            }
        } else {
            // Add new
            dataStores.schedule.push(scheduleItem);
        }
        
        // Sort by order
        dataStores.schedule.sort((a, b) => a.order - b.order);
        
        renderTable('schedule-table', dataStores.schedule, renderScheduleRow);
        updateDashboardStats();
        showAlert('scheduleAlert');
        closeModal('scheduleModal');
        this.reset();
    });
    
    // Picnic form
    document.getElementById('picnicForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('picnicId').value;
        const title = document.getElementById('picnicTitle').value;
        const price = document.getElementById('picnicPrice').value;
        const description = document.getElementById('picnicDescription').value;
        const highlight = document.getElementById('picnicHighlight').value;
        
        const picnic = {
            id: id || Math.max(...dataStores.picnic.map(d => d.id), 0) + 1,
            title,
            price,
            description,
            highlight
        };
        
        if (id) {
            // Update existing
            const index = dataStores.picnic.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.picnic[index] = picnic;
            }
        } else {
            // Add new
            dataStores.picnic.push(picnic);
        }
        
        renderTable('picnic-table', dataStores.picnic, renderPicnicRow);
        showAlert('picnicAlert');
        closeModal('picnicModal');
        this.reset();
    });
    
    // Accommodation form
    document.getElementById('accommodationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('accommodationId').value;
        const title = document.getElementById('accommodationTitle').value;
        const price = document.getElementById('accommodationPrice').value;
        const description = document.getElementById('accommodationDescription').value;
        const highlight = document.getElementById('accommodationHighlight').value;
        
        const accommodation = {
            id: id || Math.max(...dataStores.accommodation.map(d => d.id), 0) + 1,
            title,
            price,
            description,
            highlight
        };
        
        if (id) {
            // Update existing
            const index = dataStores.accommodation.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.accommodation[index] = accommodation;
            }
        } else {
            // Add new
            dataStores.accommodation.push(accommodation);
        }
        
        renderTable('accommodation-table', dataStores.accommodation, renderAccommodationRow);
        showAlert('accommodationAlert');
        closeModal('accommodationModal');
        this.reset();
    });
    
    // Activity form
    document.getElementById('activityForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('activityId').value;
        const title = document.getElementById('activityTitle').value;
        const price = document.getElementById('activityPrice').value;
        const description = document.getElementById('activityDescription').value;
        const highlight = document.getElementById('activityHighlight').value;
        
        const activity = {
            id: id || Math.max(...dataStores.activity.map(d => d.id), 0) + 1,
            title,
            price,
            description,
            highlight
        };
        
        if (id) {
            // Update existing
            const index = dataStores.activity.findIndex(d => d.id == id);
            if (index !== -1) {
                dataStores.activity[index] = activity;
            }
        } else {
            // Add new
            dataStores.activity.push(activity);
        }
        
        renderTable('activity-table', dataStores.activity, renderActivityRow);
        showAlert('activityAlert');
        closeModal('activityModal');
        this.reset();
    });
    
    // Settings form
    document.getElementById('settingsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        dataStores.settings = {
            siteTitle: document.getElementById('siteTitle').value,
            contactEmail: document.getElementById('contactEmail').value,
            contactPhone: document.getElementById('contactPhone').value,
            socialFacebook: document.getElementById('socialFacebook').value,
            socialInstagram: document.getElementById('socialInstagram').value
        };
        
        alert('Settings saved successfully!');
    });
}

// Setup modal handlers
function setupModalHandlers() {
    // Destination modal
    document.getElementById('addDestinationBtn').addEventListener('click', function() {
        document.getElementById('destinationModalTitle').textContent = 'Add New Destination';
        document.getElementById('destinationId').value = '';
        document.getElementById('destinationForm').reset();
        document.getElementById('destinationImagePreview').innerHTML = '<span>No image selected</span>';
        openModal('destinationModal');
    });
    
    // Facility modal
    document.getElementById('addFacilityBtn').addEventListener('click', function() {
        document.getElementById('facilityModalTitle').textContent = 'Add New Facility';
        document.getElementById('facilityId').value = '';
        document.getElementById('facilityForm').reset();
        openModal('facilityModal');
    });
    
    // Package modal
    document.getElementById('addPackageBtn').addEventListener('click', function() {
        document.getElementById('packageModalTitle').textContent = 'Add New Package';
        document.getElementById('packageId').value = '';
        document.getElementById('packageForm').reset();
        openModal('packageModal');
    });
    
    // Photo Package modal
    document.getElementById('addPhotoPackageBtn').addEventListener('click', function() {
        document.getElementById('photoPackageModalTitle').textContent = 'Add New Photo Package';
        document.getElementById('photoPackageId').value = '';
        document.getElementById('photoPackageForm').reset();
        openModal('photoPackageModal');
    });
    
    // Schedule modal
    document.getElementById('addScheduleBtn').addEventListener('click', function() {
        document.getElementById('scheduleModalTitle').textContent = 'Add New Schedule Item';
        document.getElementById('scheduleId').value = '';
        document.getElementById('scheduleForm').reset();
        openModal('scheduleModal');
    });
    
    // Picnic modal
    document.getElementById('addPicnicBtn').addEventListener('click', function() {
        document.getElementById('picnicModalTitle').textContent = 'Add New Picnic Package';
        document.getElementById('picnicId').value = '';
        document.getElementById('picnicForm').reset();
        openModal('picnicModal');
    });
    
    // Accommodation modal
    document.getElementById('addAccommodationBtn').addEventListener('click', function() {
        document.getElementById('accommodationModalTitle').textContent = 'Add New Accommodation';
        document.getElementById('accommodationId').value = '';
        document.getElementById('accommodationForm').reset();
        openModal('accommodationModal');
    });
    
    // Activity modal
    document.getElementById('addActivityBtn').addEventListener('click', function() {
        document.getElementById('activityModalTitle').textContent = 'Add New Activity';
        document.getElementById('activityId').value = '';
        document.getElementById('activityForm').reset();
        openModal('activityModal');
    });
    
    // Close buttons for all modals
    document.querySelectorAll('[id^="close"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const modalId = this.id.replace('close', '').replace('Modal', '');
            closeModal(modalId.toLowerCase() + 'Modal');
        });
    });
    
    // Edit buttons for all tables
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-destination')) {
            const id = e.target.getAttribute('data-id');
            const destination = dataStores.destinations.find(d => d.id == id);
            if (destination) {
                document.getElementById('destinationModalTitle').textContent = 'Edit Destination';
                document.getElementById('destinationId').value = destination.id;
                document.getElementById('destinationTitle').value = destination.title;
                document.getElementById('destinationDescription').value = destination.description;
                document.getElementById('destinationImagePreview').innerHTML = 
                    `<img src="${destination.image}" width="100" style="max-height: 100px;">`;
                openModal('destinationModal');
            }
        }
        
        if (e.target.classList.contains('edit-facility')) {
            const id = e.target.getAttribute('data-id');
            const facility = dataStores.facilities.find(d => d.id == id);
            if (facility) {
                document.getElementById('facilityModalTitle').textContent = 'Edit Facility';
                document.getElementById('facilityId').value = facility.id;
                document.getElementById('facilityTitle').value = facility.title;
                document.getElementById('facilityDescription').value = facility.description;
                document.getElementById('facilityIcon').value = facility.icon;
                openModal('facilityModal');
            }
        }
        
        if (e.target.classList.contains('edit-package')) {
            const id = e.target.getAttribute('data-id');
            const packageItem = dataStores.packages.find(d => d.id == id);
            if (packageItem) {
                document.getElementById('packageModalTitle').textContent = 'Edit Package';
                document.getElementById('packageId').value = packageItem.id;
                document.getElementById('packageTitle').value = packageItem.title;
                document.getElementById('packagePrice').value = packageItem.price;
                document.getElementById('packageCapacity').value = packageItem.capacity;
                document.getElementById('packageHighlight').value = packageItem.highlight;
                document.getElementById('packageDestinations').value = packageItem.destinations;
                document.getElementById('packageTickets').value = packageItem.tickets;
                openModal('packageModal');
            }
        }
        
        if (e.target.classList.contains('edit-photo-package')) {
            const id = e.target.getAttribute('data-id');
            const photoPackage = dataStores.photoPackages.find(d => d.id == id);
            if (photoPackage) {
                document.getElementById('photoPackageModalTitle').textContent = 'Edit Photo Package';
                document.getElementById('photoPackageId').value = photoPackage.id;
                document.getElementById('photoPackageTitle').value = photoPackage.title;
                document.getElementById('photoPackagePrice').value = photoPackage.price;
                document.getElementById('photoPackageRecommended').value = photoPackage.recommended;
                document.getElementById('photoPackageFeatures').value = photoPackage.features;
                openModal('photoPackageModal');
            }
        }
        
        if (e.target.classList.contains('edit-schedule')) {
            const id = e.target.getAttribute('data-id');
            const scheduleItem = dataStores.schedule.find(d => d.id == id);
            if (scheduleItem) {
                document.getElementById('scheduleModalTitle').textContent = 'Edit Schedule Item';
                document.getElementById('scheduleId').value = scheduleItem.id;
                document.getElementById('scheduleTime').value = scheduleItem.time;
                document.getElementById('scheduleActivity').value = scheduleItem.activity;
                document.getElementById('scheduleOrder').value = scheduleItem.order;
                openModal('scheduleModal');
            }
        }
        
        if (e.target.classList.contains('edit-picnic')) {
            const id = e.target.getAttribute('data-id');
            const picnic = dataStores.picnic.find(d => d.id == id);
            if (picnic) {
                document.getElementById('picnicModalTitle').textContent = 'Edit Picnic Package';
                document.getElementById('picnicId').value = picnic.id;
                document.getElementById('picnicTitle').value = picnic.title;
                document.getElementById('picnicPrice').value = picnic.price;
                document.getElementById('picnicDescription').value = picnic.description;
                document.getElementById('picnicHighlight').value = picnic.highlight;
                openModal('picnicModal');
            }
        }
        
        if (e.target.classList.contains('edit-accommodation')) {
            const id = e.target.getAttribute('data-id');
            const accommodation = dataStores.accommodation.find(d => d.id == id);
            if (accommodation) {
                document.getElementById('accommodationModalTitle').textContent = 'Edit Accommodation';
                document.getElementById('accommodationId').value = accommodation.id;
                document.getElementById('accommodationTitle').value = accommodation.title;
                document.getElementById('accommodationPrice').value = accommodation.price;
                document.getElementById('accommodationDescription').value = accommodation.description;
                document.getElementById('accommodationHighlight').value = accommodation.highlight;
                openModal('accommodationModal');
            }
        }
        
        if (e.target.classList.contains('edit-activity')) {
            const id = e.target.getAttribute('data-id');
            const activity = dataStores.activity.find(d => d.id == id);
            if (activity) {
                document.getElementById('activityModalTitle').textContent = 'Edit Activity';
                document.getElementById('activityId').value = activity.id;
                document.getElementById('activityTitle').value = activity.title;
                document.getElementById('activityPrice').value = activity.price;
                document.getElementById('activityDescription').value = activity.description;
                document.getElementById('activityHighlight').value = activity.highlight;
                openModal('activityModal');
            }
        }
        
        // Delete buttons
        if (e.target.classList.contains('delete-destination')) {
            if (confirm('Are you sure you want to delete this destination?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.destinations = dataStores.destinations.filter(d => d.id != id);
                renderTable('destinations-table', dataStores.destinations, renderDestinationRow);
                updateDashboardStats();
                showAlert('destinationAlert', 'Destination deleted successfully!');
            }
        }
        
        if (e.target.classList.contains('delete-facility')) {
            if (confirm('Are you sure you want to delete this facility?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.facilities = dataStores.facilities.filter(d => d.id != id);
                renderTable('facilities-table', dataStores.facilities, renderFacilityRow);
                showAlert('facilityAlert', 'Facility deleted successfully!');
            }
        }
        
        if (e.target.classList.contains('delete-package')) {
            if (confirm('Are you sure you want to delete this package?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.packages = dataStores.packages.filter(d => d.id != id);
                renderTable('packages-table', dataStores.packages, renderPackageRow);
                updateDashboardStats();
                showAlert('packageAlert', 'Package deleted successfully!');
            }
        }
        
        if (e.target.classList.contains('delete-photo-package')) {
            if (confirm('Are you sure you want to delete this photo package?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.photoPackages = dataStores.photoPackages.filter(d => d.id != id);
                renderTable('photo-packages-table', dataStores.photoPackages, renderPhotoPackageRow);
                updateDashboardStats();
                showAlert('photoPackageAlert', 'Photo package deleted successfully!');
            }
        }
        
        if (e.target.classList.contains('delete-schedule')) {
            if (confirm('Are you sure you want to delete this schedule item?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.schedule = dataStores.schedule.filter(d => d.id != id);
                renderTable('schedule-table', dataStores.schedule, renderScheduleRow);
                updateDashboardStats();
                showAlert('scheduleAlert', 'Schedule item deleted successfully!');
            }
        }
        
        if (e.target.classList.contains('delete-picnic')) {
            if (confirm('Are you sure you want to delete this picnic package?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.picnic = dataStores.picnic.filter(d => d.id != id);
                renderTable('picnic-table', dataStores.picnic, renderPicnicRow);
                showAlert('picnicAlert', 'Picnic package deleted successfully!');
            }
        }
        
        if (e.target.classList.contains('delete-accommodation')) {
            if (confirm('Are you sure you want to delete this accommodation?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.accommodation = dataStores.accommodation.filter(d => d.id != id);
                renderTable('accommodation-table', dataStores.accommodation, renderAccommodationRow);
                showAlert('accommodationAlert', 'Accommodation deleted successfully!');
            }
        }
        
        if (e.target.classList.contains('delete-activity')) {
            if (confirm('Are you sure you want to delete this activity?')) {
                const id = e.target.getAttribute('data-id');
                dataStores.activity = dataStores.activity.filter(d => d.id != id);
                renderTable('activity-table', dataStores.activity, renderActivityRow);
                showAlert('activityAlert', 'Activity deleted successfully!');
            }
        }
    });
    
    // Image preview for destination
    document.getElementById('destinationImage').addEventListener('change', function() {
        const preview = document.getElementById('destinationImagePreview');
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" width="100" style="max-height: 100px;">`;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
    
    // Image preview for site logo
    document.getElementById('siteLogo').addEventListener('change', function() {
        const preview = document.getElementById('siteLogoPreview');
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" width="100" style="max-height: 100px;">`;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function showAlert(alertId, message) {
    const alert = document.getElementById(alertId);
    if (message) alert.textContent = message;
    alert.style.display = 'block';
    setTimeout(() => {
        alert.style.display = 'none';
    }, 3000);
}
</script>
</body>
</html>