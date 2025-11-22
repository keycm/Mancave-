<?php
session_start();
include 'config.php';

// --- SECURITY CHECK ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// --- FETCH SERVICES WITH PHP ---
$services = [];
$sql_services = "SELECT * FROM services ORDER BY id DESC";
$result_services = mysqli_query($conn, $sql_services);
if ($result_services) {
    while ($row = mysqli_fetch_assoc($result_services)) {
        $services[] = $row;
    }
}

// --- FETCH CURRENT ANNOUNCEMENT ---
$announcement_sql = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT 1";
$announcement_result = mysqli_query($conn, $announcement_sql);
$current_announcement = mysqli_fetch_assoc($announcement_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Content</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* --- Global Styles & Variables --- */
        :root {
            --color-bg-sidebar: #0e0e0e;
            --color-bg-main: #e0e0e0;
            --color-bg-card: #ffffff;
            --color-bg-card-alt: #fafafa; /* Off-white background */
            --color-text-dark: #333333;
            --color-text-light: #f0f0f0;
            --color-text-muted: #888888;
            --color-increase: #2ecc71;
            --color-decrease: #e74c3c;
            --color-pending: #f39c12; /* Added */
            --font-primary: 'Poppins', sans-serif;
            --shadow-light: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background-color: var(--color-bg-main);
            color: var(--color-text-dark);
            display: flex;
            height: 100vh;
            overflow-y: hidden;
        }

        /* ======== SIDEBAR ======== */
        .sidebar {
            width: 90px;
            background-color: var(--color-bg-sidebar);
            color: var(--color-text-light);
            padding: 2.5rem 0; 
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            justify-content: space-between; 
            
            position: fixed; 
            left: 20px; 
            top: 50%; 
            transform: translateY(-50%); 
            min-height: auto; 
            max-height: calc(100vh - 40px); 
            border-radius: 15px; 
            box-shadow: var(--shadow-light); 
        }

        .sidebar-top-group {
            display: flex;
            flex-direction: column;
            gap: 2rem; 
            width: 100%;
        }

        .sidebar-logo {
            width: 60px;
            height: auto;
            margin: 0 auto;
        }

        .sidebar-logo .logo-image {
            width: 100%;
            height: auto;
        }

        .sidebar-nav {
            width: 100%;
        }

        .sidebar-nav ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1.5rem; 
            width: 100%;
        }

        .sidebar-nav li {
            position: relative;
            width: 100%;
            cursor: pointer;
        }

        .sidebar-nav a {
            color: #ccc; 
            font-size: 1.5rem;
            padding: 0.5rem;
            display: block;
            transition: color 0.3s ease;
            text-align: center;
        }

        .sidebar-nav a:hover {
            color: #ffffff; 
        }

        .sidebar-nav li.active::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -10px; 
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-left: 10px solid var(--color-bg-card); 
        }

        .sidebar-nav li.active a {
            color: var(--color-text-dark); 
            background-color: var(--color-bg-card); 
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            position: relative;
        }

        /* Styles for the separate logout button */
        .sidebar-logout a {
            color: #ccc; 
            font-size: 1.5rem;
            padding: 0.5rem;
            display: block;
            transition: color 0.3s ease;
            text-align: center;
        }

        .sidebar-logout a:hover {
            color: #ffffff;
        }

        /* ======== MAIN CONTENT ======== */
        .main-content {
            flex-grow: 1;
            padding: 1.5rem;
            height: 100vh;
            display: flex;
            flex-direction: column;
            margin-left: calc(90px + 20px); 
        }

        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            background: var(--color-bg-card) !important; 
            box-shadow: var(--shadow-light) !important; 
            border-radius: 12px;
            padding: 1rem 1.5rem;
            flex-shrink: 0;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .header-left .fa-play {
            font-size: 0.8rem;
            color: var(--color-text-muted);
        }

        .header-left h1 {
            font-size: 1.75rem;
            font-weight: 600;
            margin-left: 0.25rem;
        }

        .header-right i {
            font-size: 1.25rem;
            background: var(--color-bg-card);
            padding: 0.5rem;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); 
            color: var(--color-text-dark);
            cursor: pointer;
        }

        /* ======== CONTENT PAGE ======== */
        .content-tabs {
            padding: 0;
            width: 100%;
            flex-basis: 100%;
        }
        .content-tabs ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            border-bottom: 1px solid #eee;
        }
        .content-tabs li a {
            display: block;
            padding: 1rem 1.5rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--color-text-muted);
            border-bottom: 3px solid transparent;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }
        .content-tabs li a.active,
        .content-tabs li a:hover {
            color: var(--color-text-dark);
            border-bottom-color: var(--color-bg-sidebar); 
        }
        .tab-content {
            display: none; /* Hidden by default */
            width: 100%;
            flex-basis: 100%;
            margin-top: 1.5rem; 
        }
        
        .tab-content.active {
            display: flex; /* Show active tab */
            flex-wrap: wrap; /* Allows wrapping */
            gap: 1.5rem;
            align-items: flex-start; 
        }

        .content-form-card {
            flex: 1 1 350px; /* Grow 1, Shrink 1, Basis 350px */
            min-width: 320px; 
            padding: 1.5rem;
            box-sizing: border-box; 
        }

        .content-table-card {
            flex: 2 1 500px; /* Grow 2, Shrink 1, Basis 500px */
            padding: 0; 
            overflow: hidden; /* Hide internal overflow */
            min-width: 400px; 
        }

        .content-table-card .table-body-wrapper {
            overflow-x: auto; /* Allow horizontal scroll if table is too wide */
        }

        /* On screens smaller than ~1000px, stack them */
        @media (max-width: 1000px) { 
            .tab-content.active {
                display: block; /* Stack vertically */
            }
            .content-form-card {
                margin-bottom: 1.5rem;
            }
        }

        .content-form h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0f0f0;
        }
        .content-form .form-group {
            margin-bottom: 1rem;
        }
        .content-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: #555;
        }
        .content-form input[type="text"],
        .content-form input[type="file"],
        .content-form textarea,
        .content-form select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: var(--color-bg-card-alt);
            font-family: var(--font-primary);
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .content-form input[type="text"]:focus,
        .content-form textarea:focus,
        .content-form select:focus {
            outline: none;
            border-color: var(--color-bg-sidebar);
            box-shadow: 0 0 0 3px rgba(14, 14, 14, 0.1);
        }
        .content-form textarea {
            resize: vertical;
            min-height: 80px;
        }
        .content-form select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }
        .content-form .file-input {
            font-size: 0.9rem;
        }
        .btn-add-service, .btn-add-announcement {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background-color: #0e0e0e; 
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 1rem;
            width: 100%; 
        }
        .btn-add-service:hover, .btn-add-announcement:hover {
            background-color: #333;
        }
        .content-table-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0; 
            padding: 1.5rem 1.5rem 1rem 1.5rem; 
        }

        .content-table {
            table-layout: fixed;
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        .content-table th,
        .content-table td {
            padding: 1rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
            white-space: normal;
            word-break: break-word;
            overflow-wrap: break-word;
        }


        .content-table tr:last-child td {
            border-bottom: none;
        }
        .content-table th {
            background-color: var(--color-bg-card-alt);
            font-weight: 600;
            color: var(--color-text-dark); 
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        .content-table td img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .btn-edit,
        .btn-delete {
            border: none;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            color: white;
            cursor: pointer;
            font-size: 0.8rem;
            transition: transform 0.2s, box-shadow 0.2s;
            white-space: nowrap;
        }
        .btn-edit { background-color: var(--color-increase); }
        .btn-delete { background-color: var(--color-decrease); }
        .btn-edit:hover,
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* --- Table Column Fix --- */
        #services-content .content-table th:nth-child(1),
        #services-content .content-table td:nth-child(1) {
            width: 80px; 
        }
        #services-content .content-table th:nth-child(2),
        #services-content .content-table td:nth-child(2) {
            width: 150px; 
        }
        #services-content .content-table th:nth-child(3),
        #services-content .content-table td:nth-child(3) {
            width: auto; 
        }
        #services-content .content-table th:nth-child(4),
        #services-content .content-table td:nth-child(4) {
            width: 100px; 
            white-space: nowrap; 
        }
        #services-content .content-table th:nth-child(5),
        #services-content .content-table td:nth-child(5) {
            width: 100px; 
            white-space: nowrap; 
        }
        #services-content .content-table th:nth-child(6),
        #services-content .content-table td:nth-child(6) {
            width: 140px; 
            white-space: nowrap;
        }
        
        .content-table-card.full-width {
            flex-basis: 100%;
        }

        /* ======== MODALS ======== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .modal-overlay.show {
            display: flex;
            opacity: 1;
        }
        .modal-container {
            background: var(--color-bg-card);
            border-radius: 12px;
            width: 90%;
            max-width: 500px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transform: scale(0.95);
            transition: transform 0.3s ease;
        }
        .modal-overlay.show .modal-container {
            transform: scale(1);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #eee;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }
        .modal-close-btn {
            font-size: 1.75rem;
            font-weight: 300;
            color: #888;
            background: none;
            border: none;
            cursor: pointer;
            line-height: 1;
        }
        .modal-body {
            padding: 1.5rem;
            max-height: 60vh;
            overflow-y: auto;
        }
        .modal-body p {
            font-size: 1rem;
            color: #333;
            margin: 0 0 1.5rem 0;
            line-height: 1.6;
        }
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }
        .btn-cancel, .btn-confirm {
            border: none;
            border-radius: 6px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.9rem;
            transition: opacity 0.2s;
        }
        .btn-cancel {
            background-color: #eee;
            color: #555;
        }
        .btn-cancel:hover { opacity: 0.8; }
        .btn-confirm {
            background-color: var(--color-decrease);
            color: white;
        }
        .btn-confirm:hover { opacity: 0.8; }
        .btn-confirm.approve { background-color: var(--color-increase); }
        .btn-confirm.delete { background-color: var(--color-decrease); }


        /* Modal Form Styles */
        .modal-body .form-group {
            margin-bottom: 1rem;
        }
        .modal-body label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .modal-body input[type="text"],
        .modal-body input[type="email"],
        .modal-body input[type="password"],
        .modal-body select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: var(--color-bg-card-alt);
            font-family: var(--font-primary);
            font-size: 0.9rem;
        }
        .modal-body input:focus, .modal-body select:focus {
            outline: none;
            border-color: var(--color-bg-sidebar);
        }
        .btn-save-changes {
            width: 100%;
            padding: 0.8rem;
            margin-top: 1rem;
            background: var(--color-increase);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-save-changes:hover { opacity: 0.8; }


        /* --- Responsive Adjustments --- */
        @media (max-width: 768px) {
            body {
                height: auto;
                overflow-y: auto;
                flex-direction: column;
            }
            
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                transform: none;
                max-height: none;
                border-radius: 0;
                box-shadow: none;
                left: 0; 
                top: 0; 
                padding: 0; 
                flex-direction: row; 
                justify-content: space-around; 
                align-items: center;
                margin-bottom: 1.5rem; 
            }
            .sidebar-top-group {
                flex-direction: row;
                align-items: center;
                gap: 1.5rem;
                width: auto; 
            }
            .sidebar-nav {
                flex-grow: 1; 
                width: auto;
            }
            .sidebar-nav ul {
                flex-direction: row; 
                justify-content: space-around; 
                gap: 1rem;
                width: 100%;
            }
            .sidebar-nav li { width: auto; }
            .sidebar-logo { width: 40px; margin: 0; }
            .sidebar-logout { margin-left: auto; padding-right: 1.5rem; }
            .sidebar-nav li.active::after { display: none; }
            .sidebar-nav li.active a { border-radius: 5px; }

            .main-content {
                margin-left: 0; 
                padding: 1rem;
                height: auto; 
                overflow-y: visible; 
            }
            .main-header { padding: 1rem; margin-bottom: 1.5rem; }
            .header-left h1 { font-size: 1.25rem; }

            .cards-container {
                flex-direction: column;
                overflow-y: visible;
                height: auto;
                gap: 1rem;
            }
            .card-row {
                flex-direction: column;
                flex: 0; 
                gap: 1rem;
            }

            /* Content/Reservations specific */
            .table-controls {
                flex-direction: column;
                gap: 1rem;
            }
            .search-box {
                width: 100%;
            }
            .new-reservation-btn, .btn-add-new {
                width: 100%;
            }
            .tab-content.active {
                display: block; /* Force stacking on mobile */
            }

            .reservations-table, .content-table, .users-table {
                font-size: 0.8rem;
            }
            .reservations-table th, .reservations-table td,
            .content-table th, .content-table td,
            .users-table th, .users-table td {
                white-space: normal;
                padding: 0.75rem;
            }
        }
    </style>
    
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-top-group">
            <div class="sidebar-logo">
                <img src="kanto.png" alt="Kanto Kartell Logo" class="logo-image">
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="admin.php" title="Dashboard"><i class="fas fa-th-large"></i></a></li>
                    <li><a href="reservations.php" title="Reservations"><i class="fas fa-calendar-alt"></i></a></li>
                    <li class="active"><a href="content.php" title="Content"><i class="fas fa-image"></i></a></li>
                    <li><a href="users.php" title="Users"><i class="fas fa-users"></i></a></li>
                    <li><a href="super_admin.php" title="Super Admin"><i class="fas fa-user-cog"></i></a></li>
                    <li><a href="trash.php" title="Trash"><i class="fas fa-trash-alt"></i></a></li>
                </ul>
            </nav>
        </div>
        <div class="sidebar-logout">
            <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </aside>

    <main class="main-content">
        <header class="main-header">
            <div class="header-left">
                <i id="header-icon" class="fas fa-image"></i>
                <i class="fas fa-play"></i>
                <h1 id="header-title">Content</h1>
            </div>
            <div class="header-right">
                <i class="fas fa-info-circle"></i>
            </div>
        </header>

        <div class="cards-container content-page" id="content-section" style="display: block;">
            <div class="card content-tabs">
                <ul>
                    <li><a href="#announcement" data-tab="announcement-content" class="tab-link active">Announcement</a></li>
                    <li><a href="#services" data-tab="services-content" class="tab-link">Services</a></li>
                    <li><a href="#reviews" data-tab="reviews-content" class="tab-link">Reviews</a></li>
                </ul>
            </div>

            <div id="announcement-content" class="tab-content active">
                <div class="card content-form-card" style="flex-basis: 100%;">
                    <h3>Manage Announcement</h3>
                    <p style="font-size: 0.9rem; color: #555; margin-bottom: 1rem;">Post a new announcement. The most recent one will be shown on the homepage.</p>
                    <form id="announcementForm" class="content-form">
                        <div class="form-group">
                            <label for="announcement-title">Title</label>
                            <input type="text" id="announcement-title" name="title" required value="<?php echo htmlspecialchars($current_announcement['title'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="announcement-content">Content</label>
                            <textarea id="announcement-content-input" name="content" rows="6" required><?php echo htmlspecialchars($current_announcement['content'] ?? ''); ?></textarea>
                            <small>Tip: Add line breaks (press Enter) to create new paragraphs on the homepage.</small>
                        </div>
                        <button type="submit" class="btn-add-announcement">
                            <i class="fas fa-plus"></i> 
                            <span id="announcement-form-btn-text">Post New Announcement</span>
                        </button>
                    </form>
                </div>
            </div>

            <div id="services-content" class="tab-content">
                <div class="card content-form-card">
                    <h3>Add New Service</h3>
                    <form id="serviceForm" class="content-form" enctype="multipart/form-data">
                        <input type="hidden" id="service-id" name="id">
                        <div class="form-group">
                            <label for="service-type">Service Type</label>
                            <input type="text" id="service-type" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="service-desc">Description</label>
                            <textarea id="service-desc" name="description" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="service-duration">Duration (e.g., "30 Mins")</label>
                            <input type="text" id="service-duration" name="duration" required>
                        </div>
                        <div class="form-group">
                            <label for="service-price">Price (e.g., "150.00")</label>
                            <input type="text" id="service-price" name="price" required>
                        </div>
                        <div class="form-group">
                            <label for="service-img">Image</label>
                            <input type="file" id="service-img" name="image" class="file-input" accept="image/*">
                        </div>
                        <button type="submit" class="btn-add-service">
                            <i class="fas fa-plus"></i> 
                            <span id="service-form-btn-text">Add Service</span>
                        </button>
                    </form>
                </div>
                <div class="card content-table-card">
                    <h3>Manage Services</h3>
                    <div class="table-body-wrapper">
                        <table class="content-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Service Type</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Duration</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="servicesTableBody">
                                <?php if (empty($services)): ?>
                                    <tr><td colspan="6">No services found.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($services as $svc): ?>
                                        <tr data-id="<?php echo $svc['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($svc['name']); ?>"
                                            data-description="<?php echo htmlspecialchars($svc['description']); ?>"
                                            data-price="<?php echo htmlspecialchars($svc['price']); ?>"
                                            data-duration="<?php echo htmlspecialchars($svc['duration']); ?>"
                                            data-image="<?php echo htmlspecialchars($svc['image']); ?>">
                                            
                                            <td><img src="<?php echo htmlspecialchars($svc['image'] ? 'uploads/' . $svc['image'] : 'kanto.png'); ?>" alt="<?php echo htmlspecialchars($svc['name']); ?>"></td>
                                            <td><?php echo htmlspecialchars($svc['name']); ?></td>
                                            <td><?php echo htmlspecialchars($svc['description']); ?></td>
                                            <td><?php echo htmlspecialchars($svc['price']); ?></td>
                                            <td><?php echo htmlspecialchars($svc['duration']); ?></td>
                                            <td>
                                                <button class="btn-edit" data-action="edit"><i class="fas fa-pen"></i></button>
                                                <button class="btn-delete" data-action="delete"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="reviews-content" class="tab-content">
                <div class="card content-form-card" style="flex-basis: 100%;">
                    <h3>Manage Reviews</h3>
                    <p>This section is not yet implemented.</p>
                </div>
            </div>

        </div>
    </main>

    <div class="modal-overlay" id="confirmModal">
        <div class="modal-container" style="max-width: 450px;">
            <div class="modal-header">
                <h3 id="confirmModalTitle">Are you sure?</h3>
                <button type="button" class="modal-close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <p id="confirmModalMessage">This action cannot be undone.</p>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel">Cancel</button>
                    <button type="button" class="btn-confirm" id="confirmModalButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        // === TAB SWITCHING LOGIC ===
        const tabLinks = document.querySelectorAll('.tab-link');
        const tabContents = document.querySelectorAll('.tab-content');

        // Set initial tab based on URL hash or default to 'announcement'
        const initialTab = window.location.hash.substring(1) || 'announcement-content';
        
        tabLinks.forEach(link => {
            const tabId = link.getAttribute('data-tab');
            if (tabId === initialTab) {
                link.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            } else {
                link.classList.remove('active');
                document.getElementById(tabId).classList.remove('active');
            }
        });

        tabLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const tabId = link.getAttribute('data-tab');

                // Update links
                tabLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');

                // Update content
                tabContents.forEach(content => {
                    if (content.id === tabId) {
                        content.classList.add('active');
                    } else {
                        content.classList.remove('active');
                    }
                });
                
                // Update URL hash
                window.location.hash = link.hash;
            });
        });


        // === MODAL & CONFIRMATION ===
        const confirmModal = document.getElementById('confirmModal');
        const confirmModalTitle = document.getElementById('confirmModalTitle');
        const confirmModalMessage = document.getElementById('confirmModalMessage');
        const confirmModalButton = document.getElementById('confirmModalButton');
        const cancelModalButton = confirmModal.querySelector('.btn-cancel');
        const closeModalButtons = document.querySelectorAll('.modal-close-btn');

        let onConfirmCallback = null; // Store the action to run on confirm

        // Function to open the confirmation modal
        window.showConfirm = (title, message, confirmText, btnClass, callback) => {
            confirmModalTitle.textContent = title;
            confirmModalMessage.textContent = message;
            confirmModalButton.textContent = confirmText;
            
            confirmModalButton.className = 'btn-confirm';
            if (btnClass) {
                confirmModalButton.classList.add(btnClass);
            }
            
            onConfirmCallback = callback; 
            confirmModal.classList.add('show');
        };

        // Function to close all modals
        const closeAllModals = () => {
            document.querySelectorAll('.modal-overlay').forEach(modal => {
                modal.classList.remove('show');
            });
            onConfirmCallback = null;
        };
        
        closeModalButtons.forEach(btn => btn.addEventListener('click', closeAllModals));
        if (cancelModalButton) {
            cancelModalButton.addEventListener('click', closeAllModals);
        }
        
        if (confirmModalButton) {
            confirmModalButton.addEventListener('click', () => {
                if (typeof onConfirmCallback === 'function') {
                    onConfirmCallback(); 
                }
                closeAllModals(); 
            });
        }

        // === CONTENT (ANNOUNCEMENT) ===
        const announcementForm = document.getElementById('announcementForm');
        if (announcementForm) {
            announcementForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(announcementForm);
                
                try {
                    const response = await fetch('manage_announcements.php', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        alert('Announcement posted successfully!');
                        window.location.reload(); // Reload to show new announcement
                    } else {
                        alert(`Error: ${result.message || 'Unknown error'}`);
                    }
                } catch (error) {
                    console.error('Error saving announcement:', error);
                    alert('An error occurred.');
                }
            });
        }

        // === CONTENT (SERVICES) ===
        const servicesTableBody = document.getElementById('servicesTableBody');
        const serviceForm = document.getElementById('serviceForm');
        const serviceFormBtnText = document.getElementById('service-form-btn-text');
        const serviceIdField = document.getElementById('service-id');

        // Service form submit
        if (serviceForm) {
            serviceForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(serviceForm);
                const id = serviceIdField.value;
                const action = id ? 'update' : 'add';
                
                try {
                    const response = await fetch(`services.php?action=${action}`, {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        alert(`Service ${action === 'add' ? 'added' : 'updated'} successfully!`);
                        window.location.href = 'content.php#services'; // Go to services tab
                        window.location.reload();
                    } else {
                        alert(`Error: ${result.message || 'Unknown error'}`);
                    }
                } catch (error) {
                    console.error('Error saving service:', error);
                    alert('An error occurred.');
                }
            });
        }

        // Event delegation for services table
        if (servicesTableBody) {
            servicesTableBody.addEventListener('click', (e) => {
                const button = e.target.closest('button');
                if (!button) return;

                const action = button.dataset.action;
                const tr = button.closest('tr');
                const id = tr.dataset.id;
                
                if (action === 'edit') {
                    // Populate the form for editing
                    serviceIdField.value = id;
                    serviceForm.querySelector('#service-type').value = tr.dataset.name;
                    serviceForm.querySelector('#service-desc').value = tr.dataset.description;
                    serviceForm.querySelector('#service-duration').value = tr.dataset.duration;
                    serviceForm.querySelector('#service-price').value = tr.dataset.price;
                    serviceFormBtnText.textContent = 'Update Service';
                    serviceForm.querySelector('#service-type').focus();
                } else if (action === 'delete') {
                    showConfirm('Delete Service', 'Are you sure you want to delete this service?', 'Delete', 'delete', () => {
                        deleteService(id);
                    });
                }
            });
        }

        async function deleteService(id) {
            const formData = new FormData();
            formData.append('id', id);

            try {
                const response = await fetch('services.php?action=delete', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    alert('Service moved to trash.');
                    window.location.href = 'content.php#services';
                    window.location.reload();
                } else {
                    alert(`Error: ${result.message || 'Unknown error'}`);
                }
            } catch (error) {
                console.error('Error deleting service:', error);
                alert('An error occurred.');
            }
        }

    });
</script>

</body>
</html>