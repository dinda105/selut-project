<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'pop-in': 'popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275)',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        popIn: {
                            '0%': { opacity: '0', transform: 'scale(0.95)' },
                            '100%': { opacity: '1', transform: 'scale(1)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-[#fcfdff] text-gray-800 font-sans antialiased min-h-screen flex flex-col">

    <!-- Header / Navbar -->
    <header class="bg-blue-600 shadow-md sticky top-0 z-20 animate-fade-in relative overflow-hidden">
        <!-- Abstract background pattern for header -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0,0 L100,0 L100,100 Z" fill="white"></path>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex items-center justify-between h-16">
                <!-- Branding -->
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center text-white border border-white/30 shadow-inner">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                    </div>
                    <h1 class="text-xl font-bold text-white tracking-tight leading-none">PT Londo Bell</h1>
                </div>

                <!-- Navigation -->
                <nav class="flex gap-1 sm:gap-2">
                    <a href="/"
                        class="px-4 py-2 rounded-lg bg-white/20 text-white font-semibold text-sm transition-all shadow-sm ring-1 ring-white/30">
                        Dashboard
                    </a>
                    <a href="/employees"
                        class="px-4 py-2 rounded-lg text-blue-50 hover:bg-white/10 hover:text-white font-medium text-sm transition-all focus:outline-none">
                        Data Karyawan
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-slide-up">

        <div class="mb-8">
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Executive Dashboard</h2>
            <p class="text-sm text-gray-500 font-medium">Ringkasan statistik sumber daya manusia PT Londo Bell.</p>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <!-- Card 1 -->
            <div class="bg-white rounded-[1.25rem] p-6 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] border border-gray-100 relative overflow-hidden group hover:shadow-[0_8px_30px_-4px_rgba(0,0,0,0.08)] transition-all animate-pop-in"
                style="animation-delay: 100ms;">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500">
                </div>
                <div class="relative flex flex-col items-center justify-center text-center h-full">
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Total Karyawan</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-5xl font-black text-gray-900">{{ $totalKaryawan }}</span>
                        <span class="text-sm font-semibold text-indigo-600">Orang</span>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-[1.25rem] p-6 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] border border-gray-100 relative overflow-hidden group hover:shadow-[0_8px_30px_-4px_rgba(0,0,0,0.08)] transition-all animate-pop-in"
                style="animation-delay: 200ms;">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500">
                </div>
                <div class="relative flex flex-col items-center justify-center text-center h-full">
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Rata-rata Umur</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-5xl font-black text-gray-900">{{ number_format($rataUmur, 0) }}</span>
                        <span class="text-sm font-semibold text-purple-600">Tahun</span>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-[1.25rem] p-6 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.04)] border border-gray-100 relative overflow-hidden group hover:shadow-[0_8px_30px_-4px_rgba(0,0,0,0.08)] transition-all animate-pop-in"
                style="animation-delay: 300ms;">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-pink-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500">
                </div>
                <div class="relative flex flex-col items-center justify-center text-center h-full">
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Umur Tertua</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-5xl font-black text-gray-900">{{ $umurTertua ?? 0 }}</span>
                        <span class="text-sm font-semibold text-pink-600">Tahun</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Chart Section -->
        <div class="bg-white rounded-[1.25rem] shadow-[0_8px_30px_-4px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden animate-slide-up"
            style="animation-delay: 400ms;">
            <div class="px-7 py-5 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Distribusi Umur Karyawan
                </h3>
            </div>

            <div class="p-6 sm:p-8 w-full">
                <!-- Wrapper for responsive height -->
                <div class="relative w-full h-[300px] sm:h-[400px]">
                    @if($totalKaryawan > 0)
                    <canvas id="ageDistributionChart"></canvas>
                    @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2-2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                </path>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-500">Data Tidak Tersedia</p>
                        <p class="text-xs text-gray-400 mt-1 max-w-xs mx-auto">Silakan tambahkan data karyawan terlebih
                            dahulu untuk melihat grafik distribusi umur.</p>
                        <a href="/employees"
                            class="mt-4 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg text-sm font-medium hover:bg-indigo-100 transition-colors">
                            Kelola Karyawan
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 mt-auto">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500 font-medium">
                &copy; {{ date('Y') }} Sistem Manajemen Karyawan. Hak Cipta Dilindungi.
            </p>
            <div class="flex items-center gap-1 text-sm font-medium text-gray-400">
                <span>Dibuat untuk</span>
                <span class="text-indigo-600 font-bold">PT Londo Bell</span>
            </div>
        </div>
    </footer>

    <!-- Chart Configuration Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if ($totalKaryawan > 0)
                const ctx = document.getElementById('ageDistributionChart').getContext('2d');

            // Parse PHP data to JS
            const rawData = @json($distribusiUmur);
            const labels = Object.keys(rawData);
            const dataValues = Object.values(rawData);

            // Create Gradient
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.9)');   // Blue 600
            gradient.addColorStop(1, 'rgba(37, 99, 235, 0.2)');   // Blue transparent

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Karyawan',
                        data: dataValues,
                        backgroundColor: gradient,
                        borderColor: 'rgba(37, 99, 235, 1)',
                        borderWidth: 1,
                        borderRadius: 6,
                        borderSkipped: false,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false // Disable default legend as it's clear from title
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)', // Gray 900
                            titleFont: { size: 13, family: "'Inter', sans-serif", weight: 'bold' },
                            bodyFont: { size: 14, family: "'Inter', sans-serif" },
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                title: function (context) {
                                    return 'Rentang Umur: ' + context[0].label;
                                },
                                label: function (context) {
                                    return context.raw + ' Orang';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(243, 244, 246, 1)', // Gray 100
                                drawBorder: false,
                            },
                            ticks: {
                                font: { family: "'Inter', sans-serif", size: 12 },
                                color: '#6B7280', // Gray 500
                                stepSize: 1,
                                precision: 0
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false,
                            },
                            ticks: {
                                font: { family: "'Inter', sans-serif", size: 12, weight: '500' },
                                color: '#4B5563' // Gray 600
                            }
                        }
                    },
                    animation: {
                        y: {
                            duration: 1500,
                            easing: 'easeOutQuart'
                        }
                    }
                }
            });
            @endif
        });
    </script>
</body>

</html>