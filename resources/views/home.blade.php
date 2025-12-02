{{-- resources/views/home.blade.php --}}
@extends('layouts.guest')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Selamat Datang di Blog Kami</h1>
                <p class="text-xl mb-8">Temukan artikel menarik, tutorial, dan berita terbaru seputar teknologi dan perkembangan terkini.</p>
                <form action="{{ route('artikel.search') }}" method="GET" class="max-w-md mx-auto">
                    <div class="flex">
                        <input type="text" name="q" placeholder="Cari artikel..." 
                               class="flex-1 px-4 py-3 rounded-l-lg text-gray-900 focus:outline-none">
                        <button type="submit" 
                                class="bg-yellow-500 text-white px-6 py-3 rounded-r-lg hover:bg-yellow-600 transition">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Featured Articles -->
    <div class="container mx-auto px-4 py-12">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Artikel Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($artikelTerbaru as $artikel)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                        <a href="{{ route('artikel.show', $artikel->slug) }}">
                            <img src="{{ $artikel->gambar_artikel_url }}" 
                                 alt="{{ $artikel->judul }}" 
                                 class="w-full h-48 object-cover">
                        </a>
                        <div class="p-6">
                            <div class="flex items-center mb-3">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                                    {{ $artikel->kategori->nama_kategori }}
                                </span>
                                <span class="ml-3 text-gray-500 text-sm">
                                    {{ $artikel->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <a href="{{ route('artikel.show', $artikel->slug) }}" 
                               class="block text-xl font-bold text-gray-800 hover:text-blue-600 mb-3">
                                {{ $artikel->judul }}
                            </a>
                            <p class="text-gray-600 mb-4">
                                {{ Str::limit($artikel->meta_description, 120) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="{{ asset('storage/' . $artikel->user->profile_picture) }}" 
                                         alt="{{ $artikel->user->name }}" 
                                         class="w-8 h-8 rounded-full mr-2">
                                    <span class="text-sm text-gray-700">{{ $artikel->user->name }}</span>
                                </div>
                                <span class="text-gray-500 text-sm">
                                    <i class="fas fa-eye mr-1"></i>{{ $artikel->views }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Popular Articles -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Artikel Populer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($artikelPopuler as $artikel)
                    <div class="flex bg-white rounded-lg shadow overflow-hidden">
                        <div class="w-1/3">
                            <a href="{{ route('artikel.show', $artikel->slug) }}">
                                <img src="{{ $artikel->gambar_artikel_url }}" 
                                     alt="{{ $artikel->judul }}" 
                                     class="w-full h-full object-cover">
                            </a>
                        </div>
                        <div class="w-2/3 p-6">
                            <div class="flex items-center mb-2">
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded">
                                    {{ $artikel->kategori->nama_kategori }}
                                </span>
                            </div>
                            <a href="{{ route('artikel.show', $artikel->slug) }}" 
                               class="block font-bold text-gray-800 hover:text-blue-600 mb-2">
                                {{ $artikel->judul }}
                            </a>
                            <p class="text-gray-600 text-sm mb-3">
                                {{ Str::limit($artikel->meta_description, 80) }}
                            </p>
                            <div class="flex items-center text-sm text-gray-500">
                                <span>{{ $artikel->created_at->format('d M Y') }}</span>
                                <span class="mx-2">•</span>
                                <span><i class="fas fa-eye mr-1"></i>{{ $artikel->views }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Categories -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Kategori</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($kategoris as $kategori)
                    <a href="{{ route('artikel.kategori', $kategori->slug) }}" 
                       class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
                        <div class="text-2xl mb-2">📚</div>
                        <h3 class="font-bold text-gray-800">{{ $kategori->nama_kategori }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $kategori->artikels_count }} artikel</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection