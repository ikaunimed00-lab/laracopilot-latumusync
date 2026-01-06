<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Oxygen Admin Panel - Manage your website content">

    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://code.jquery.com">
    <link rel="preconnect" href="https://image.pollinations.ai">

    <title>@yield('title', 'Oxygen Admin Panel')</title>

    <!-- Critical CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Enhanced Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite'
                    },
                    backdropBlur: {
                        'xs': '2px'
                    }
                }
            }
        }
    </script>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Custom CSS -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes bounceGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .sidebar {
            transition: all 0.3s ease;
        }

        .sidebar-collapsed {
            width: 64px;
        }

        .sidebar-collapsed .nav-text {
            display: none;
        }

        .sidebar-collapsed .nav-item {
            justify-content: center;
        }

        .sidebar-collapsed .nav-item:hover {
            width: 250px;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar-collapsed .nav-item:hover .nav-text {
            display: block;
            margin-left: 12px;
        }

        .content-area {
            transition: margin-left 0.3s ease;
        }

        .sidebar-collapsed + .content-area {
            margin-left: 64px;
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .data-table {
            transition: all 0.3s ease;
        }

        .data-table:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="sidebar w-64 bg-gray-900 text-white flex flex-col fixed h-full">
            <div class="p-4 border-b border-gray-800">
                <a href="/admin/dashboard" class="flex items-center">
                    <svg class="w-8 h-8 mr-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="currentColor"/>
                        <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="text-xl font-bold nav-text">Oxygen Admin</span>
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1">
                    <li>
                        <a href="/admin/dashboard" class="nav-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200 rounded-lg mx-2">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span class="ml-3 nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/products" class="nav-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200 rounded-lg mx-2">
                            <i class="fas fa-box w-5"></i>
                            <span class="ml-3 nav-text">Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/orders" class="nav-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200 rounded-lg mx-2">
                            <i class="fas fa-shopping-cart w-5"></i>
                            <span class="ml-3 nav-text">Orders</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/customers" class="nav-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200 rounded-lg mx-2">
                            <i class="fas fa-users w-5"></i>
                            <span class="ml-3 nav-text">Customers</span>
                        </a>
                    </li>
                    <li>
                        <a href="/admin/settings" class="nav-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200 rounded-lg mx-2">
                            <i class="fas fa-cog w-5"></i>
                            <span class="ml-3 nav-text">Settings</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="p-4 border-t border-gray-800">
                <form action="/admin/logout" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="nav-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200 rounded-lg w-full">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="ml-3 nav-text">Logout</span>
                    </button>
                </form>
            </div>

            <div class="p-4 border-t border-gray-800">
                <a href="/" class="nav-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200 rounded-lg w-full">
                    <i class="fas fa-arrow-left w-5"></i>
                    <span class="ml-3 nav-text">Back to Website</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="content-area flex-1 ml-64 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
                <div class="px-6 py-4 flex justify-between items-center">
                    <div class="flex items-center">
                        <button id="sidebar-toggle" class="text-gray-600 hover:text-gray-800 focus:outline-none mr-4">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h1 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    </div>

                    <div class="flex items-center">
                        <div class="relative mr-4">
                            <button class="text-gray-600 hover:text-gray-800 focus:outline-none">
                                <i class="fas fa-bell"></i>
                                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full">3</span>
                            </button>
                        </div>

                        <div class="relative">
                            <button class="flex items-center text-gray-600 hover:text-gray-800 focus:outline-none">
                                <img src="https://image.pollinations.ai/prompt/professional%20business%20man%20headshot%20400x400" alt="Admin" class="w-8 h-8 rounded-full">
                                <span class="ml-2 hidden md:block">{{ session('admin_user', 'Admin') }}</span>
                                <i class="fas fa-chevron-down ml-1 hidden md:block"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- jQuery Scripts -->
    <script>
        $(document).ready(function() {
            // Sidebar toggle
            $('#sidebar-toggle').click(function() {
                $('.sidebar').toggleClass('sidebar-collapsed');
                $('.content-area').toggleClass('ml-64 ml-16');
            });

            // Data table initialization
            if ($('.data-table').length) {
                // Add search functionality
                $('#search-input').on('keyup', function() {
                    var value = $(this).val().toLowerCase();
                    $('.data-table tbody tr').filter(function() {
                        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                    });
                });

                // Add row click functionality
                $('.data-table tbody tr').click(function() {
                    window.location = $(this).data('href');
                }).hover(function() {
                    $(this).addClass('bg-gray-50 cursor-pointer');
                }, function() {
                    $(this).removeClass('bg-gray-50 cursor-pointer');
                });
            }

            // Chart initialization
            if ($('#dashboard-chart').length) {
                // This would be replaced with actual chart initialization code
                // For example, using Chart.js or similar library
                console.log('Chart initialization would go here');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>