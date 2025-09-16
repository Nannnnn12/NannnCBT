@extends('layouts.teacher')

@section('title', 'Create Question')

@section('content')
    <div class="flex flex-col px-5 mt-5">
        <div class="w-full flex justify-between items-center">
            <div class="flex flex-col gap-1">
                <p class="font-extrabold text-[30px] leading-[45px]">Overview</p>
            </div>
        </div>
    </div>
    <div class="p-9">
        <div class="grid sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-2 gap-4 mb-4">
            <!-- Courses -->
            @role('teacher')
            <div class="bg-white rounded-2xl shadow-sm p-4 flex items-center gap-4 hover:shadow-md transition">
                <div class="bg-blue-100 p-2.5 rounded-full">
                    <!-- Icon note -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6v12m0-12H6a2 2 0 00-2 2v10a2 2 0 002 2h6m0-12h6a2 2 0 012 2v10a2 2 0 01-2 2h-6" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-2xl text-slate-700">{{$courses->count()}}</h1>
                    <p class="text-blue-500 font-medium text-sm">Courses</p>
                </div>
            </div>
            @endrole

            @role('student')
            <div class="bg-white rounded-2xl shadow-sm p-4 flex items-center gap-4 hover:shadow-md transition">
                <div class="bg-blue-100 p-2.5 rounded-full">
                    <!-- Icon note -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6v12m0-12H6a2 2 0 00-2 2v10a2 2 0 002 2h6m0-12h6a2 2 0 012 2v10a2 2 0 01-2 2h-6" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-2xl text-slate-700">{{$courses->count()}}</h1>
                    <p class="text-blue-500 font-medium text-sm">Courses</p>
                </div>
            </div>
            @endrole

            @role('teacher')
            <div class="bg-white rounded-2xl shadow-sm p-4 flex items-center gap-4 hover:shadow-md transition">
                <div class="bg-green-100 p-2.5 rounded-full">
                    <!-- Icon users -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M5.121 17.804A7.975 7.975 0 0112 15c2.21 0 4.21.896 5.657 2.343M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-2xl text-slate-700">{{count($allStudents)}}</h1>
                    <p class="text-green-500 font-medium text-sm">Students</p>
                </div>
            </div>
        </div>
        @endrole

            @role('student')
            <div class="bg-white rounded-2xl shadow-sm p-4 flex items-center gap-4 hover:shadow-md transition">
                <div class="bg-green-100 p-2.5 rounded-full">
                    <!-- Icon users -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M5.121 17.804A7.975 7.975 0 0112 15c2.21 0 4.21.896 5.657 2.343M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-2xl text-slate-700">{{ $passedCoursesCount }}</h1>
                    <p class="text-green-500 font-medium text-sm">Passed Courses</p>
                </div>
            </div>
            @endrole
        </div>


        <div class="grid sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-2 gap-5 ">
            <div class="bg-white rounded-lg shadow-lg px-4 py-6 flex flex-col items-center">
                <h2 class="text-2xl font-bold mb-4 text-center">Statistik Course</h2>
                <div class="w-full max-w-md aspect-square">
                    <canvas id="bukuChart" class="w-full h-full mt-4"></canvas>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg px-4 py-6 flex flex-col items-center">
                <h2 class="text-2xl font-bold mb-4 text-center">Statistik Course Lulus</h2>
                <div class="w-full max-w-md aspect-square">
                    <canvas id="anggotaChart" class="w-full h-full mt-4"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('tablesDropdown');
            const icon = document.getElementById('dropdownIcon');

            dropdown.classList.toggle('max-h-0');
            dropdown.classList.toggle('max-h-40');
            icon.classList.toggle('rotate-180');
        }

        function toggleMenu() {
            const menu = document.getElementById('navMenu');
            menu.classList.toggle('-translate-x-full');
        }

        function toggleUserMenu() {
            const userMenu = document.getElementById('userMenu');
            if (userMenu) {
                userMenu.classList.toggle('hidden');
            }
        }


        let chart;

        function createChart() {
            const isDark = document.documentElement.classList.contains('dark');

            const textColor = isDark ? '#F3F4F6' : '#1F2937';
            const gridColor = isDark ? '#374151' : '#E5E7EB';
            const bgTooltip = isDark ? '#1F2937' : '#FFFFFF';

            const ctx2 = document.getElementById('bukuChart').getContext('2d');

            chart = new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: ['Fiksi', 'Non-Fiksi', 'Sejarah', 'Komik', 'Biografi', 'Sains'],
                    datasets: [{
                        label: 'Jumlah Buku',
                        data: [120, 80, 40, 60, 30, 90],
                        backgroundColor: 'orange'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // typo diperbaiki
                    plugins: {
                        legend: {
                            labels: {
                                color: textColor
                            }
                        },
                        tooltip: {
                            titleColor: textColor,
                            bodyColor: textColor,
                            backgroundColor: bgTooltip
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        },
                        y: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        }
                    }
                }
            });
        }

        // Buat chart pertama kali
        createChart();


        let memberChart; // simpan instance chart global

        function createMemberChart() {
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#F3F4F6' : '#1F2937';

            const ctx = document.getElementById('anggotaChart').getContext('2d');

            memberChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Tidak Aktif', 'Kadaluarsa'],
                    datasets: [{
                        label: 'Jumlah Member',
                        data: [1020, 530, 310],
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.7)', // Hijau - Aktif
                            'rgba(251, 191, 36, 0.7)', // Kuning - Tidak Aktif
                            'rgba(239, 68, 68, 0.7)' // Merah - Kadaluarsa
                        ],
                        borderColor: [
                            'rgba(34, 197, 94, 1)',
                            'rgba(251, 191, 36, 1)',
                            'rgba(239, 68, 68, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor // warna teks legend
                            }
                        },
                        title: {
                            display: true,
                            text: 'Distribusi Member Perpustakaan',
                            color: textColor // warna judul chart
                        },
                        tooltip: {
                            bodyColor: textColor,
                            titleColor: textColor,
                            backgroundColor: isDark ? '#1F2937' : '#ffffff'
                        }
                    }
                }
            });
        }

        createMemberChart();

        let incomeChart;

        function createIncomeChart() {
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#F3F4F6' : '#1F2937';
            const gridColor = isDark ? '#374151' : '#E5E7EB';
            const tooltipBg = isDark ? '#1F2937' : '#FFFFFF';

            const ctx = document.getElementById('pendapatanChart').getContext('2d');

            incomeChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    datasets: [{
                        label: 'Peminjam (orang)',
                        data: [12, 19, 10, 25, 20, 30],
                        fill: false,
                        borderColor: '#f97316',
                        backgroundColor: '#f97316',
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: textColor
                            }
                        },
                        title: {
                            display: true,
                            text: 'Grafik Peminjaman Per Bulan',
                            color: textColor
                        },
                        tooltip: {
                            titleColor: textColor,
                            bodyColor: textColor,
                            backgroundColor: tooltipBg
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        },
                        y: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        }
                    }
                }
            });
        }

        createIncomeChart();

        const toggle = document.getElementById('darkToggle');
        const html = document.documentElement;

        toggle.addEventListener('click', () => {
            html.classList.toggle('dark');

            requestAnimationFrame(() => {
                chart.destroy();
                createChart();
            });

            requestAnimationFrame(() => {
                memberChart.destroy();
                createMemberChart();
            });

            requestAnimationFrame(() => {
                incomeChart.destroy();
                createIncomeChart();
            });
            // Optional: Simpan preferensi di localStorage
            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });

        // Optional: Atur tema saat halaman dimuat
        window.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('theme') === 'dark') {
                html.classList.add('dark');
            }
        });

        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('tablesDropdown');
            const icon = document.getElementById('dropdownIcon');

            dropdown.classList.toggle('max-h-0');
            dropdown.classList.toggle('max-h-40');
            icon.classList.toggle('rotate-180');
        }

        function toggleMenu() {
            const menu = document.getElementById('navMenu');
            menu.classList.toggle('-translate-x-full');
        }

        function toggleUserMenu() {
            const userMenu = document.getElementById('userMenu');
            if (userMenu) {
                userMenu.classList.toggle('hidden');
            }
        }


        let chart;

        function createChart() {
            const isDark = document.documentElement.classList.contains('dark');

            const textColor = isDark ? '#F3F4F6' : '#1F2937';
            const gridColor = isDark ? '#374151' : '#E5E7EB';
            const bgTooltip = isDark ? '#1F2937' : '#FFFFFF';

            const ctx2 = document.getElementById('bukuChart').getContext('2d');

            chart = new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: ['Fiksi', 'Non-Fiksi', 'Sejarah', 'Komik', 'Biografi', 'Sains'],
                    datasets: [{
                        label: 'Jumlah Buku',
                        data: [120, 80, 40, 60, 30, 90],
                        backgroundColor: 'orange'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // typo diperbaiki
                    plugins: {
                        legend: {
                            labels: {
                                color: textColor
                            }
                        },
                        tooltip: {
                            titleColor: textColor,
                            bodyColor: textColor,
                            backgroundColor: bgTooltip
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        },
                        y: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        }
                    }
                }
            });
        }

        // Buat chart pertama kali
        createChart();


        let memberChart; // simpan instance chart global

        function createMemberChart() {
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#F3F4F6' : '#1F2937';

            const ctx = document.getElementById('anggotaChart').getContext('2d');

            memberChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Tidak Aktif', 'Kadaluarsa'],
                    datasets: [{
                        label: 'Jumlah Member',
                        data: [1020, 530, 310],
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.7)', // Hijau - Aktif
                            'rgba(251, 191, 36, 0.7)', // Kuning - Tidak Aktif
                            'rgba(239, 68, 68, 0.7)' // Merah - Kadaluarsa
                        ],
                        borderColor: [
                            'rgba(34, 197, 94, 1)',
                            'rgba(251, 191, 36, 1)',
                            'rgba(239, 68, 68, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor // warna teks legend
                            }
                        },
                        title: {
                            display: true,
                            text: 'Distribusi Member Perpustakaan',
                            color: textColor // warna judul chart
                        },
                        tooltip: {
                            bodyColor: textColor,
                            titleColor: textColor,
                            backgroundColor: isDark ? '#1F2937' : '#ffffff'
                        }
                    }
                }
            });
        }

        createMemberChart();

        let incomeChart;

        function createIncomeChart() {
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#F3F4F6' : '#1F2937';
            const gridColor = isDark ? '#374151' : '#E5E7EB';
            const tooltipBg = isDark ? '#1F2937' : '#FFFFFF';

            const ctx = document.getElementById('pendapatanChart').getContext('2d');

            incomeChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    datasets: [{
                        label: 'Peminjam (orang)',
                        data: [12, 19, 10, 25, 20, 30],
                        fill: false,
                        borderColor: '#f97316',
                        backgroundColor: '#f97316',
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: textColor
                            }
                        },
                        title: {
                            display: true,
                            text: 'Grafik Peminjaman Per Bulan',
                            color: textColor
                        },
                        tooltip: {
                            titleColor: textColor,
                            bodyColor: textColor,
                            backgroundColor: tooltipBg
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        },
                        y: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        }
                    }
                }
            });
        }

        createIncomeChart();

        const toggle = document.getElementById('darkToggle');
        const html = document.documentElement;

        toggle.addEventListener('click', () => {
            html.classList.toggle('dark');

            requestAnimationFrame(() => {
                chart.destroy();
                createChart();
            });

            requestAnimationFrame(() => {
                memberChart.destroy();
                createMemberChart();
            });

            requestAnimationFrame(() => {
                incomeChart.destroy();
                createIncomeChart();
            });
            // Optional: Simpan preferensi di localStorage
            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });

        // Optional: Atur tema saat halaman dimuat
        window.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('theme') === 'dark') {
                html.classList.add('dark');
            }
        });

        tailwind.config = {
            darkMode: 'class'
        }
    </script>
@endsection
