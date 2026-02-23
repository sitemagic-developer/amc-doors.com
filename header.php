<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMC Doors - Leading Door Solutions in Saudi Arabia</title>
    <!-- Meta Tags for SEO -->
    <meta name="title" content="AWJAH Automatic Doors - Leading Door Solutions in Saudi Arabia">
    <meta name="description" content="AWJAH Automatic Doors provides premium automatic sliding doors, high-speed doors, security gates, and loading technology for commercial and industrial facilities across Saudi Arabia.">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="shortcut icon" href="assets/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="assets/favicon.png">
    <!-- Google Font: DM Sans -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <!-- Animate.css for animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'amc-blue': '#1a3876',
                        'amc-green': '#8dc63f',
                        'amc-dark-blue': '#152b54',
                        'amc-light-gray': '#f5f5f5',
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }
        
        .nav-link {
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #8dc63f;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        /* Improved dropdown behavior */
        .dropdown {
            position: relative;
        }
        
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: white;
            min-width: 220px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            z-index: 100;
            border-radius: 4px;
            overflow: hidden;
            transition: opacity 0.3s, visibility 0.3s;
            transform: translateY(10px);
            padding: 8px 0;
        }
        
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Add a delay before hiding the menu */
        .dropdown .dropdown-menu {
            transition-delay: 0s;
        }
        
        .dropdown:hover .dropdown-menu {
            transition-delay: 0s;
        }
        
        /* Keep showing the menu for some time after hover leaves */
        .dropdown-menu:hover {
            opacity: 1;
            visibility: visible;
        }
        
        /* Add a large padding area above menu to prevent gap issues */
        .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 0;
            right: 0;
            height: 20px;
        }
        
        /* Make the menu items easier to click */
        .dropdown-menu a {
            display: block;
            padding: 10px 16px;
            transition: background-color 0.2s, color 0.2s;
        }
        
        /* Make parent menu item stay highlighted */
        .dropdown:hover .nav-link {
            color: #8dc63f;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <!-- Top Bar -->
    <div class="bg-amc-blue text-white py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="hidden md:flex items-center space-x-4">
                <a href="mailto:m.sales@amc-doors.com" class="flex items-center hover:text-amc-green transition duration-300">
                    <i class="fas fa-envelope mr-2"></i> m.sales@amc-doors.com
                </a>
                <a href="tel:+966557309891" class="flex items-center hover:text-amc-green transition duration-300">
                    <i class="fas fa-phone-alt mr-2"></i> 055 7309 891
                </a>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-amc-green transition duration-300"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-amc-green transition duration-300"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-amc-green transition duration-300"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="hover:text-amc-green transition duration-300"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="index.php" class="flex items-center">
                    <img src="assets/logo.png" alt="AMC Doors Logo" class="h-16">
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="lg:hidden text-amc-blue focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="nav-link font-medium text-amc-blue hover:text-amc-green transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
                    <a href="about.php" class="nav-link font-medium text-amc-blue hover:text-amc-green transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About Us</a>
                    
                    <div class="dropdown relative">
                        <a href="javascript:void(0)" class="nav-link font-medium text-amc-blue hover:text-amc-green transition duration-300 flex items-center <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                            Products <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </a>
                        <div class="dropdown-menu mt-2">
                            <a href="automatic-sliding-doors.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">Automatic Sliding Doors</a>
                            <a href="loading-technology.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">Loading Technology</a>
                            <a href="security-gates.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">Security Gates</a>
                            <a href="high-speed-doors.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">High Speed Doors</a>
                            <a href="other-doors.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">Specialized Door Solutions</a>
                        </div>
                    </div>

                    <div class="dropdown relative">
                        <a href="javascript:void(0)" class="nav-link font-medium text-amc-blue hover:text-amc-green transition duration-300 flex items-center <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">
                            Services <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </a>
                        <div class="dropdown-menu mt-2">
                            <a href="installation-services.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">Installation</a>
                            <a href="maintenance-service.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">Maintenance</a>
                            <a href="repair-services.php" class="block px-4 py-2 text-amc-blue hover:bg-amc-light-gray transition duration-300">Repair</a>
                        </div>
                    </div>
                    
                    <a href="contact.php" class="nav-link font-medium text-amc-blue hover:text-amc-green transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact Us</a>
                    <a href="quote.php" class="bg-amc-green hover:bg-amc-blue text-white font-medium py-2 px-4 rounded-md transition duration-300">Get a Quote</a>
                </nav>
            </div>
        </div>

        <!-- Mobile Navigation (Hidden by default) -->
        <div id="mobile-menu" class="lg:hidden hidden bg-white shadow-inner">
            <div class="container mx-auto px-4 py-3">
                <div class="flex flex-col space-y-3">
                    <a href="index.php" class="font-medium text-amc-blue hover:text-amc-green transition duration-300 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-amc-green' : ''; ?>">Home</a>
                    <a href="about.php" class="font-medium text-amc-blue hover:text-amc-green transition duration-300 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'text-amc-green' : ''; ?>">About Us</a>
                    
                    <div class="mobile-dropdown">
                        <button class="font-medium text-amc-blue hover:text-amc-green transition duration-300 py-2 w-full text-left flex justify-between items-center">
                            Products <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="mobile-dropdown-menu hidden pl-4 mt-1 space-y-2">
                            <a href="automatic-sliding-doors.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">Automatic Sliding Doors</a>
                            <a href="loading-technology.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">Loading Technology</a>
                            <a href="security-gates.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">Security Gates</a>
                            <a href="high-speed-doors.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">High Speed Doors</a>
                            <a href="other-doors.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">Specialized Door Solutions</a>
                        </div>
                    </div>

                    <div class="mobile-dropdown">
                        <button class="font-medium text-amc-blue hover:text-amc-green transition duration-300 py-2 w-full text-left flex justify-between items-center">
                            Services <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="mobile-dropdown-menu hidden pl-4 mt-1 space-y-2">
                            <a href="installation-services.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">Installation</a>
                            <a href="maintenance-service.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">Maintenance</a>
                            <a href="repair-services.php" class="block py-2 text-amc-blue hover:text-amc-green transition duration-300">Repair</a>
                        </div>
                    </div>
                    
                    <a href="contact.php" class="font-medium text-amc-blue hover:text-amc-green transition duration-300 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-amc-green' : ''; ?>">Contact Us</a>
                    <a href="quote.php" class="bg-amc-green hover:bg-amc-blue text-white font-medium py-2 px-4 rounded-md transition duration-300 text-center mt-2">Get a Quote</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow">