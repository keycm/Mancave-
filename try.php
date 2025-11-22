<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A&F PaintShop - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .content {
            transition: all 0.3s ease;
        }
        .active-tab {
            background-color: #3b82f6;
            color: white;
        }
        .gallery-item {
            position: relative;
        }
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .modal {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .modal-hidden {
            opacity: 0;
            transform: translateY(-20px);
            pointer-events: none;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 50;
                height: 100vh;
            }
            .sidebar-open {
                transform: translateX(0);
            }
            .content {
                width: 100%;
            }
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="sidebar bg-blue-800 text-white w-64 flex-shrink-0">
            <div class="p-4 flex items-center justify-between border-b border-blue-700">
                <div class="flex items-center">
                    <i class="fas fa-paint-roller text-2xl mr-2"></i>
                    <span class="text-xl font-bold">A&F PaintShop</span>
                </div>
                <button class="mobile-menu-btn md:hidden text-white" onclick="toggleSidebar()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center mr-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="font-medium">Admin</div>
                        <div class="text-xs text-blue-200">Super Admin</div>
                    </div>
                </div>
                <nav>
                    <ul>
                        <li class="mb-1">
                            <a href="#" class="flex items-center p-2 rounded hover:bg-blue-700 transition" onclick="showTab('dashboard')">
                                <i class="fas fa-tachometer-alt mr-3"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center p-2 rounded hover:bg-blue-700 transition" onclick="showTab('gallery')">
                                <i class="fas fa-images mr-3"></i>
                                <span>Restoration Gallery</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center p-2 rounded hover:bg-blue-700 transition" onclick="showTab('pricing')">
                                <i class="fas fa-tags mr-3"></i>
                                <span>Service Fees</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center p-2 rounded hover:bg-blue-700 transition" onclick="showTab('bookings')">
                                <i class="fas fa-calendar-check mr-3"></i>
                                <span>Bookings</span>
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="flex items-center p-2 rounded hover:bg-blue-700 transition" onclick="showTab('inquiries')">
                                <i class="fas fa-envelope mr-3"></i>
                                <span>Inquiries</span>
                            </a>
                        </li>
                        <li class="mt-6 pt-4 border-t border-blue-700">
                            <a href="#" class="flex items-center p-2 rounded hover:bg-blue-700 transition">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content flex-1 overflow-auto">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-4">
                    <button class="mobile-menu-btn md:hidden text-gray-600" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="flex items-center">
                        <div class="relative">
                            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <button class="ml-4 text-gray-600 hover:text-gray-800">
                            <i class="fas fa-bell"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="p-4">
                <!-- Dashboard Tab -->
                <div id="dashboard-tab" class="tab-content">
                    <h1 class="text-2xl font-bold mb-6">Dashboard Overview</h1>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white p-4 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                                    <i class="fas fa-calendar-check text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-gray-500">Today's Bookings</div>
                                    <div class="text-2xl font-bold">5</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                                    <i class="fas fa-envelope text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-gray-500">New Inquiries</div>
                                    <div class="text-2xl font-bold">12</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                                    <i class="fas fa-dollar-sign text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-gray-500">Monthly Revenue</div>
                                    <div class="text-2xl font-bold">$8,450</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                                    <i class="fas fa-images text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-gray-500">Gallery Items</div>
                                    <div class="text-2xl font-bold">24</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white p-4 rounded-lg shadow">
                            <h2 class="text-lg font-semibold mb-4">Recent Bookings</h2>
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="border-b">
                                            <th class="text-left py-2 px-4">Customer</th>
                                            <th class="text-left py-2 px-4">Service</th>
                                            <th class="text-left py-2 px-4">Date</th>
                                            <th class="text-left py-2 px-4">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="py-2 px-4">John Smith</td>
                                            <td class="py-2 px-4">Car Restoration</td>
                                            <td class="py-2 px-4">May 15, 2023</td>
                                            <td class="py-2 px-4"><span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Confirmed</span></td>
                                        </tr>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="py-2 px-4">Sarah Johnson</td>
                                            <td class="py-2 px-4">Furniture Painting</td>
                                            <td class="py-2 px-4">May 16, 2023</td>
                                            <td class="py-2 px-4"><span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">Pending</span></td>
                                        </tr>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="py-2 px-4">Michael Brown</td>
                                            <td class="py-2 px-4">Wall Painting</td>
                                            <td class="py-2 px-4">May 17, 2023</td>
                                            <td class="py-2 px-4"><span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Scheduled</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow">
                            <h2 class="text-lg font-semibold mb-4">Recent Inquiries</h2>
                            <div class="space-y-4">
                                <div class="border-b pb-3">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="font-medium">Robert Davis</div>
                                            <div class="text-sm text-gray-500">Interested in antique restoration</div>
                                        </div>
                                        <div class="text-xs text-gray-400">2 hours ago</div>
                                    </div>
                                </div>
                                <div class="border-b pb-3">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="font-medium">Emily Wilson</div>
                                            <div class="text-sm text-gray-500">Question about pricing for large project</div>
                                        </div>
                                        <div class="text-xs text-gray-400">5 hours ago</div>
                                    </div>
                                </div>
                                <div class="border-b pb-3">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="font-medium">Thomas Miller</div>
                                            <div class="text-sm text-gray-500">Request for commercial space painting</div>
                                        </div>
                                        <div class="text-xs text-gray-400">1 day ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-lg shadow">
                        <h2 class="text-lg font-semibold mb-4">Monthly Revenue</h2>
                        <div class="h-64">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gallery Tab -->
                <div id="gallery-tab" class="tab-content hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">Restoration Gallery</h1>
                        <button onclick="openAddImageModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus mr-2"></i> Add Image
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <!-- Gallery items will be added here dynamically -->
                        <div class="gallery-item bg-white rounded-lg overflow-hidden shadow">
                            <img src="https://images.unsplash.com/photo-1550355291-bbee04a92027?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Restoration project" class="w-full h-48 object-cover">
                            <div class="p-3">
                                <h3 class="font-medium">Vintage Car Restoration</h3>
                                <p class="text-sm text-gray-500">Completed: May 2023</p>
                            </div>
                            <div class="gallery-overlay">
                                <div class="flex space-x-2">
                                    <button class="bg-white text-blue-600 p-2 rounded-full hover:bg-blue-100">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="bg-white text-red-600 p-2 rounded-full hover:bg-red-100">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="gallery-item bg-white rounded-lg overflow-hidden shadow">
                            <img src="https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Restoration project" class="w-full h-48 object-cover">
                            <div class="p-3">
                                <h3 class="font-medium">Antique Furniture</h3>
                                <p class="text-sm text-gray-500">Completed: April 2023</p>
                            </div>
                            <div class="gallery-overlay">
                                <div class="flex space-x-2">
                                    <button class="bg-white text-blue-600 p-2 rounded-full hover:bg-blue-100">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="bg-white text-red-600 p-2 rounded-full hover:bg-red-100">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="gallery-item bg-white rounded-lg overflow-hidden shadow">
                            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Restoration project" class="w-full h-48 object-cover">
                            <div class="p-3">
                                <h3 class="font-medium">House Exterior</h3>
                                <p class="text-sm text-gray-500">Completed: March 2023</p>
                            </div>
                            <div class="gallery-overlay">
                                <div class="flex space-x-2">
                                    <button class="bg-white text-blue-600 p-2 rounded-full hover:bg-blue-100">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="bg-white text-red-600 p-2 rounded-full hover:bg-red-100">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="gallery-item bg-white rounded-lg overflow-hidden shadow">
                            <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Restoration project" class="w-full h-48 object-cover">
                            <div class="p-3">
                                <h3 class="font-medium">Commercial Space</h3>
                                <p class="text-sm text-gray-500">Completed: February 2023</p>
                            </div>
                            <div class="gallery-overlay">
                                <div class="flex space-x-2">
                                    <button class="bg-white text-blue-600 p-2 rounded-full hover:bg-blue-100">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="bg-white text-red-600 p-2 rounded-full hover:bg-red-100">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing Tab -->
                <div id="pricing-tab" class="tab-content hidden">
                    <h1 class="text-2xl font-bold mb-6">Service Fees</h1>
                    
                    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x">
                            <div class="p-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h3 class="font-semibold text-lg">Residential Painting</h3>
                                    <button onclick="openEditPricingModal('Residential Painting', '65')" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span>Interior Walls</span>
                                        <span class="font-medium">$65/hr</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Exterior Walls</span>
                                        <span class="font-medium">$75/hr</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Ceilings</span>
                                        <span class="font-medium">$70/hr</span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h3 class="font-semibold text-lg">Commercial Painting</h3>
                                    <button onclick="openEditPricingModal('Commercial Painting', '85')" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span>Office Spaces</span>
                                        <span class="font-medium">$85/hr</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Retail Stores</span>
                                        <span class="font-medium">$90/hr</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Warehouses</span>
                                        <span class="font-medium">$75/hr</span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h3 class="font-semibold text-lg">Restoration Services</h3>
                                    <button onclick="openEditPricingModal('Restoration Services', '120')" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span>Furniture</span>
                                        <span class="font-medium">$120/hr</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Automotive</span>
                                        <span class="font-medium">$150/hr</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Antiques</span>
                                        <span class="font-medium">$200/hr</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-4">
                        <h3 class="font-semibold text-lg mb-4">Special Packages</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left py-2 px-4">Package Name</th>
                                        <th class="text-left py-2 px-4">Description</th>
                                        <th class="text-left py-2 px-4">Price</th>
                                        <th class="text-left py-2 px-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-2 px-4">Whole House</td>
                                        <td class="py-2 px-4">Interior painting for entire house</td>
                                        <td class="py-2 px-4">$2,500+</td>
                                        <td class="py-2 px-4">
                                            <button onclick="openEditPricingModal('Whole House', '2500')" class="text-blue-600 hover:text-blue-800 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-2 px-4">Office Makeover</td>
                                        <td class="py-2 px-4">Complete office repainting</td>
                                        <td class="py-2 px-4">$1,800+</td>
                                        <td class="py-2 px-4">
                                            <button onclick="openEditPricingModal('Office Makeover', '1800')" class="text-blue-600 hover:text-blue-800 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-2 px-4">Seasonal Special</td>
                                        <td class="py-2 px-4">Exterior painting discount</td>
                                        <td class="py-2 px-4">15% Off</td>
                                        <td class="py-2 px-4">
                                            <button onclick="openEditPricingModal('Seasonal Special', '15')" class="text-blue-600 hover:text-blue-800 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus mr-2"></i> Add New Package
                        </button>
                    </div>
                </div>

                <!-- Bookings Tab -->
                <div id="bookings-tab" class="tab-content hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">Bookings Management</h1>
                        <div class="flex space-x-2">
                            <select class="border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option>All Status</option>
                                <option>Pending</option>
                                <option>Confirmed</option>
                                <option>Completed</option>
                                <option>Cancelled</option>
                            </select>
                            <input type="date" class="border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">#BK-1001</td>
                                        <td class="px-6 py-4 whitespace-nowrap">John Smith</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Car Restoration</td>
                                        <td class="px-6 py-4 whitespace-nowrap">May 15, 2023</td>
                                        <td class="px-6 py-4 whitespace-nowrap">10:00 AM</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Confirmed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button class="text-blue-600 hover:text-blue-900 mr-2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-yellow-600 hover:text-yellow-900 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">#BK-1002</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Sarah Johnson</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Furniture Painting</td>
                                        <td class="px-6 py-4 whitespace-nowrap">May 16, 2023</td>
                                        <td class="px-6 py-4 whitespace-nowrap">2:00 PM</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button class="text-blue-600 hover:text-blue-900 mr-2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-yellow-600 hover:text-yellow-900 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">#BK-1003</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Michael Brown</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Wall Painting</td>
                                        <td class="px-6 py-4 whitespace-nowrap">May 17, 2023</td>
                                        <td class="px-6 py-4 whitespace-nowrap">9:00 AM</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Scheduled</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button class="text-blue-600 hover:text-blue-900 mr-2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-yellow-600 hover:text-yellow-900 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">#BK-1004</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Emily Wilson</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Office Painting</td>
                                        <td class="px-6 py-4 whitespace-nowrap">May 18, 2023</td>
                                        <td class="px-6 py-4 whitespace-nowrap">1:00 PM</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Cancelled</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button class="text-blue-600 hover:text-blue-900 mr-2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-yellow-600 hover:text-yellow-900 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-3 flex items-center justify-between border-t border-gray-200">
                            <div class="text-sm text-gray-500">
                                Showing <span class="font-medium">1</span> to <span class="font-medium">4</span> of <span class="font-medium">12</span> results
                            </div>
                            <div class="flex space-x-1">
                                <button class="px-3 py-1 border rounded text-gray-500 hover:bg-gray-50">Previous</button>
                                <button class="px-3 py-1 border rounded bg-blue-600 text-white">1</button>
                                <button class="px-3 py-1 border rounded text-gray-500 hover:bg-gray-50">2</button>
                                <button class="px-3 py-1 border rounded text-gray-500 hover:bg-gray-50">3</button>
                                <button class="px-3 py-1 border rounded text-gray-500 hover:bg-gray-50">Next</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inquiries Tab -->
                <div id="inquiries-tab" class="tab-content hidden">
                    <h1 class="text-2xl font-bold mb-6">Customer Inquiries</h1>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-lg shadow overflow-hidden">
                                <div class="border-b border-gray-200 px-4 py-3 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <span class="font-medium">All Inquiries</span>
                                        <span class="ml-2 bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">24</span>
                                    </div>
                                    <select class="border rounded-lg px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option>Newest First</option>
                                        <option>Oldest First</option>
                                        <option>Unread First</option>
                                    </select>
                                </div>
                                <div class="divide-y divide-gray-200 max-h-[600px] overflow-y-auto">
                                    <div class="p-4 hover:bg-gray-50 cursor-pointer border-l-4 border-blue-500">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <div class="font-medium">Robert Davis</div>
                                                <div class="text-sm text-gray-500">Interested in antique restoration</div>
                                            </div>
                                            <div class="text-xs text-gray-400">2 hours ago</div>
                                        </div>
                                        <div class="mt-2 text-sm text-gray-600 line-clamp-2">
                                            Hello, I have an antique dresser that needs restoration. Can you provide an estimate based on photos? What's your availability for this type of work?
                                        </div>
                                    </div>
                                    <div class="p-4 hover:bg-gray-50 cursor-pointer">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <div class="font-medium">Emily Wilson</div>
                                                <div class="text-sm text-gray-500">Question about pricing for large project</div>
                                            </div>
                                            <div class="text-xs text-gray-400">5 hours ago</div>
                                        </div>
                                        <div class="mt-2 text-sm text-gray-600 line-clamp-2">
                                            We're looking to repaint our entire office space (approx. 5,000 sq ft). Do you offer package pricing for commercial projects of this scale?
                                        </div>
                                    </div>
                                    <div class="p-4 hover:bg-gray-50 cursor-pointer">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <div class="font-medium">Thomas Miller</div>
                                                <div class="text-sm text-gray-500">Request for commercial space painting</div>
                                            </div>
                                            <div class="text-xs text-gray-400">1 day ago</div>
                                        </div>
                                        <div class="mt-2 text-sm text-gray-600 line-clamp-2">
                                            Our retail store needs a complete repaint before the holiday season. What's your earliest availability and can you work evenings or weekends?
                                        </div>
                                    </div>
                                    <div class="p-4 hover:bg-gray-50 cursor-pointer">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <div class="font-medium">Jennifer Lopez</div>
                                                <div class="text-sm text-gray-500">Urgent: Water damage repair</div>
                                            </div>
                                            <div class="text-xs text-gray-400">2 days ago</div>
                                        </div>
                                        <div class="mt-2 text-sm text-gray-600 line-clamp-2">
                                            We had a pipe burst and need immediate help with water damage repair and repainting in two rooms. Can you come today for an assessment?
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <div class="p-4 border-b border-gray-200">
                                <h3 class="font-medium">Inquiry Details</h3>
                            </div>
                            <div class="p-4">
                                <div class="mb-4">
                                    <div class="text-sm text-gray-500">From</div>
                                    <div class="font-medium">Robert Davis</div>
                                    <div class="text-sm text-gray-500">robert.davis@example.com</div>
                                    <div class="text-sm text-gray-500">(555) 123-4567</div>
                                </div>
                                <div class="mb-4">
                                    <div class="text-sm text-gray-500">Subject</div>
                                    <div class="font-medium">Interested in antique restoration</div>
                                </div>
                                <div class="mb-4">
                                    <div class="text-sm text-gray-500">Received</div>
                                    <div>May 15, 2023 at 10:30 AM</div>
                                </div>
                                <div class="mb-4">
                                    <div class="text-sm text-gray-500">Message</div>
                                    <div class="mt-2 p-3 bg-gray-50 rounded">
                                        <p>Hello,</p>
                                        <p class="mt-2">I have an antique dresser that needs restoration. It's a family heirloom with some veneer damage and the paint is chipping in several places. Can you provide an estimate based on photos? What's your availability for this type of work?</p>
                                        <p class="mt-2">I've attached some pictures for your reference. Please let me know if you need any additional information.</p>
                                        <p class="mt-2">Best regards,<br>Robert</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-reply mr-2"></i> Reply
                                    </button>
                                    <button class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
                                        <i class="fas fa-archive mr-2"></i> Archive
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Image Modal -->
    <div id="add-image-modal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center p-4 z-50 opacity-0 pointer-events-none">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium">Add New Gallery Image</h3>
                <button onclick="closeModal('add-image-modal')" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4">
                <form>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="image-title">Title</label>
                        <input type="text" id="image-title" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="image-description">Description</label>
                        <textarea id="image-description" rows="3" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="image-date">Completion Date</label>
                        <input type="date" id="image-date" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Upload Image</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500 mb-2">Drag & drop your image here or click to browse</p>
                            <input type="file" class="hidden" id="image-upload">
                            <label for="image-upload" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg cursor-pointer">
                                Select Image
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="p-4 border-t border-gray-200 flex justify-end space-x-3">
                <button onclick="closeModal('add-image-modal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                    Save Image
                </button>
            </div>
        </div>
    </div>

    <!-- Edit Pricing Modal -->
    <div id="edit-pricing-modal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center p-4 z-50 opacity-0 pointer-events-none">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium">Edit Pricing</h3>
                <button onclick="closeModal('edit-pricing-modal')" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4">
                <form>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="service-name">Service Name</label>
                        <input type="text" id="service-name" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="price-type">Price Type</label>
                        <select id="price-type" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>Hourly Rate</option>
                            <option>Fixed Price</option>
                            <option>Square Footage</option>
                            <option>Percentage Discount</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="price-value">Price</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">$</span>
                            <input type="number" id="price-value" class="w-full pl-8 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2" for="price-description">Description (Optional)</label>
                        <textarea id="price-description" rows="2" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </form>
            </div>
            <div class="p-4 border-t border-gray-200 flex justify-end space-x-3">
                <button onclick="closeModal('edit-pricing-modal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                    Update Pricing
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize dashboard chart
        function initChart() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Revenue ($)',
                        data: [6500, 5900, 8000, 8100, 8450, 8300, 9200, 9500, 10200, 11000, 11500, 12000],
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Tab navigation
        function showTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Show selected tab content
            document.getElementById(`${tabId}-tab`).classList.remove('hidden');
            
            // If showing dashboard, initialize chart
            if (tabId === 'dashboard') {
                initChart();
            }
            
            // Close sidebar on mobile
            if (window.innerWidth <= 768) {
                toggleSidebar();
            }
        }

        // Modal functions
        function openAddImageModal() {
            document.getElementById('add-image-modal').classList.remove('modal-hidden');
            document.getElementById('add-image-modal').classList.add('opacity-100');
            document.getElementById('add-image-modal').classList.remove('opacity-0');
            document.getElementById('add-image-modal').classList.remove('pointer-events-none');
        }

        function openEditPricingModal(serviceName, price) {
            document.getElementById('service-name').value = serviceName;
            document.getElementById('price-value').value = price;
            
            document.getElementById('edit-pricing-modal').classList.remove('modal-hidden');
            document.getElementById('edit-pricing-modal').classList.add('opacity-100');
            document.getElementById('edit-pricing-modal').classList.remove('opacity-0');
            document.getElementById('edit-pricing-modal').classList.remove('pointer-events-none');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('modal-hidden');
            document.getElementById(modalId).classList.remove('opacity-100');
            document.getElementById(modalId).classList.add('opacity-0');
            document.getElementById(modalId).classList.add('pointer-events-none');
        }

        // Sidebar toggle for mobile
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('sidebar-open');
        }

        // Initialize dashboard on load
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
            
            // Close modals when clicking outside
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeModal(modal.id);
                    }
                });
            });
        });
    </script>
</body>
</html>