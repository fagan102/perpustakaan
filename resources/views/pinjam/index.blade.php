<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen py-10 px-4">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Koleksi Buku</h2>
                <p class="text-gray-500 mt-1">Pilih buku yang ingin Anda pinjam hari ini.</p>
            </div>
            <a href="/user" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm uppercase tracking-wider">
                            <th class="px-6 py-4 font-semibold text-center w-16">No</th>
                            <th class="px-6 py-4 font-semibold">Judul Buku</th>
                            <th class="px-6 py-4 font-semibold">Penulis</th>
                            <th class="px-6 py-4 font-semibold text-center">Stok</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 italic-none">
                        @foreach($buku as $b)
                        <tr class="hover:bg-blue-50/30 transition duration-150">
                            <td class="px-6 py-4 text-center text-gray-500 font-medium">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-gray-900 font-semibold text-base">{{ $b->judul }}</div>
                                <div class="text-xs text-blue-500 font-medium md:hidden">Tersedia: {{ $b->stok }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $b->penulis }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $b->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $b->stok }} Buku
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="/pinjam" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $b->id }}">
                                    <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-sm transition transform active:scale-95 {{ $b->stok <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ $b->stok <= 0 ? 'disabled' : '' }}>
                                        Pinjam
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($buku->isEmpty())
        <div class="text-center py-20">
            <p class="text-gray-400">Maaf, koleksi buku sedang kosong.</p>
        </div>
        @endif
    </div>

</body>
</html>