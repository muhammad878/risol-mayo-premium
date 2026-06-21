@extends('frontend.layouts.app')

@section('title', 'Menu Risol - Risol Mayo Premium')

@section('content')
<div class="bg-slate-50">
    <!-- Page Header -->
    <div class="bg-gradient-primary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute animate-float" style="top: 10%; left: 5%;">
                <svg class="w-20 h-20 text-white opacity-20" viewBox="0 0 80 80" fill="currentColor">
                    <circle cx="40" cy="40" r="40" />
                </svg>
            </div>
            <div class="absolute animate-float animation-delay-500" style="top: 20%; right: 10%;">
                <svg class="w-32 h-32 text-white opacity-10" viewBox="0 0 80 80" fill="currentColor">
                    <circle cx="40" cy="40" r="40" />
                </svg>
            </div>
            <div class="absolute bottom-0 left-0 right-0">
                <svg class="w-full text-slate-50" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" fill="currentColor" opacity=".25"></path>
                    <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" fill="currentColor" opacity=".5"></path>
                </svg>
            </div>
        </div>
        <div class="container mx-auto px-4 py-16 relative">
            <h1 class="text-4xl md:text-5xl font-bold mb-2 animate-fade-in-up">Semua Menu Risol</h1>
            <p class="text-xl opacity-90 animate-fade-in-up">Temukan menu favorit Anda dari berbagai kategori rasa</p>
        </div>
    </div>

    <!-- Events Listing -->
    <div class="container mx-auto px-4 py-12">
        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 mb-10 hover-lift">
            <h2 class="text-2xl font-bold text-gradient mb-6">Filter Menu</h2>
            <form action="{{ route('events') }}" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                    <select name="category" id="category" class="w-full rounded-lg border-slate-200 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50 transition-all">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-slate-700 mb-2">Dapur Utama</label>
                    <select name="location" id="location" class="w-full rounded-lg border-slate-200 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50 transition-all">
                        <option value="">Semua Dapur</option>
                        @foreach($locations as $location)
                        <option value="{{ $location->location }}" {{ request('location') == $location->location ? 'selected' : '' }}>{{ $location->location }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Rilis</label>
                    <select name="date" id="date" class="w-full rounded-lg border-slate-200 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50 transition-all">
                        <option value="">Semua Tanggal</option>
                        <option value="today" {{ request('date') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="week" {{ request('date') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="month" {{ request('date') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="next-month" {{ request('date') == 'next-month' ? 'selected' : '' }}>Bulan Depan</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full btn-gradient text-white px-6 py-3 rounded-lg hover:shadow-lg transition-all flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd" />
                        </svg>
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Results -->
        <div>
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gradient">{{ $events->total() }} Pilihan Risol Ditemukan</h2>
                <div class="text-sm text-slate-600 bg-white rounded-full px-4 py-2 shadow-md">
                    Halaman {{ $events->currentPage() }} dari {{ $events->lastPage() }}
                </div>
            </div>

            <!-- Quick Category Filters -->
            <div class="flex flex-wrap gap-3 mb-8">
                <a href="{{ route('events') }}" class="px-4 py-2 {{ !request('category') ? 'bg-gradient-primary text-white' : 'bg-white text-primary-600' }} rounded-full text-sm font-medium hover:shadow-lg transition-all">
                    Semua
                </a>
                @foreach($categories->take(7) as $category)
                <a href="{{ route('events', ['category' => $category->slug]) }}" class="px-4 py-2 {{ request('category') == $category->slug ? 'bg-gradient-primary text-white' : 'bg-white text-primary-600' }} rounded-full text-sm font-medium hover:bg-primary-50 transition-all shadow-sm">
                    {{ $category->name }}
                </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @if($events->count() > 0)
                    @foreach($events as $event)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-xl hover-lift transition-all duration-300">
                        <div class="relative">
                            @php
                                // Cek jika poster_path ada
                                if ($event->poster_path) {
                                     $imagePath = $event->poster_path;
                                    \Illuminate\Support\Facades\Log::info('Event poster display attempt: ' . $imagePath);
                                } else {
                                    $imagePath = 'images/default-event.jpg';
                                }
                            @endphp
                            <img src="{{ asset($imagePath) }}" 
                                alt="{{ $event->title }}" class="w-full h-52 object-cover"
                                onerror="this.onerror=null; this.src='{{ asset('images/default-event.jpg') }}'; console.log('Image failed to load, using default')">
                            <div class="absolute top-0 left-0 mt-4 ml-4">
                                <span class="px-3 py-1 bg-gradient-primary text-white text-xs font-bold rounded-full shadow-lg">
                                    @php
                                        $categoryName = 'Uncategorized';
                                        if ($event->category_id) {
                                            $category = App\Models\Category::find($event->category_id);
                                            if ($category) {
                                                $categoryName = $category->name;
                                            }
                                        }
                                        echo $categoryName;
                                    @endphp
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary-600 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-slate-600 text-sm">{{ $event->date->format('d M Y') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('events.show', $event->slug) }}" class="block">
                                <h3 class="text-xl font-bold text-slate-800 mb-2 hover:text-primary-600 transition">{{ $event->title }}</h3>
                            </a>
                            <p class="text-slate-600 text-sm mb-2 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary-600 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                </svg>
                                {{ $event->location }}
                            </p>
                            <p class="text-slate-600 text-sm mb-4">{{ \Illuminate\Support\Str::limit($event->description, 80) }}</p>
                            <div class="flex justify-between items-center mt-4">
                                <span class="font-bold text-gradient text-lg">Rp {{ number_format($event->ticket_price, 0, ',', '.') }}</span>
                                <a href="{{ route('events.show', $event->slug) }}" class="px-4 py-2 bg-slate-100 text-primary-600 rounded-lg font-medium hover:bg-primary-50 transition-colors">Detail</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-span-4 text-center py-12">
                        <div class="bg-white p-8 rounded-2xl shadow-md mx-auto max-w-lg">
                            <div class="h-20 w-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Tidak ada menu risol ditemukan</h3>
                            <p class="text-gray-500 mb-6">Coba ubah filter pencarian Anda untuk menemukan menu risol yang sesuai.</p>
                            <a href="{{ route('events') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-primary text-white font-medium rounded-full transition-all hover:shadow-lg">
                                Lihat Semua Menu Risol
                            </a>
                        </div>
                    </div>
                @endif
                </div>

                <!-- Pagination -->
            <div class="mt-12">
                {{ $events->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 