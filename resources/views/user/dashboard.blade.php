<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-blue-600">Libri<span class="text-gray-800">Next</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600 hidden md:block text-sm font-medium">Halo, Nama User 👋</span>
                    <a href="/logout" 
                       class="text-sm font-semibold text-red-500 hover:bg-red-50 px-4 py-2 rounded-lg transition duration-200 border border-red-100">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1 text-lg">Selamat datang kembali! Mau baca buku apa hari ini?</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Buku Dipinjam</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">2</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Tenggat Waktu</p>
                <p class="text-3xl font-bold text-orange-500 mt-2">3 Hari lagi</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Koleksi Buku</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">1,240+</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col md:flex-row items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Cari & Pinjam Buku Baru</h3>
                <p class="text-gray-500 mt-1">Temukan ribuan referensi buku terbaru di perpustakaan digital kami.</p>
            </div>
            <div class="mt-6 md:mt-0">
                <a href="/pinjam" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-200 transition duration-300 transform hover:-translate-y-1">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Mulai Pinjam Buku
                </a>
            </div>
        </div>

    </main>

</body>
</html>