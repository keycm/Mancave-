<?php
session_start();
include 'config.php';

// --- SECURITY CHECK ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// --- FETCH USERS WITH PHP ---
$users = [];
// We never select the password hash
$sql = "SELECT id, username, email, role FROM users ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users</title>
    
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

        /* ======== USERS PAGE ======== */
        .cards-container.users-page {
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

        .btn-add-new {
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
        .btn-add-new:hover {
            background-color: #333;
        }

        .table-body-wrapper {
            flex-grow: 1;
            overflow-y: auto; /* Enable vertical scrolling for the table body */
            background-color: var(--color-bg-card); 
            border-radius: 0 0 12px 12px; 
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem; /* Adjusted font size */
            table-layout: fixed; 
        }

        .users-table th,
        .users-table td {
            padding: 1rem 1.2rem; 
            text-align: left; /* Changed to left */
            white-space: normal;  /* Allow text wrapping */
            word-break: break-word; /* Force long words to break */
            overflow-wrap: break-word; /* Modern property */
        }

        .users-table thead {
            background-color: #0e0e0e; 
            color: var(--color-text-light);
            position: sticky; /* Make header sticky */
            top: 0; 
            z-index: 10;
        }

        .users-table th {
            font-weight: 600;
            color: #f0f0f0; 
            border-bottom: 1px solid #333; 
        }

        .users-table td {
            color: var(--color-text-dark);
            border-bottom: 1px solid #f0f0f0; 
            background-color: var(--color-bg-card); 
        }

        .users-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .users-table td:last-child { /* Actions column */
            white-space: nowrap;
        }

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
        .action-btn.edit { background-color: var(--color-increase); color: white; }
        .action-btn.delete { background-color: var(--color-decrease); color: white; }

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
        .modal-body small {
            font-size: 0.8rem;
            color: var(--color-text-muted);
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

            .table-controls {
                flex-direction: column;
                gap: 1rem;
            }
            .search-box {
                width: 100%;
            }
            .btn-add-new {
                width: 100%;
            }

            .users-table {
                font-size: 0.8rem;
            }
            .users-table th,
            .users-table td {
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
                    <li>
                        <a href="reservations.php" title="Reservations"><i class="fas fa-calendar-alt"></i></a> </li>
                    <li>
                        <a href="content.php" title="Content"><i class="fas fa-image"></i></a> </li>
                    <li class="active">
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
                <i id="header-icon" class="fas fa-users"></i>
                <i class="fas fa-play"></i>
                <h1 id="header-title">Admin Panel</h1>
            </div>
            <div class="header-right">
                <i class="fas fa-info-circle"></i>
            </div>
        </header>

        <div class="cards-container users-page" id="users-section" style="display: block;">
            <div class="card full-width-table-card">
                <div class="table-controls">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="userSearch" placeholder="Search by username or email...">
                    </div>
                    <button class="btn-add-new" id="addNewUserBtn">
                        <i class="fas fa-plus"></i>
                        Add New User
                    </button>
                </div>
                
                <div class="table-body-wrapper">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            
                            <?php if (empty($users)): ?>
                                <tr><td colspan="5">No users found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <tr data-id="<?php echo $user['id']; ?>" 
                                        data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                        data-email="<?php echo htmlspecialchars($user['email']); ?>"
                                        data-role="<?php echo htmlspecialchars($user['role']); ?>"
                                        data-search="<?php echo strtolower(htmlspecialchars($user['username'] . ' ' . $user['email'])); ?>">
                                        
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst($user['role'])); ?></td>
                                        <td>
                                            <button class="action-btn edit" data-action="edit" title="Edit"><i class="fas fa-pen"></i></button>
                                            <button class="action-btn delete" data-action="delete" title="Delete"><i class="fas fa-trash"></i></button>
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
    
    <div class="modal-overlay" id="userAddModal">
        <div class="modal-container" style="max-width: 500px;">
            <form id="userAddForm">
                <div class="modal-header">
                    <h3>Add New User</h3>
                    <button type="button" class="modal-close-btn">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="add_username">Username</label>
                        <input type="text" id="add_username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="add_email">Email</label>
                        <input type="email" id="add_email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="add_password">Password</label>
                        <input type="password" id="add_password" name="password" required>
                        <small>Min. 8 characters, with a letter and a number.</small>
                    </div>
                    <div class="form-group">
                        <label for="add_role">Role</label>
                        <select id="add_role" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1rem 1.5rem; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="button" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-submit">Add User</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="modal-overlay" id="userEditModal">
        <div class="modal-container" style="max-width: 500px;">
            <form id="userEditForm">
                <div class="modal-header">
                    <h3>Edit User</h3>
                    <button type="button" class="modal-close-btn">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_user_id" name="id">
                    <div class="form-group">
                        <label for="edit_username">Username</label>
                        <input type="text" id="edit_username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_email">Email</label>
                        <input type="email" id="edit_email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_role">Role</label>
                        <select id="edit_role" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1rem 1.5rem; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="button" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-submit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    
<script>
document.addEventListener('DOMContentLoaded', () => {

    // === MODAL & CONFIRMATION ===
    const confirmModal = document.getElementById('confirmModal');
    const userAddModal = document.getElementById('userAddModal');
    const userEditModal = document.getElementById('userEditModal');
    
    const confirmModalTitle = document.getElementById('confirmModalTitle');
    const confirmModalMessage = document.getElementById('confirmModalMessage');
    const confirmModalButton = document.getElementById('confirmModalButton');
    
    const closeModalButtons = document.querySelectorAll('.modal-close-btn');
    const cancelModalButtons = document.querySelectorAll('.btn-cancel');

    let onConfirmCallback = null; // Store the action to run on confirm

    const openModal = (modalEl) => {
        if(modalEl) modalEl.classList.add('show');
    };

    const closeAllModals = () => {
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.classList.remove('show');
        });
        onConfirmCallback = null;
    };
    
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
    
    closeModalButtons.forEach(btn => btn.addEventListener('click', closeAllModals));
    cancelModalButtons.forEach(btn => btn.addEventListener('click', closeAllModals));
    
    if (confirmModalButton) {
        confirmModalButton.addEventListener('click', () => {
            if (typeof onConfirmCallback === 'function') {
                onConfirmCallback(); 
            }
            closeAllModals(); 
        });
    }

    // === USERS PAGE ===
    const usersTableBody = document.getElementById('usersTableBody');
    const userSearch = document.getElementById('userSearch');
    const addNewUserBtn = document.getElementById('addNewUserBtn');
    const userAddForm = document.getElementById('userAddForm');
    const userEditForm = document.getElementById('userEditForm');

    // Event delegation for users table
    if (usersTableBody) {
        usersTableBody.addEventListener('click', async (e) => {
            const button = e.target.closest('button');
            if (!button) return;

            const action = button.dataset.action;
            const tr = button.closest('tr');
            const id = tr.dataset.id;
            
            if (action === 'edit') {
                // Populate the edit modal
                document.getElementById('edit_user_id').value = id;
                document.getElementById('edit_username').value = tr.dataset.username;
                document.getElementById('edit_email').value = tr.dataset.email;
                document.getElementById('edit_role').value = tr.dataset.role;
                openModal(userEditModal);
                
            } else if (action === 'delete') {
                showConfirm(
                    'Delete User', 
                    `Are you sure you want to permanently delete user ${tr.dataset.username}? This cannot be undone.`, 
                    'Delete', 
                    'delete', 
                    () => {
                        deleteUser(id);
                    }
                );
            }
        });
    }

    // "Add New User" button click
    if (addNewUserBtn) {
        addNewUserBtn.addEventListener('click', () => {
            userAddForm.reset();
            openModal(userAddModal);
        });
    }

    // Handle Add User form submission
    if (userAddForm) {
        userAddForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(userAddForm);
            
            try {
                const response = await fetch('manage_user.php?action=add', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    alert('User added successfully!');
                    window.location.reload();
                } else {
                    alert(`Error: ${result.message || 'Unknown error'}`);
                }
            } catch (error) {
                console.error('Error adding user:', error);
                alert('An error occurred.');
            }
        });
    }
    
    // Handle Edit User form submission
    if (userEditForm) {
        userEditForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(userEditForm);
            
            try {
                const response = await fetch('manage_user.php?action=update', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    alert('User updated successfully!');
                    window.location.reload();
                } else {
                    alert(`Error: ${result.message || 'Unknown error'}`);
                }
            } catch (error) {
                console.error('Error updating user:', error);
                alert('An error occurred.');
            }
        });
    }

    // Delete User function
    async function deleteUser(id) {
        const formData = new FormData();
        formData.append('id', id);

        try {
            const response = await fetch('manage_user.php?action=delete', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.statusText}`);
            }

            const result = await response.json();
            
            if (result.success) {
                alert(result.message || 'User deleted successfully!');
                window.location.reload(); // Reload to see the change
            } else {
                alert(`Error: ${result.message || 'Unknown error'}`);
            }

        } catch (error) {
            console.error('Error deleting user:', error);
            alert('An error occurred.');
        }
    }

    // User search
    if (userSearch) {
        userSearch.addEventListener('keyup', () => {
            const searchTerm = userSearch.value.toLowerCase();
            usersTableBody.querySelectorAll('tr').forEach(row => {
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

});
</script>

</body>
</html>