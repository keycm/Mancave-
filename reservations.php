<?php
session_start();
include 'config.php';

// --- SECURITY CHECK ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// --- FETCH BOOKINGS WITH PHP ---
$bookings = [];
$sql = "SELECT b.*, u.email 
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        WHERE b.deleted_at IS NULL
        ORDER BY b.id DESC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Reservations</title>
    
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

        /* ======== RESERVATIONS PAGE ======== */
        .cards-container.reservations-page {
            flex-direction: column; 
            flex-grow: 1;
            min-height: 0;
        }

        .full-width-table-card {
            padding: 0; 
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden; 
        }

        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 1.5rem 1rem; 
            flex-shrink: 0;
            background-color: var(--color-bg-card);
        }

        .search-box {
            display: flex;
            align-items: center;
            background-color: var(--color-bg-card-alt); 
            border-radius: 8px;
            padding: 0.5rem 1rem;
            width: 300px;
        }

        .search-box i {
            color: var(--color-text-muted);
            margin-right: 0.75rem;
        }

        .search-box input {
            border: none;
            background: transparent;
            font-family: var(--font-primary);
            font-size: 0.9rem;
            width: 100%;
            color: var(--color-text-dark);
        }

        .search-box input:focus {
            outline: none;
        }

        .new-reservation-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #0e0e0e; 
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            flex-shrink: 0;
        }

        .new-reservation-btn:hover {
            background-color: #333;
        }

        /* --- **** THIS IS THE FIX **** --- */
        .table-body-wrapper {
            overflow-y: auto; 
            background-color: var(--color-bg-card); 
            border-radius: 0 0 12px 12px; 
            max-height: 435px; /* <-- ADJUSTED from 400px to 435px */
            /* This will show ~7-8 rows before scrolling */
        }
        /* --- **** END OF FIX **** --- */


        .reservations-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem; /* Adjusted font size */
            table-layout: fixed; 
        }

        .reservations-table th,
        .reservations-table td {
            padding: 1rem 1.2rem; 
            text-align: left; /* Changed to left */
            white-space: normal;  /* Allow text wrapping */
            word-break: break-word; /* Force long words to break */
            overflow-wrap: break-word; /* Modern property */
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .reservations-table thead {
            background-color: #0e0e0e; 
            color: var(--color-text-light);
            position: sticky; /* Make header sticky */
            top: 0; 
            z-index: 10;
        }

        .reservations-table th {
            font-weight: 600;
            color: #f0f0f0; 
            border-bottom: 1px solid #333; 
        }

        .reservations-table td {
            color: var(--color-text-dark);
            border-bottom: 1px solid #f0f0f0; 
            background-color: var(--color-bg-card); 
        }

        .reservations-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .reservations-table td:nth-child(5) { /* Remarks column */
            text-align: center;
        }
        .reservations-table td:nth-child(8) { /* Actions column */
            white-space: nowrap;
        }

        /* Status Buttons */
        .status-badge {
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            color: white;
            white-space: nowrap;
        }
        .status-badge.status-approved { background-color: var(--color-increase); }
        .status-badge.status-rejected { background-color: var(--color-decrease); }
        .status-badge.status-pending { background-color: var(--color-pending); }


        /* Action Buttons */
        .action-btn {
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
            padding: 0.4rem 0.6rem;
            font-size: 0.8rem;
            margin-right: 0.25rem;
        }
        .action-btn.approve { background-color: var(--color-increase); color: white; }
        .action-btn.reject { background-color: var(--color-decrease); color: white; }
        .action-btn.trash { background-color: #7f8c8d; color: white; }
        .action-btn.view { background-color: #3498db; color: white; }
        .action-btn.restore { background-color: #2ecc71; color: white; }
        .action-btn.delete { background-color: #c0392b; color: white; }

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
        .btn-cancel, .btn-confirm, .btn-submit {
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
        .btn-submit {
            background-color: #0e0e0e;
            color: white;
        }
        .btn-submit:hover { opacity: 0.8; }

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
        .modal-body input[type="date"],
        .modal-body select,
        .modal-body textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: var(--color-bg-card-alt);
            font-family: var(--font-primary);
            font-size: 0.9rem;
        }
        .modal-body input:focus, .modal-body select:focus, .modal-body textarea:focus {
            outline: none;
            border-color: var(--color-bg-sidebar);
        }
        .modal-body textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        /* View Details Modal Styles */
        #bookingDetailsBody p {
            margin-bottom: 0.75rem;
        }
        #bookingDetailsBody strong {
            display: inline-block;
            width: 120px;
            color: #555;
        }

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

            /* NEW: Responsive table wrapping */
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
                    <li>
                        <a href="admin.php" title="Dashboard"><i class="fas fa-th-large"></i></a> </li>
                    <li class="active">
                        <a href="reservations.php" title="Reservations"><i class="fas fa-calendar-alt"></i></a> </li>
                    <li>
                        <a href="content.php" title="Content"><i class="fas fa-image"></i></a> </li>
                    <li>
                        <a href="users.php" title="Users"><i class="fas fa-users"></i></a> </li>
                    <li>
                        <a href="super_admin.php" title="Super Admin"><i class="fas fa-user-cog"></i></a> </li>
                    <li>
                        <a href="trash.php" title="Trash"><i class="fas fa-trash-alt"></i></a> </li>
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
                <i id="header-icon" class="fas fa-calendar-alt"></i>
                <i class="fas fa-play"></i>
                <h1 id="header-title">Appointment</h1>
            </div>
            <div class="header-right">
                <i class="fas fa-info-circle"></i>
            </div>
        </header>

        <div class="cards-container reservations-page" id="reservations-section" style="display: block;">
            <div class="card full-width-table-card">
                <div class="table-controls">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="reservationSearch" placeholder="Search by name, email, or service...">
                    </div>
                    <button class="new-reservation-btn" id="newReservationBtn">
                        <i class="fas fa-plus"></i>
                        New Appointment
                    </button>
                </div>
                
                <div class="table-body-wrapper">
                    <table class="reservations-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Time</th>
                                <th>Service Type</th>
                                <th>Remarks</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="reservationsTableBody">
                            
                            <?php if (empty($bookings)): ?>
                                <tr><td colspan="8">No Appointments found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($bookings as $book): ?>
                                    <tr data-id="<?php echo $book['id']; ?>" data-search="<?php echo strtolower(htmlspecialchars($book['full_name'] . ' ' . $book['email'] . ' ' . $book['service'])); ?>">
                                        <td><?php echo $book['id']; ?></td>
                                        <td><?php echo htmlspecialchars($book['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($book['vehicle_type']); // This is the 'time' ?></td>
                                        <td><?php echo htmlspecialchars($book['service']); ?></td>
                                        <td><?php echo $book['special_requests'] ? '<i class="fas fa-eye"></i>' : ''; ?></td>
                                        <td><?php echo htmlspecialchars($book['email']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo htmlspecialchars($book['status']); ?>">
                                                <?php echo htmlspecialchars(ucfirst($book['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="action-btn view" data-action="view" title="View Details"><i class="fas fa-eye"></i></button>
                                            <?php if ($book['status'] === 'pending'): ?>
                                                <button class="action-btn approve" data-action="approved" title="Approve"><i class="fas fa-check"></i></button>
                                                <button class="action-btn reject" data-action="rejected" title="Reject"><i class="fas fa-times"></i></button>
                                            <?php else: ?>
                                                <button class="action-btn trash" data-action="delete" title="Move to Trash"><i class="fas fa-trash"></i></button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                        </tbody>
                    </table>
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
    
    <div class="modal-overlay" id="bookingDetailsModal">
        <div class="modal-container" style="max-width: 600px;">
            <div class="modal-header">
                <h3 id="bookingDetailsModalTitle">Booking Details</h3>
                <button type="button" class="modal-close-btn">&times;</button>
            </div>
            <div class="modal-body" id="bookingDetailsBody" style="background: #f9f9f9;">
                <p>Loading...</p>
            </div>
            <div class="modal-footer" style="background: #f9f9f9; padding: 1rem 1.5rem; border-top: 1px solid #eee;">
                <button type="button" class="btn-cancel">Close</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="newReservationModal">
        <div class="modal-container" style="max-width: 500px;">
            <form id="newReservationForm">
                <div class="modal-header">
                    <h3>New Appointment</h3>
                    <button type="button" class="modal-close-btn">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="res_full_name">Full Name</label>
                        <input type="text" id="res_full_name" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label for="res_email">Email</label>
                        <input type="email" id="res_email" name="email" required>
                        <small>If user doesn't exist, a new one will be created.</small>
                    </div>
                    <div class="form-group">
                        <label for="res_service">Service</label>
                        <input type="text" id="res_service" name="service" required>
                    </div>
                    <div class="form-group">
                        <label for="res_time">Time</label>
                        <input type="text" id="res_time" name="time" placeholder="e.g., 2:30 PM" required>
                    </div>
                    <div class="form-group">
                        <label for="res_date">Date</label>
                        <input type="date" id="res_date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="res_remarks">Remarks</label>
                        <textarea id="res_remarks" name="remarks" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1rem 1.5rem; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="button" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-submit">Add Appointment</button>
                </div>
            </form>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    // === MODAL & CONFIRMATION ===
    const confirmModal = document.getElementById('confirmModal');
    const newReservationModal = document.getElementById('newReservationModal');
    const bookingDetailsModal = document.getElementById('bookingDetailsModal');
    
    const confirmModalTitle = document.getElementById('confirmModalTitle');
    const confirmModalMessage = document.getElementById('confirmModalMessage');
    const confirmModalButton = document.getElementById('confirmModalButton');
    
    // All close buttons
    const closeModalButtons = document.querySelectorAll('.modal-close-btn');
    const cancelModalButtons = document.querySelectorAll('.btn-cancel');

    let onConfirmCallback = null; // Store the action to run on confirm

    // Function to open a modal
    const openModal = (modalEl) => {
        if(modalEl) modalEl.classList.add('show');
    };

    // Function to close all modals
    const closeAllModals = () => {
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.classList.remove('show');
        });
        onConfirmCallback = null;
    };
    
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
        openModal(confirmModal);
    };
    
    // Assign close listeners
    closeModalButtons.forEach(btn => btn.addEventListener('click', closeAllModals));
    cancelModalButtons.forEach(btn => btn.addEventListener('click', closeAllModals));
    
    // Confirm action listener
    if (confirmModalButton) {
        confirmModalButton.addEventListener('click', () => {
            if (typeof onConfirmCallback === 'function') {
                onConfirmCallback(); 
            }
            closeAllModals(); 
        });
    }

    // === RESERVATIONS ===
    const reservationsTableBody = document.getElementById('reservationsTableBody');
    const reservationSearch = document.getElementById('reservationSearch');

    // Event delegation for reservations table
    if (reservationsTableBody) {
        reservationsTableBody.addEventListener('click', async (e) => {
            const button = e.target.closest('button');
            if (!button) return;

            const action = button.dataset.action;
            const tr = button.closest('tr');
            const id = tr.dataset.id;
            
            if (action === 'view') {
                const detailsBody = document.getElementById('bookingDetailsBody');
                detailsBody.innerHTML = '<p>Loading...</p>';
                openModal(bookingDetailsModal);
                
                try {
                    const response = await fetch(`get_booking_details.php?id=${id}`);
                    const details = await response.json();
                    
                    if(details.error) {
                        detailsBody.innerHTML = `<p style="color: red;">${details.error}</p>`;
                    } else {
                        detailsBody.innerHTML = `
                            <p><strong>Booking ID:</strong> ${details.id}</p>
                            <p><strong>Customer:</strong> ${details.full_name}</p>
                            <p><strong>Email:</strong> ${details.email}</p>
                            <p><strong>Service:</strong> ${details.service}</p>
                            <p><strong>Date:</strong> ${details.preferred_date}</p>
                            <p><strong>Time:</strong> ${details.vehicle_type}</p>
                            <p><strong>Status:</strong> ${details.status}</p>
                            <p><strong>Remarks:</strong></p>
                            <p>${details.special_requests || 'N/A'}</p>
                        `;
                    }
                } catch (err) {
                    detailsBody.innerHTML = '<p style="color: red;">Failed to load details.</p>';
                }
                
            } else if (action === 'approved' || action === 'rejected' || action === 'delete') {
                let title = 'Confirm Action';
                let msg = `Are you sure you want to ${action} this booking?`;
                let btnText = 'Confirm';
                let btnClass = (action === 'approved') ? 'approve' : 'delete';

                if (action === 'delete') msg = 'This will move the booking to the trash bin.';

                showConfirm(title, msg, btnText, btnClass, () => {
                    updateBookingStatus(id, action);
                });
            }
        });
    }

    async function updateBookingStatus(id, action) {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('action', action);

        try {
            const response = await fetch('update_booking.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.statusText}`);
            }

            // The original PHP script uses JS alerts and redirects.
            // We just need to reload the page to see the change.
            window.location.reload();

        } catch (error) {
            console.error('Error updating status:', error);
            alert('An error occurred.');
        }
    }

    // Reservation search
    if (reservationSearch) {
        reservationSearch.addEventListener('keyup', () => {
            const searchTerm = reservationSearch.value.toLowerCase();
            reservationsTableBody.querySelectorAll('tr').forEach(row => {
                if (row.dataset.search) {
                    const searchData = row.dataset.search || '';
                    if (searchData.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    }
    
    // === NEW RESERVATION ===
    const newReservationBtn = document.getElementById('newReservationBtn');
    const newReservationForm = document.getElementById('newReservationForm');

    if (newReservationBtn) {
        newReservationBtn.addEventListener('click', () => {
            newReservationForm.reset();
            openModal(newReservationModal);
        });
    }

    if (newReservationForm) {
        newReservationForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(newReservationForm);
            
            try {
                const response = await fetch('add_booking.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    alert('Appointment added successfully!');
                    window.location.reload();
                } else {
                    alert(`Error: ${result.message || 'Unknown error'}`);
                }
            } catch (error) {
                console.error('Error adding reservation:', error);
                alert('An error occurred.');
            }
        });
    }

});
</script>

</body>
</html>