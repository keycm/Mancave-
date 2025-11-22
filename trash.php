<?php
session_start();
include 'config.php';

// --- SECURITY CHECK ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// --- FETCH TRASH ITEMS WITH PHP ---
$trash_items = [];
$sql = "SELECT * FROM trash_bin ORDER BY deleted_at DESC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $trash_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Trash Bin</title>
    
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

        /* ======== TRASH PAGE ======== */
        .cards-container.trash-page {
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

        .table-body-wrapper {
            flex-grow: 1;
            overflow-y: auto; /* Enable vertical scrolling for the table body */
            background-color: var(--color-bg-card); 
            border-radius: 0 0 12px 12px; 
        }

        .trash-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem; /* Adjusted font size */
            table-layout: fixed; 
        }

        .trash-table th,
        .trash-table td {
            padding: 1rem 1.2rem; 
            text-align: left; /* Changed to left */
            white-space: normal;  /* Allow text wrapping */
            word-break: break-word; /* Force long words to break */
            overflow-wrap: break-word; /* Modern property */
        }

        .trash-table thead {
            background-color: #0e0e0e; 
            color: var(--color-text-light);
            position: sticky; /* Make header sticky */
            top: 0; 
            z-index: 10;
        }

        .trash-table th {
            font-weight: 600;
            color: #f0f0f0; 
            border-bottom: 1px solid #333; 
        }

        .trash-table td {
            color: var(--color-text-dark);
            border-bottom: 1px solid #f0f0f0; 
            background-color: var(--color-bg-card); 
        }

        .trash-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .trash-table td:nth-child(5) { /* Actions column */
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
        .action-btn.restore { background-color: var(--color-increase); color: white; }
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
        .btn-confirm.restore { background-color: var(--color-increase); }
        .btn-confirm.delete { background-color: var(--color-decrease); }
      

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

            .trash-table {
                font-size: 0.8rem;
            }
            .trash-table th,
            .trash-table td {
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
                <img src="kanto.png" alt="Zyrus Barber Shop Logo" class="logo-image">
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="admin.php" title="Dashboard"><i class="fas fa-th-large"></i></a> </li>
                    <li>
                        <a href="reservations.php" title="Reservations"><i class="fas fa-calendar-alt"></i></a> </li>
                    <li>
                        <a href="content.php" title="Content"><i class="fas fa-image"></i></a> </li>
                    <li>
                        <a href="users.php" title="Users"><i class="fas fa-users"></i></a> </li>
                    <li>
                        <a href="super_admin.php" title="Super Admin"><i class="fas fa-user-cog"></i></a> </li>
                    <li class="active">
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
                <i id="header-icon" class="fas fa-trash-alt"></i>
                <i class="fas fa-play"></i>
                <h1 id="header-title">Trash Bin</h1>
            </div>
            <div class="header-right">
                <i class="fas fa-info-circle"></i>
            </div>
        </header>

        <div class="cards-container trash-page" id="trash-section" style="display: block;">
            <div class="card full-width-table-card">
                <div class="table-controls">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="trashSearch" placeholder="Search by name or source...">
                    </div>
                </div>
                
                <div class="table-body-wrapper">
                    <table class="trash-table">
                        <thead>
                            <tr>
                                <th>Trash ID</th>
                                <th>Item Name</th>
                                <th>Source</th>
                                <th>Original ID</th>
                                <th>Deleted At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="trashTableBody">
                            
                            <?php if (empty($trash_items)): ?>
                                <tr><td colspan="6">Trash bin is empty.</td></tr>
                            <?php else: ?>
                                <?php foreach ($trash_items as $item): ?>
                                    <?php
                                        // Split item_name to get the display name
                                        $item_name_parts = explode('|', $item['item_name']);
                                        $display_name = $item_name_parts[0];
                                    ?>
                                    <tr data-id="<?php echo $item['id']; ?>" data-search="<?php echo strtolower(htmlspecialchars($display_name . ' ' . $item['source'])); ?>">
                                        <td><?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($display_name); ?></td>
                                        <td><?php echo htmlspecialchars($item['source']); ?></td>
                                        <td><?php echo $item['item_id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['deleted_at']); ?></td>
                                        <td>
                                            <button class="action-btn restore" data-action="restore" title="Restore"><i class="fas fa-undo"></i></button>
                                            <button class="action-btn delete" data-action="permanent_delete" title="Delete Permanently"><i class="fas fa-times"></i></button>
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
                <button class="modal-close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <p id="confirmModalMessage">This action cannot be undone.</p>
                <div class="modal-actions">
                    <button class="btn-cancel">Cancel</button>
                    <button class="btn-confirm" id="confirmModalButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>
    
<script>
document.addEventListener('DOMContentLoaded', () => {

    // === MODAL & CONFIRMATION ===
    const confirmModal = document.getElementById('confirmModal');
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

    // === TRASH BIN ===
    const trashTableBody = document.getElementById('trashTableBody');
    const trashSearch = document.getElementById('trashSearch');

    // Event delegation for trash table
    if (trashTableBody) {
        trashTableBody.addEventListener('click', async (e) => {
            const button = e.target.closest('button');
            if (!button) return;

            const action = button.dataset.action;
            const tr = button.closest('tr');
            const id = tr.dataset.id;
            
            let title = (action === 'restore') ? 'Restore Item' : 'Delete Permanently';
            let msg = `Are you sure you want to ${action.replace('_', ' ')} this item?`;
            let btnText = (action === 'restore') ? 'Restore' : 'Delete';
            let btnClass = (action === 'restore') ? 'restore' : 'delete';

            if (action === 'permanent_delete') msg += ' This action cannot be undone.';

            showConfirm(title, msg, btnText, btnClass, () => {
                updateTrashItem(id, action);
            });
        });
    }

    async function updateTrashItem(id, action) {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('action', action);

        try {
            const response = await fetch('restore_item.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.statusText}`);
            }

            const result = await response.json();
            
            if (result.status === 'success') {
                alert(result.message);
                window.location.reload(); // Reload to see the change
            } else {
                alert(`Error: ${result.message || 'Unknown error'}`);
            }

        } catch (error) {
            console.error('Error updating trash item:', error);
            alert('An error occurred.');
        }
    }

    // Trash search
    if (trashSearch) {
        trashSearch.addEventListener('keyup', () => {
            const searchTerm = trashSearch.value.toLowerCase();
            trashTableBody.querySelectorAll('tr').forEach(row => {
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