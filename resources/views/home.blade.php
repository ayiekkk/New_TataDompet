<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tata Dompet - Kelola Keuangan Lebih Mudah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes drawLine {
            from {
                stroke-dasharray: 300;
                stroke-dashoffset: 300;
            }

            to {
                stroke-dasharray: 300;
                stroke-dashoffset: 0;
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-out;
        }

        .animate-fade-in-delay {
            animation: fadeIn 1s ease-out 0.3s both;
        }

        .chart-line {
            animation: drawLine 2s ease-out 0.5s both;
        }

        .float-element {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-gray-50 overflow-x-hidden">
    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 bg-white shadow-lg z-50 px-6 md:px-12 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center flex-wrap ">
            <a href="#" class="text-2xl font-extrabold text-gray-900 tracking-tight">TATA DOMPET</a>

            <ul
                class="flex flex-wrap list-none gap-6 md:gap-10 items-center mt-4 md:mt-0 w-full md:w-auto justify-center md:justify-start">
                <li><a href="#beranda"
                        class="text-gray-600 text-base font-medium hover:text-blue-secondary transition-colors">Beranda</a>
                </li>
                <li><a href="#laporan"
                        class="text-gray-600 text-base font-medium hover:text-blue-secondary transition-colors">Dashboard</a>
                </li>
            </ul>

            <div class="">
                <a href="{{ route('login') }}"
                    class="px-6 py-2 bg-transparent text-gray-600 border-2 border-blue-secondary rounded-md text-sm font-medium hover:bg-blue-secondary hover:text-white transition-all">Sign
                    In</a>
                <a href="{{ route('register') }}"
                    class="px-6 py-2 bg-blue-secondary text-white border-2 border-blue-secondary rounded-md text-sm font-medium hover:bg-blue-primary transition-all">Sign
                    Up</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div
        class="flex items-center justify-center min-h-screen pt-32 pb-10 px-6 md:px-10 gap-10 md:gap-20 flex-col md:flex-row">
        <div class="flex-1 flex items-center justify-center max-w-lg animate-fade-in">
            <svg class="w-full max-w-md" viewBox="0 0 400 350" xmlns="http://www.w3.org/2000/svg">
                <!-- Background Decoration -->
                <ellipse cx="320" cy="140" rx="80" ry="120" fill="#dbeafe" opacity="0.5" />

                <!-- Chart Board -->
                <rect x="80" y="60" width="200" height="140" rx="8" fill="white" stroke="#e5e7eb"
                    stroke-width="2" />

                <!-- Chart Title Lines -->
                <line x1="95" y1="80" x2="150" y2="80" stroke="#d1d5db" stroke-width="3"
                    stroke-linecap="round" />
                <line x1="95" y1="95" x2="130" y2="95" stroke="#e5e7eb" stroke-width="3"
                    stroke-linecap="round" />

                <!-- Dollar Sign -->
                <text x="95" y="125" font-size="24" fill="#3b82f6" font-weight="bold">$</text>

                <!-- Bar Chart -->
                <rect x="130" y="140" width="15" height="40" fill="#9ca3af" opacity="0.5" />
                <rect x="150" y="125" width="15" height="55" fill="#9ca3af" opacity="0.6" />
                <rect x="170" y="135" width="15" height="45" fill="#9ca3af" opacity="0.5" />
                <rect x="190" y="120" width="15" height="60" fill="#9ca3af" opacity="0.6" />

                <!-- Trend Line -->
                <polyline class="chart-line" points="130,155 150,135 170,145 190,125 210,115 240,95" fill="none"
                    stroke="#3b82f6" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />

                <!-- Chart Dots -->
                <circle cx="130" cy="155" r="5" fill="#3b82f6" />
                <circle cx="150" cy="135" r="5" fill="#3b82f6" />
                <circle cx="170" cy="145" r="5" fill="#3b82f6" />
                <circle cx="190" cy="125" r="5" fill="#3b82f6" />
                <circle cx="210" cy="115" r="5" fill="#3b82f6" />
                <circle cx="240" cy="95" r="5" fill="#3b82f6" />

                <!-- Person Silhouette -->
                <ellipse cx="95" cy="230" rx="18" ry="20" fill="#1a1a1a" />
                <path d="M 95 250 Q 75 260, 70 290 L 85 290 L 95 270 L 105 290 L 120 290 Q 115 260, 95 250 Z"
                    fill="#1a1a1a" />

                <!-- Coins -->
                <g class="float-element">
                    <ellipse cx="115" cy="260" rx="20" ry="22" fill="#60a5fa" />
                    <ellipse cx="115" cy="260" rx="16" ry="18" fill="#93c5fd" />
                    <ellipse cx="125" cy="275" rx="18" ry="20" fill="#60a5fa"
                        opacity="0.8" />
                    <ellipse cx="125" cy="275" rx="14" ry="16" fill="#93c5fd"
                        opacity="0.8" />
                </g>

                <!-- Decorative Plant -->
                <path d="M 330 200 Q 335 180, 340 200 Q 345 180, 350 200" fill="none" stroke="#93c5fd"
                    stroke-width="3" />
                <ellipse cx="340" cy="175" rx="8" ry="12" fill="#93c5fd"
                    opacity="0.7" />
                <ellipse cx="350" cy="175" rx="8" ry="12" fill="#93c5fd"
                    opacity="0.7" />
                <line x1="340" y1="200" x2="340" y2="220" stroke="#60a5fa"
                    stroke-width="4" />

                <!-- Base Line -->
                <line x1="60" y1="295" x2="320" y2="295" stroke="#e5e7eb"
                    stroke-width="2" />
            </svg>
        </div>

        <div class="flex-1 max-w-xl animate-fade-in-delay">
            <h1 class="text-5xl font-extrabold text-gray-900 mb-8 tracking-tight">TATA DOMPET</h1>
            <p class="text-lg text-gray-600 leading-relaxed mb-12">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                Pellentesque a consectetur risus, a imperdiet sapien.
            </p>
            <a href="{{ route('dashboard') }}"
                class="inline-block px-12 py-4 bg-blue-secondary text-white rounded-lg text-lg font-medium shadow-lg shadow-blue-secondary/30 hover:bg-blue-primary hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-secondary/40 transition-all">Let's
                Start</a>
        </div>
    </div>
</body>

</html>
