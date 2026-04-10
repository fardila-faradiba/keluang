<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluang - Your Cute Money Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Mali', cursive;
        }
        .bg-custom-pink { background-color: #FFD1DC; }
        .text-custom-pink-dark { color: #D13063; }
        .border-custom-pink-dark { border-color: #D13063; }
        .btn-primary {
            background-color: #FF69B4;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-primary:hover {
            background-color: #D13063;
        }
        .card {
            background-color: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 10px 20px rgba(255, 105, 180, 0.1);
            border: 1px solid #FFD1DC;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-700">

    <div class="flex min-h-screen">
        <!-- Sidebar for Desktop -->
        @auth
        <aside class="w-64 bg-custom-pink text-white flex-col justify-between hidden lg:flex">
            <div>
                <div class="p-6 text-center">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-custom-pink-dark">
                        <i class="fas fa-wallet"></i> Keluang
                    </a>
                </div>
                <nav class="mt-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 text-custom-pink-dark hover:bg-white hover:bg-opacity-50 transition">
                        <i class="fas fa-home w-6"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('transactions.index') }}" class="flex items-center px-6 py-3 text-custom-pink-dark hover:bg-white hover:bg-opacity-50 transition">
                        <i class="fas fa-exchange-alt w-6"></i>
                        <span>Transactions</span>
                    </a>
                    <a href="{{ route('categories.index') }}" class="flex items-center px-6 py-3 text-custom-pink-dark hover:bg-white hover:bg-opacity-50 transition">
                        <i class="fas fa-tags w-6"></i>
                        <span>Categories</span>
                    </a>
                    <a href="{{ route('reports.index') }}" class="flex items-center px-6 py-3 text-custom-pink-dark hover:bg-white hover:bg-opacity-50 transition">
                        <i class="fas fa-chart-pie w-6"></i>
                        <span>Reports</span>
                    </a>
                </nav>
            </div>
            <div class="p-6">
                 <a href="{{ route('profile.index') }}" class="flex items-center px-6 py-3 text-custom-pink-dark hover:bg-white hover:bg-opacity-50 transition">
                    <i class="fas fa-user-cog w-6"></i>
                    <span>Profile</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-6 py-3 text-custom-pink-dark hover:bg-white hover:bg-opacity-50 transition">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
        @endauth

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar for Mobile -->
            @auth
            <header class="lg:hidden bg-custom-pink p-4 flex justify-between items-center">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-custom-pink-dark">
                    <i class="fas fa-wallet"></i> Keluang
                </a>
                <button id="mobile-menu-button" class="text-custom-pink-dark text-xl">
                    <i class="fas fa-bars"></i>
                </button>
            </header>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="lg:hidden hidden bg-white p-4">
                 <a href="{{ route('dashboard') }}" class="block py-2 px-4 text-sm text-gray-700 hover:bg-pink-50 rounded">Dashboard</a>
                 <a href="{{ route('transactions.index') }}" class="block py-2 px-4 text-sm text-gray-700 hover:bg-pink-50 rounded">Transactions</a>
                 <a href="{{ route('categories.index') }}" class="block py-2 px-4 text-sm text-gray-700 hover:bg-pink-50 rounded">Categories</a>
                 <a href="{{ route('reports.index') }}" class="block py-2 px-4 text-sm text-gray-700 hover:bg-pink-50 rounded">Reports</a>
                 <a href="{{ route('profile.index') }}" class="block py-2 px-4 text-sm text-gray-700 hover:bg-pink-50 rounded">Profile</a>
                 <form action="{{ route('logout') }}" method="POST" class="block">
                     @csrf
                     <button type="submit" class="w-full text-left py-2 px-4 text-sm text-gray-700 hover:bg-pink-50 rounded">Logout</button>
                 </form>
            </div>
            @endauth

            <main class="flex-1 p-6 lg:p-10">
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-md" role="alert">
                        <p class="font-bold">Success!</p>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-md" role="alert">
                        <p class="font-bold">Oops!</p>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>

    @auth
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
    @endauth
    @stack('scripts')
</body>
</html>
