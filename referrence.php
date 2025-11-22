<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A&F Paint Shop - Car Paint Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, rgba(55, 65, 81, 0.9) 0%, rgba(17, 24, 39, 0.9) 100%);
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .gallery-item {
            transition: all 0.3s ease;
        }
        .gallery-item:hover {
            transform: scale(1.03);
        }
        .booking-form {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .nav-link.active {
            border-bottom: 2px solid #4B5563;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <!-- Header/Navigation -->
    <header class="bg-gray-800 text-white sticky top-0 z-50 shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-paint-roller text-2xl text-gray-300"></i>
                    <h1 class="text-xl md:text-2xl font-bold">A&F <span class="text-gray-300">Paint Shop</span></h1>
                </div>
                
                <nav class="hidden md:flex space-x-8">
                    <a href="#home" class="nav-link active py-2 px-1 text-gray-200 hover:text-white transition">Home</a>
                    <a href="#services" class="nav-link py-2 px-1 text-gray-200 hover:text-white transition">Services</a>
                    <a href="#gallery" class="nav-link py-2 px-1 text-gray-200 hover:text-white transition">Gallery</a>
                    <a href="#booking" class="nav-link py-2 px-1 text-gray-200 hover:text-white transition">Book Now</a>
                    <a href="#contact" class="nav-link py-2 px-1 text-gray-200 hover:text-white transition">Contact</a>
                </nav>
                
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-200 hover:text-white focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4">
                <a href="#home" class="block py-2 text-gray-200 hover:text-white transition">Home</a>
                <a href="#services" class="block py-2 text-gray-200 hover:text-white transition">Services</a>
                <a href="#gallery" class="block py-2 text-gray-200 hover:text-white transition">Gallery</a>
                <a href="#booking" class="block py-2 text-gray-200 hover:text-white transition">Book Now</a>
                <a href="#contact" class="block py-2 text-gray-200 hover:text-white transition">Contact</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-gradient text-white py-20 md:py-32">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Premium Car Paint Services</h2>
                <p class="text-xl text-gray-200 mb-8">Transforming your vehicle with precision and artistry. Book your paint job today!</p>
                <div class="flex space-x-4">
                    <a href="#booking" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition">Book Now</a>
                    <a href="#services" class="border border-gray-300 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition">Our Services</a>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <img src="https://images.unsplash.com/photo-1550355291-bbee04a92027?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                     alt="Car Paint Job" 
                     class="rounded-lg shadow-2xl w-full max-w-lg">
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Our Services</h2>
                <div class="w-20 h-1 bg-gray-600 mx-auto"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="service-card bg-gray-50 rounded-lg overflow-hidden shadow-md transition duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                             alt="Full Paint Job" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="bg-gray-700 p-3 rounded-full mr-4">
                                <i class="fas fa-spray-can text-white text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Full Paint Job</h3>
                        </div>
                        <p class="text-gray-600 mb-4">Complete transformation of your vehicle's appearance with our premium paint solutions.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">From $1,200</span>
                            <a href="#booking" class="text-gray-800 hover:text-gray-600 font-medium">Book Now <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="service-card bg-gray-50 rounded-lg overflow-hidden shadow-md transition duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                             alt="Spot Repair" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="bg-gray-700 p-3 rounded-full mr-4">
                                <i class="fas fa-tools text-white text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Spot Repair</h3>
                        </div>
                        <p class="text-gray-600 mb-4">Professional touch-up for scratches, dings, and small damaged areas to restore your car's finish.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">From $150</span>
                            <a href="#booking" class="text-gray-800 hover:text-gray-600 font-medium">Book Now <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="service-card bg-gray-50 rounded-lg overflow-hidden shadow-md transition duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1511919884226-fd3cad34687c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                             alt="Custom Designs" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="bg-gray-700 p-3 rounded-full mr-4">
                                <i class="fas fa-palette text-white text-xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Custom Designs</h3>
                        </div>
                        <p class="text-gray-600 mb-4">Unique artistic designs, wraps, and specialty finishes to make your vehicle stand out.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">From $2,500</span>
                            <a href="#booking" class="text-gray-800 hover:text-gray-600 font-medium">Book Now <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Our Work Gallery</h2>
                <div class="w-20 h-1 bg-gray-600 mx-auto"></div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Gallery Item 1 -->
                <div class="gallery-item overflow-hidden rounded-lg shadow-md bg-white">
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Restored Classic Car" 
                         class="w-full h-64 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Classic Car Restoration</h3>
                        <p class="text-gray-600">1967 Mustang full restoration with custom metallic paint</p>
                    </div>
                </div>
                
                <!-- Gallery Item 2 -->
                <div class="gallery-item overflow-hidden rounded-lg shadow-md bg-white">
                    <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Modern Car Paint" 
                         class="w-full h-64 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Modern Luxury Finish</h3>
                        <p class="text-gray-600">2022 Mercedes-Benz with ceramic coating and custom finish</p>
                    </div>
                </div>
                
                <!-- Gallery Item 3 -->
                <div class="gallery-item overflow-hidden rounded-lg shadow-md bg-white">
                    <img src="https://images.unsplash.com/photo-1504215680853-026ed2a45def?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Custom Design" 
                         class="w-full h-64 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Artistic Custom Design</h3>
                        <p class="text-gray-600">Custom airbrushed artwork on a sports car hood</p>
                    </div>
                </div>
                
                <!-- Gallery Item 4 -->
                <div class="gallery-item overflow-hidden rounded-lg shadow-md bg-white">
                    <img src="https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Paint Correction" 
                         class="w-full h-64 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Paint Correction</h3>
                        <p class="text-gray-600">Before and after of a severe scratch removal</p>
                    </div>
                </div>
                
                <!-- Gallery Item 5 -->
                <div class="gallery-item overflow-hidden rounded-lg shadow-md bg-white">
                    <img src="https://images.unsplash.com/photo-1507136566006-cfc505b114fc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Color Change" 
                         class="w-full h-64 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Complete Color Change</h3>
                        <p class="text-gray-600">From red to deep blue metallic with door jamb treatment</p>
                    </div>
                </div>
                
                <!-- Gallery Item 6 -->
                <div class="gallery-item overflow-hidden rounded-lg shadow-md bg-white">
                    <img src="https://images.unsplash.com/photo-1580273916550-e4c0b05e59bf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Motorcycle Paint" 
                         class="w-full h-64 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Motorcycle Custom Paint</h3>
                        <p class="text-gray-600">Harley Davidson with flame design and clear coat</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="#booking" class="inline-block bg-gray-700 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-medium transition">View More Projects</a>
            </div>
        </div>
    </section>

    <!-- Booking Section -->
    <section id="booking" class="py-16 bg-gray-800 text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Book Your Service</h2>
                <div class="w-20 h-1 bg-gray-400 mx-auto"></div>
            </div>
            
            <div class="max-w-4xl mx-auto bg-gray-700 rounded-xl overflow-hidden booking-form">
                <div class="md:flex">
                    <div class="md:w-1/2 p-8 bg-gray-900">
                        <h3 class="text-2xl font-semibold mb-6">Service Information</h3>
                        
                        <div class="mb-6">
                            <label class="block text-gray-300 mb-2">Select Service</label>
                            <select class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                                <option>Full Paint Job</option>
                                <option>Spot Repair</option>
                                <option>Custom Design</option>
                                <option>Paint Correction</option>
                                <option>Color Change</option>
                                <option>Ceramic Coating</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-300 mb-2">Vehicle Type</label>
                            <select class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                                <option>Sedan</option>
                                <option>SUV</option>
                                <option>Truck</option>
                                <option>Motorcycle</option>
                                <option>Classic Car</option>
                                <option>Other</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-300 mb-2">Preferred Date</label>
                            <input type="text" id="bookingDate" class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="Select available date">
                        </div>
                    </div>
                    
                    <div class="md:w-1/2 p-8">
                        <h3 class="text-2xl font-semibold mb-6">Your Details</h3>
                        
                        <form id="bookingForm" action="process_booking.php" method="POST">
                            <div class="mb-6">
                                <label class="block text-gray-300 mb-2">Full Name</label>
                                <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                            </div>
                            
                            <div class="mb-6">
                                <label class="block text-gray-300 mb-2">Email</label>
                                <input type="email" name="email" required class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                            </div>
                            
                            <div class="mb-6">
                                <label class="block text-gray-300 mb-2">Phone Number</label>
                                <input type="tel" name="phone" required class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                            </div>
                            
                            <div class="mb-6">
                                <label class="block text-gray-300 mb-2">Special Requests</label>
                                <textarea name="requests" rows="3" class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500"></textarea>
                            </div>
                            
                            <button type="submit" class="w-full bg-gray-600 hover:bg-gray-500 text-white font-medium py-3 px-6 rounded-lg transition">
                                Confirm Booking
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Customer Testimonials</h2>
                <div class="w-20 h-1 bg-gray-600 mx-auto"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-yellow-400 text-xl mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"A&F Paint Shop transformed my classic Mustang. The attention to detail was incredible, and the paint job looks better than when it left the factory in 1968!"</p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="John D." class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-gray-800">John D.</h4>
                            <p class="text-gray-500 text-sm">Classic Car Owner</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-yellow-400 text-xl mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"After an accident, my car had significant damage. A&F not only fixed the bodywork but matched the paint perfectly. You can't tell it was ever damaged."</p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah M." class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-gray-800">Sarah M.</h4>
                            <p class="text-gray-500 text-sm">Daily Driver</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-yellow-400 text-xl mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"The custom design I wanted was complex, but the team at A&F made it happen. My car gets compliments everywhere I go. Worth every penny!"</p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Michael T." class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-gray-800">Michael T.</h4>
                            <p class="text-gray-500 text-sm">Custom Design Client</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-gray-800 text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Contact Us</h2>
                <div class="w-20 h-1 bg-gray-400 mx-auto"></div>
            </div>
            
            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-semibold mb-6">Get In Touch</h3>
                    
                    <div class="mb-8">
                        <div class="flex items-start mb-6">
                            <div class="bg-gray-700 p-3 rounded-full mr-4">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-lg mb-1">Our Location</h4>
                                <p class="text-gray-300">123 Auto Paint Ave, Paint City, PC 12345</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start mb-6">
                            <div class="bg-gray-700 p-3 rounded-full mr-4">
                                <i class="fas fa-phone-alt text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-lg mb-1">Call Us</h4>
                                <p class="text-gray-300">(555) 123-4567</p>
                                <p class="text-gray-300">Mon-Fri: 8am-6pm</p>
                                <p class="text-gray-300">Sat: 9am-4pm</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-gray-700 p-3 rounded-full mr-4">
                                <i class="fas fa-envelope text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-lg mb-1">Email Us</h4>
                                <p class="text-gray-300">info@afpaintshop.com</p>
                                <p class="text-gray-300">support@afpaintshop.com</p>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="font-medium text-lg mb-4">Follow Us</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 w-10 h-10 rounded-full flex items-center justify-center transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 w-10 h-10 rounded-full flex items-center justify-center transition">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 w-10 h-10 rounded-full flex items-center justify-center transition">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 w-10 h-10 rounded-full flex items-center justify-center transition">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-2xl font-semibold mb-6">Send Us a Message</h3>
                    <form id="contactForm" action="process_contact.php" method="POST">
                        <div class="mb-6">
                            <label class="block text-gray-300 mb-2">Your Name</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-300 mb-2">Your Email</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-300 mb-2">Subject</label>
                            <input type="text" name="subject" required class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500">
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-300 mb-2">Message</label>
                            <textarea name="message" rows="5" required class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-gray-500"></textarea>
                        </div>
                        
                        <button type="submit" class="bg-gray-600 hover:bg-gray-500 text-white font-medium py-3 px-8 rounded-lg transition">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Frequently Asked Questions</h2>
                <div class="w-20 h-1 bg-gray-600 mx-auto"></div>
            </div>
            
            <div class="max-w-3xl mx-auto">
                <div class="accordion-item mb-4 border-b border-gray-200 pb-4">
                    <button class="accordion-button flex justify-between items-center w-full text-left font-semibold text-gray-800 py-2 focus:outline-none">
                        <span>How long does a full paint job typically take?</span>
                        <i class="fas fa-plus text-gray-600"></i>
                    </button>
                    <div class="accordion-content hidden pt-2 text-gray-600">
                        <p>A full paint job typically takes between 5-10 business days depending on the vehicle size, condition, and the specific services requested. Classic car restorations or custom designs may take longer. We'll provide a detailed timeline during your consultation.</p>
                    </div>
                </div>
                
                <div class="accordion-item mb-4 border-b border-gray-200 pb-4">
                    <button class="accordion-button flex justify-between items-center w-full text-left font-semibold text-gray-800 py-2 focus:outline-none">
                        <span>What's the difference between a standard and premium paint job?</span>
                        <i class="fas fa-plus text-gray-600"></i>
                    </button>
                    <div class="accordion-content hidden pt-2 text-gray-600">
                        <p>Our standard paint job includes high-quality base/clear coat systems with proper surface preparation. The premium option adds additional steps like panel alignment, finer sanding between coats, more layers of clear coat, and ceramic coating protection for enhanced durability and shine.</p>
                    </div>
                </div>
                
                <div class="accordion-item mb-4 border-b border-gray-200 pb-4">
                    <button class="accordion-button flex justify-between items-center w-full text-left font-semibold text-gray-800 py-2 focus:outline-none">
                        <span>Do you offer warranty on your paint jobs?</span>
                        <i class="fas fa-plus text-gray-600"></i>
                    </button>
                    <div class="accordion-content hidden pt-2 text-gray-600">
                        <p>Yes, we offer a 3-year warranty against peeling, cracking, or excessive fading on all our paint work. The warranty requires proper maintenance and doesn't cover damage from accidents, environmental factors, or improper care. We provide detailed care instructions with every job.</p>
                    </div>
                </div>
                
                <div class="accordion-item mb-4 border-b border-gray-200 pb-4">
                    <button class="accordion-button flex justify-between items-center w-full text-left font-semibold text-gray-800 py-2 focus:outline-none">
                        <span>Can you match my car's original paint color exactly?</span>
                        <i class="fas fa-plus text-gray-600"></i>
                    </button>
                    <div class="accordion-content hidden pt-2 text-gray-600">
                        <p>Absolutely. We use advanced computerized color matching systems that can analyze your current paint (even faded) and create a perfect match. For older vehicles, we can research original factory colors. We'll always do a test panel for your approval before proceeding with the full job.</p>
                    </div>
                </div>
                
                <div class="accordion-item mb-4 border-b border-gray-200 pb-4">
                    <button class="accordion-button flex justify-between items-center w-full text-left font-semibold text-gray-800 py-2 focus:outline-none">
                        <span>What payment methods do you accept?</span>
                        <i class="fas fa-plus text-gray-600"></i>
                    </button>
                    <div class="accordion-content hidden pt-2 text-gray-600">
                        <p>We accept all major credit cards (Visa, MasterCard, AMEX, Discover), personal checks with proper ID, cash, and certified checks. For larger jobs over $5,000, we offer financing options through several providers. A deposit is typically required when booking your appointment.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-paint-roller text-2xl text-gray-300"></i>
                        <h3 class="text-xl font-bold text-white">A&F <span class="text-gray-300">Paint Shop</span></h3>
                    </div>
                    <p class="mb-4">Premium automotive paint services with over 15 years of experience transforming vehicles.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="hover:text-white transition">Home</a></li>
                        <li><a href="#services" class="hover:text-white transition">Services</a></li>
                        <li><a href="#gallery" class="hover:text-white transition">Gallery</a></li>
                        <li><a href="#booking" class="hover:text-white transition">Booking</a></li>
                        <li><a href="#contact" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white transition">Full Paint Jobs</a></li>
                        <li><a href="#" class="hover:text-white transition">Spot Repairs</a></li>
                        <li><a href="#" class="hover:text-white transition">Custom Designs</a></li>
                        <li><a href="#" class="hover:text-white transition">Paint Correction</a></li>
                        <li><a href="#" class="hover:text-white transition">Ceramic Coating</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Newsletter</h4>
                    <p class="mb-4">Subscribe to get updates on special offers and seasonal discounts.</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" class="px-4 py-2 rounded-l-lg bg-gray-800 text-white focus:outline-none w-full">
                        <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-r-lg transition">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 text-center">
                <p>&copy; 2023 A&F Paint Shop. All rights reserved.</p>
                <div class="flex justify-center space-x-6 mt-4">
                    <a href="#" class="text-gray-400 hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-8 right-8 bg-gray-700 hover:bg-gray-600 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg transition opacity-0 invisible">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Smooth Scrolling for Navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    document.getElementById('mobile-menu').classList.add('hidden');
                    
                    // Update active nav link
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        });

        // Active Nav Link on Scroll
        window.addEventListener('scroll', function() {
            const scrollPosition = window.scrollY;
            
            document.querySelectorAll('section').forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.offsetHeight;
                const sectionId = section.getAttribute('id');
                
                if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === `#${sectionId}`) {
                            link.classList.add('active');
                        }
                    });
                }
            });
            
            // Back to Top Button
            const backToTopButton = document.getElementById('backToTop');
            if (scrollPosition > 300) {
                backToTopButton.classList.remove('opacity-0', 'invisible');
                backToTopButton.classList.add('opacity-100', 'visible');
            } else {
                backToTopButton.classList.remove('opacity-100', 'visible');
                backToTopButton.classList.add('opacity-0', 'invisible');
            }
        });

        // Back to Top Button Click
        document.getElementById('backToTop').addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Accordion Functionality
        document.querySelectorAll('.accordion-button').forEach(button => {
            button.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const icon = this.querySelector('i');
                
                // Toggle content
                content.classList.toggle('hidden');
                
                // Toggle icon
                if (content.classList.contains('hidden')) {
                    icon.classList.remove('fa-minus');
                    icon.classList.add('fa-plus');
                } else {
                    icon.classList.remove('fa-plus');
                    icon.classList.add('fa-minus');
                }
            });
        });

        // Form Submission (simulated)
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your booking request! We will contact you shortly to confirm your appointment.');
            this.reset();
        });

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you as soon as possible.');
            this.reset();
        });

        // Initialize date picker with disabled dates
        flatpickr("#bookingDate", {
            minDate: "today",
            dateFormat: "Y-m-d",
            disable: [
                // These would normally come from your backend/database
                "2023-12-25", // Christmas
                "2024-01-01", // New Year
                "2023-11-23", // Example booked date
                "2023-12-05", // Example booked date
                "2023-12-12"  // Example booked date
            ],
            locale: {
                firstDayOfWeek: 1 // Start week on Monday
            }
        });
    </script>
</body>
</html>