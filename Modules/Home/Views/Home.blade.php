@extends('Master::Master')

@section('title', $home['setting']['home_meta_title'] ?? $master['site']['name'] . ' - ' . $master['site']['description'])

@section('description', $home['setting']['home_meta_desc'] ?? $master['site']['description'])

@section('keywords', $home['setting']['home_meta_key'] ?? $master['site']['keywords'])

@section('robots', 'index, follow')

@section('canonical', route('home'))

@section('og_type', 'website')
@section('og_title', $home['setting']['home_meta_title'] ?? $master['site']['name'])
@section('og_description', $home['setting']['home_meta_desc'] ?? $master['site']['description'])
@section('og_image', asset($master['site']['logo'] ?: 'uploads/demo.png'))
@section('og_url', route('home'))

@section('twitter_title', $home['setting']['home_meta_title'] ?? $master['site']['name'])
@section('twitter_description', $home['setting']['home_meta_desc'] ?? $master['site']['description'])
@section('twitter_image', asset($master['site']['logo'] ?: 'uploads/demo.png'))

@push('structured_data')
    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "{{ $master['site']['name'] }}",
    "url": "{{ route('home') }}",
    "description": "{{ $master['site']['description'] }}",
    "potentialAction": {
        "@type": "SearchAction",
        "target": "{{ route('news') }}?search={search_term_string}",
        "query-input": "required name=search_term_string"
    },
    "publisher": {
        "@type": "NewsMediaOrganization",
        "name": "{{ $master['site']['name'] }}",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ asset($master['site']['logo'] ?: 'images/logo.png') }}"
        }
    }
}
</script>
@endpush

@section('css')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <script src="{{ asset('js/home.js') }}"></script>
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 py-6">
        <!-- Banner Section -->
        <section class="mb-10">
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Featured Slider (Left) -->
                <div class="lg:w-2/3">
                    <div class="slider-container h-[400px] md:h-[500px] rounded-xl overflow-hidden shadow-lg relative">
                        <div class="slider h-full">
                            @foreach ($home['featured_slider'] as $index => $slide)
                                <!-- Slide {{ $index + 1 }} -->
                                <div class="slide group relative h-full {{ $index === 0 ? 'active' : '' }}">
                                    <a href="{{ route('news.detail', [$slide->category->friendly_link ?? 'tin-tuc', $slide->friendly_link]) }}">
                                        <img src="{{ $slide->picture ? route('uploads', $slide->picture) : asset('uploads/demo.png') }}" alt="{{ $slide->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                    </a>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                                    <div class="absolute bottom-0 left-0 p-6 text-white">
                                        <div class="flex items-center text-xs mb-2">
                                            @if ($slide->category)
                                                <a href="{{ route('news.category', $slide->category->friendly_link) }}" class="bg-primary-500 text-white px-2 py-1 rounded-full">{{ $slide->category->title }}</a>
                                            @endif
                                            <span class="mx-2">•</span>
                                            <span>{{ $slide->created_at->diffForHumans() }}</span>
                                        </div>
                                        <h2 class="text-2xl line-clamp-2 md:text-3xl font-bold mb-2 group-hover:text-primary-500 transition-colors duration-300">
                                            <a href="{{ route('news.detail', [$slide->category->friendly_link ?? 'tin-tuc', $slide->friendly_link]) }}" class="inline">{{ $slide->title }}</a>
                                        </h2>
                                        <p class="text-gray-200 mb-4 line-clamp-2 md:line-clamp-3">{{ Str::limit($slide->short ?? strip_tags($slide->content), 200) }}</p>
                                        <a href="{{ route('news.detail', [$slide->category->friendly_link ?? 'tin-tuc', $slide->friendly_link]) }}" class="inline-block px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition">Đọc tiếp</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Slider Controls -->
                        <button class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 text-white flex items-center justify-center hover:bg-black/50 transition" id="prevSlide">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 text-white flex items-center justify-center hover:bg-black/50 transition" id="nextSlide">
                            <i class="fas fa-chevron-right"></i>
                        </button>

                        <!-- Slider Indicators -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
                            @foreach ($home['featured_slider'] as $index => $slide)
                                <button class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white/70' : 'bg-white/40' }} slider-indicator" data-slide="{{ $index }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Featured News (Right) -->
                <div class="lg:w-1/3 flex flex-col gap-6">
                    @foreach ($home['featured_sidebar'] as $featured)
                        <!-- Featured News {{ $loop->iteration }} -->
                        <div class="article-card relative group h-[240px] rounded-xl overflow-hidden shadow-md">
                            <a href="{{ route('news.detail', [$featured->category->friendly_link ?? 'tin-tuc', $featured->friendly_link]) }}">
                                <img src="{{ $featured->picture ? route('uploads', $featured->picture) : asset('uploads/demo.png') }}" alt="{{ $featured->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </a>
                            <a href="{{ route('news.detail', [$featured->category->friendly_link ?? 'tin-tuc', $featured->friendly_link]) }}" class="block absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></a>
                            <div class="absolute bottom-0 left-0 p-4 text-white">
                                <div class="flex items-center text-xs mb-1">
                                    @if ($featured->category)
                                        <a href="{{ route('news.category', $featured->category->friendly_link) }}" class="bg-primary-500 text-white px-2 py-1 rounded-full">{{ $featured->category->title }}</a>
                                    @endif
                                    <span class="mx-2">•</span>
                                    <span>{{ $featured->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-lg line-clamp-2 font-bold mb-1 group-hover:text-primary-500 transition-colors duration-300">
                                    <a class="inline" href="{{ route('news.detail', [$featured->category->friendly_link ?? 'tin-tuc', $featured->friendly_link]) }}">{{ Str::limit($featured->title, 80) }}</a>
                                </h3>
                                <a href="{{ route('news.detail', [$featured->category->friendly_link ?? 'tin-tuc', $featured->friendly_link]) }}" class="text-primary-300 text-sm hover:underline">Đọc tiếp</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Main Content -->
            <div class="lg:w-2/3">
                <!-- Latest News Section - COMPACT LIST VIEW -->
                <section class="mb-10">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-900 section-title">Tin mới cập nhật</h2>
                        <a href="{{ route('news') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium flex items-center">
                            Xem tất cả <i class="fas fa-chevron-right ml-1 text-xs"></i>
                        </a>
                    </div>

                    <div class="space-y-3">
                        @forelse($home['latest_news'] as $article)
                            <!-- News Item {{ $loop->iteration }} -->
                            <article class="article-card bg-white rounded-lg shadow-sm overflow-hidden">
                                <div class="flex flex-col md:flex-row">
                                    <div class="md:w-1/4 lg:w-1/5">
                                        <div class="relative h-32 md:h-full">
                                            <a href="{{ route('news.detail', [$article->category->friendly_link ?? 'tin-tuc', $article->friendly_link]) }}">
                                                <img src="{{ $article->picture ? route('uploads', $article->picture) : asset('uploads/demo.png') }}" alt="{{ $article->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                            </a>
                                            <a href="{{ route('news.category', $article->category->friendly_link) }}" class="absolute top-2 left-2">
                                                @if ($article->category)
                                                    <span class="bg-primary-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $article->category->title }}</span>
                                                @endif
                                            </a>
                                        </div>
                                    </div>
                                    <div class="p-3 md:w-3/4 lg:w-4/5">
                                        <h3 class="text-base line-clamp-2 font-bold text-gray-900 mb-1 hover:text-primary-600">
                                            <a class="inline" href="{{ route('news.detail', [$article->category->friendly_link ?? 'tin-tuc', $article->friendly_link]) }}">{{ $article->title }}</a>
                                        </h3>
                                        <p class="text-gray-600 text-sm mb-2 line-clamp-2">{{ Str::limit($article->short ?? strip_tags($article->content), 120) }}</p>
                                        <div class="flex justify-between items-center text-xs text-gray-500">
                                            <span>{{ Carbon\Carbon::parse($article->created_at)->diffForHumans() }}</span>
                                            <span>{{ ceil(str_word_count(strip_tags($article->content ?? '')) / 200) }} phút đọc</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <p>Chưa có tin tức nào.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- Featured Videos Section -->
                {{-- @if ($home['featured_videos']->isNotEmpty())
                    <section class="mb-10">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 section-title">Video nổi bật</h2>
                            <a href="#" class="text-primary-600 hover:text-primary-700 text-sm font-medium flex items-center">
                                Xem tất cả <i class="fas fa-chevron-right ml-1 text-xs"></i>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach ($home['featured_videos'] as $video)
                                <!-- Video {{ $loop->iteration }} -->
                                <div class="article-card bg-white rounded-lg shadow-sm overflow-hidden">
                                    <div class="relative h-48">
                                        <img src="{{ asset($video->thumbnail ?? 'uploads/demo.png') }}" alt="{{ $video->title }}" class="w-full h-full object-cover">
                                        <a href="{{ $video->youtube_url }}" target="_blank" class="play-button">
                                            <i class="fas fa-play"></i>
                                        </a>
                                        @if ($video->duration)
                                            <div class="absolute bottom-2 right-2 bg-black/70 text-white text-xs px-2 py-1 rounded">
                                                {{ $video->duration }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-base font-bold text-gray-900 mb-2 hover:text-primary-600">
                                            <a href="{{ $video->youtube_url }}" target="_blank">{{ $video->title }}</a>
                                        </h3>
                                        <div class="flex justify-between items-center text-xs text-gray-500">
                                            <span>{{ $video->created_at->format('d/m/Y') }}</span>
                                            <span>{{ number_format($video->view_count ?? 0) }} lượt xem</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif --}}

                <!-- Technology News Section -->
                @if ($home['tech_main'] || $home['tech_list']->isNotEmpty())
                    <section class="mb-10">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 section-title">Công nghệ</h2>
                            @if ($home['tech_category'])
                                <a href="{{ route('news.category', $home['tech_category']->friendly_link) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium flex items-center">
                                    Xem tất cả <i class="fas fa-chevron-right ml-1 text-xs"></i>
                                </a>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            @if ($home['tech_main'])
                                <!-- Main Technology News -->
                                <article class="article-card bg-white rounded-lg shadow-sm overflow-hidden">
                                    <div class="flex flex-col md:flex-row">
                                        <div class="md:w-2/5">
                                            <a href="{{ route('news.detail', [$home['tech_main']->category->friendly_link ?? 'tin-tuc', $home['tech_main']->friendly_link]) }}">
                                                <img src="{{ $home['tech_main']->picture ? route('uploads', $home['tech_main']->picture) : asset('uploads/demo.png') }}" alt="{{ $home['tech_main']->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                            </a>
                                        </div>
                                        <div class="p-4 md:p-6 md:w-3/5">
                                            <div class="flex items-center text-xs text-gray-500 mb-2">
                                                @if ($home['tech_main']->category)
                                                    <a href="{{ route('news.category', $home['tech_main']->category->friendly_link) }}" class="bg-primary-100 text-primary-800 px-2 py-1 rounded-full font-medium">{{ $home['tech_main']->category->title }}</a>
                                                @endif
                                                <span class="mx-2">•</span>
                                                <span>{{ $home['tech_main']->created_at->diffForHumans() }}</span>
                                                <span class="mx-2">•</span>
                                                <span>{{ ceil(str_word_count(strip_tags($home['tech_main']->content ?? '')) / 200) }} phút đọc</span>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-900 mb-2 hover:text-primary-600">
                                                <a href="{{ route('news.detail', [$home['tech_main']->category->friendly_link ?? 'tin-tuc', $home['tech_main']->friendly_link]) }}">{{ $home['tech_main']->title }}</a>
                                            </h3>
                                            <p class="text-gray-600 mb-4">{{ Str::limit($home['tech_main']->short ?? strip_tags($home['tech_main']->content), 300) }}</p>
                                            <a href="{{ route('news.detail', [$home['tech_main']->category->friendly_link ?? 'tin-tuc', $home['tech_main']->friendly_link]) }}" class="text-primary-600 font-medium hover:text-primary-700">Đọc tiếp</a>
                                        </div>
                                    </div>
                                </article>
                            @endif

                            @if ($home['tech_list']->isNotEmpty())
                                <!-- Technology News List -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    @foreach ($home['tech_list'] as $techNews)
                                        <!-- Tech News {{ $loop->iteration }} -->
                                        <article class="article-card bg-white rounded-lg shadow-sm overflow-hidden">
                                            <div class="p-4">
                                                <h3 class="text-base font-bold text-gray-900 mb-2 hover:text-primary-600">
                                                    <a href="{{ route('news.detail', [$techNews->category->friendly_link ?? 'tin-tuc', $techNews->friendly_link]) }}">{{ $techNews->title }}</a>
                                                </h3>
                                                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($techNews->short ?? strip_tags($techNews->content), 100) }}</p>
                                                <div class="flex justify-between items-center text-xs text-gray-500">
                                                    <span>{{ $techNews->created_at->diffForHumans() }}</span>
                                                    <span>{{ ceil(str_word_count(strip_tags($techNews->content ?? '')) / 200) }} phút đọc</span>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                <!-- Sports News Section -->
                @if ($home['sports_main']->isNotEmpty() || $home['sports_list']->isNotEmpty())
                    <section class="mb-10">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 section-title">Thể thao</h2>
                            @if ($home['sports_category'])
                                <a href="{{ route('news.category', $home['sports_category']->friendly_link) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium flex items-center">
                                    Xem tất cả <i class="fas fa-chevron-right ml-1 text-xs"></i>
                                </a>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($home['sports_main'] as $sportsNews)
                                <!-- Sports News {{ $loop->iteration }} -->
                                <article class="article-card bg-white rounded-lg shadow-sm overflow-hidden">
                                    <div class="flex flex-col h-full">
                                        <div class="relative h-48">
                                            <a href="{{ route('news.detail', [$sportsNews->category->friendly_link ?? 'tin-tuc', $sportsNews->friendly_link]) }}">
                                                <img src="{{ $sportsNews->picture ? route('uploads', $sportsNews->picture) : asset('uploads/demo.png') }}" alt="{{ $sportsNews->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                            </a>
                                        </div>
                                        <div class="p-4 flex-grow">
                                            <h3 class="text-lg font-bold text-gray-900 mb-2 hover:text-primary-600">
                                                <a href="{{ route('news.detail', [$sportsNews->category->friendly_link ?? 'tin-tuc', $sportsNews->friendly_link]) }}">{{ $sportsNews->title }}</a>
                                            </h3>
                                            <p class="text-gray-600 text-sm mb-3">{{ Str::limit($sportsNews->short ?? strip_tags($sportsNews->content), 100) }}</p>
                                            <div class="flex justify-between items-center text-xs text-gray-500 mt-auto">
                                                <span>{{ $sportsNews->created_at->diffForHumans() }}</span>
                                                <span>{{ ceil(str_word_count(strip_tags($sportsNews->content ?? '')) / 200) }} phút đọc</span>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach

                            @if ($home['sports_list']->isNotEmpty())
                                <!-- Sports News List -->
                                <div class="md:col-span-2">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        @foreach ($home['sports_list'] as $sportsList)
                                            <!-- Sports News {{ $loop->iteration + $home['sports_main']->count() }} -->
                                            <article class="article-card bg-white rounded-lg shadow-sm overflow-hidden">
                                                <div class="p-4">
                                                    <h3 class="text-base font-bold text-gray-900 mb-2 hover:text-primary-600">
                                                        <a href="{{ route('news.detail', [$sportsList->category->friendly_link ?? 'tin-tuc', $sportsList->friendly_link]) }}">{{ $sportsList->title }}</a>
                                                    </h3>
                                                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($sportsList->short ?? strip_tags($sportsList->content), 100) }}</p>
                                                    <div class="flex justify-between items-center text-xs text-gray-500">
                                                        <span>{{ $sportsList->created_at->diffForHumans() }}</span>
                                                        <span>{{ ceil(str_word_count(strip_tags($sportsList->content ?? '')) / 200) }} phút đọc</span>
                                                    </div>
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            </div>

            <!-- Right Column - Sidebar -->
            <div class="lg:w-1/3">
                <!-- Popular News -->
                @if ($home['popular_news']->isNotEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 section-title">Tin phổ biến</h3>
                        <div class="space-y-4">
                            @foreach ($home['popular_news'] as $popular)
                                <!-- Popular News {{ $loop->iteration }} -->
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('news.detail', [$popular->category->friendly_link ?? 'tin-tuc', $popular->friendly_link]) }}">
                                            <img src="{{ $popular->picture ? route('uploads', $popular->picture) : asset('uploads/demo.png') }}" alt="{{ $popular->title }}" class="w-16 h-16 object-cover rounded hover:scale-105 transition-transform duration-300">
                                        </a>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-sm hover:text-primary-600">
                                            <a href="{{ route('news.detail', [$popular->category->friendly_link ?? 'tin-tuc', $popular->friendly_link]) }}">{{ Str::limit($popular->title, 80) }}</a>
                                        </h4>
                                        <span class="text-xs text-gray-500">{{ $popular->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Weather Widget -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 section-title">Thời tiết</h3>

                    <!-- Current Weather Display -->
                    <div class="flex items-center justify-between mb-4" id="current-weather">
                        <div>
                            <h4 class="font-medium weather-city-name">Đang tải...</h4>
                            <p class="text-gray-500 text-sm">{{ now()->format('l, d/m/Y') }}</p>
                        </div>
                        <div class="text-right">
                            <div class="flex items-center">
                                <i class="fas fa-spinner fa-spin text-gray-400 text-2xl mr-2 weather-icon"></i>
                                <span class="text-2xl font-bold weather-temperature">--°C</span>
                            </div>
                            <p class="text-gray-500 text-sm weather-description">Đang tải...</p>
                        </div>
                    </div>

                    <!-- Weather Details -->
                    <div class="grid grid-cols-2 gap-4 mb-4 p-3 bg-gray-50 rounded-lg" id="weather-details">
                        <div class="text-center">
                            <p class="text-xs text-gray-500">Tốc độ gió</p>
                            <p class="font-medium weather-wind">-- km/h</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500">Thời gian</p>
                            <p class="font-medium weather-time">--</p>
                        </div>
                    </div>

                    <!-- City Selector -->
                    <div class="mt-4">
                        <select id="weather-city-selector" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Chọn thành phố...</option>
                            <optgroup label="Thành phố trực thuộc TW">
                                <option value="hanoi">Hà Nội</option>
                                <option value="hochiminh">TP. Hồ Chí Minh</option>
                                <option value="danang">Đà Nẵng</option>
                                <option value="haiphong">Hải Phòng</option>
                                <option value="cantho">Cần Thơ</option>
                            </optgroup>
                            <optgroup label="Các tỉnh thành khác">
                                <option value="nhatrang">Nha Trang</option>
                                <option value="hue">Huế</option>
                                <option value="vungtau">Vũng Tàu</option>
                                <option value="dalat">Đà Lạt</option>
                                <option value="angiang">An Giang</option>
                                <option value="bacgiang">Bắc Giang</option>
                                <option value="backan">Bắc Kạn</option>
                                <option value="baclieu">Bạc Liêu</option>
                                <option value="bacninh">Bắc Ninh</option>
                                <option value="bentre">Bến Tre</option>
                                <option value="binhdinh">Bình Định</option>
                                <option value="binhduong">Bình Dương</option>
                                <option value="binhphuoc">Bình Phước</option>
                                <option value="binhthuan">Bình Thuận</option>
                                <option value="camau">Cà Mau</option>
                                <option value="caobang">Cao Bằng</option>
                                <option value="daklak">Đắk Lắk</option>
                                <option value="daknong">Đắk Nông</option>
                                <option value="dienbien">Điện Biên</option>
                                <option value="dongnai">Đồng Nai</option>
                                <option value="dongthap">Đồng Tháp</option>
                                <option value="gialai">Gia Lai</option>
                                <option value="hagiang">Hà Giang</option>
                                <option value="haiduong">Hải Dương</option>
                                <option value="hanam">Hà Nam</option>
                                <option value="hatinh">Hà Tĩnh</option>
                                <option value="haugiang">Hậu Giang</option>
                                <option value="hoabinh">Hòa Bình</option>
                                <option value="hungyen">Hưng Yên</option>
                                <option value="khanhhoa">Khánh Hòa</option>
                                <option value="kiengiang">Kiên Giang</option>
                                <option value="kontum">Kon Tum</option>
                                <option value="laichau">Lai Châu</option>
                                <option value="lamdong">Lâm Đồng</option>
                                <option value="langson">Lạng Sơn</option>
                                <option value="laocai">Lào Cai</option>
                                <option value="namdinh">Nam Định</option>
                                <option value="nghean">Nghệ An</option>
                                <option value="ninhbinh">Ninh Bình</option>
                                <option value="ninhthuan">Ninh Thuận</option>
                                <option value="phutho">Phú Thọ</option>
                                <option value="phuyen">Phú Yên</option>
                                <option value="quangbinh">Quảng Bình</option>
                                <option value="quangnam">Quảng Nam</option>
                                <option value="quangngai">Quảng Ngãi</option>
                                <option value="quangninh">Quảng Ninh</option>
                                <option value="quangtri">Quảng Trị</option>
                                <option value="soctrang">Sóc Trăng</option>
                                <option value="sonla">Sơn La</option>
                                <option value="tayninh">Tây Ninh</option>
                                <option value="thaibinh">Thái Bình</option>
                                <option value="thainguyen">Thái Nguyên</option>
                                <option value="thanhhoa">Thanh Hóa</option>
                                <option value="thuathienhue">Thừa Thiên - Huế</option>
                                <option value="tiengiang">Tiền Giang</option>
                                <option value="travinh">Trà Vinh</option>
                                <option value="tuyenquang">Tuyên Quang</option>
                                <option value="vinhlong">Vĩnh Long</option>
                                <option value="vinhphuc">Vĩnh Phúc</option>
                                <option value="yenbai">Yên Bái</option>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Refresh Button -->
                    <div class="mt-3">
                        <button id="weather-refresh-btn" class="w-full text-center text-sm text-primary-600 hover:text-primary-700 transition-colors py-2">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Làm mới thời tiết
                        </button>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="bg-primary-50 rounded-lg shadow-sm p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 section-title">Đăng ký nhận tin</h3>
                    <p class="text-gray-600 mb-4">Nhận tin tức mới nhất mỗi ngày qua email của bạn</p>

                    <!-- Thông báo kết quả -->
                    <div id="newsletter-result" class="hidden mb-4 p-3 rounded-lg"></div>

                    <form id="newsletter-form">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="fullname" id="fullname" placeholder="Họ và tên" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 mb-3" minlength="2" maxlength="100">
                            <input type="email" name="email" id="email" placeholder="Email của bạn" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" maxlength="255">
                        </div>
                        <button type="submit" id="newsletter-submit" class="w-full bg-primary-600 text-white py-2 rounded-lg hover:bg-primary-700 transition disabled:opacity-60 disabled:cursor-not-allowed">
                            <span class="submit-text">Đăng ký</span>
                            <span class="loading-text hidden">Đang xử lý...</span>
                        </button>
                    </form>
                </div>

                <!-- Advertisement -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6 text-center">
                    <p class="text-sm text-gray-500 mb-2">Quảng cáo</p>
                    <div class="bg-gray-200 rounded-lg p-4 flex items-center justify-center h-60">
                        <img src="https://placehold.co/300x250/0ea5e9/FFFFFF?text=Advertisement" alt="Advertisement" class="max-w-full max-h-full">
                    </div>
                </div>

                <!-- Tags -->
                @if ($home['trending_tags']->isNotEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 section-title">Chủ đề nổi bật</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($home['trending_tags'] as $tag)
                                <a href="{{ route('news', ['tag' => $tag->slug]) }}" class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm hover:bg-primary-100 hover:text-primary-800 transition">
                                    {{ $tag->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script>
        // Slider functionality
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const indicators = document.querySelectorAll('.slider-indicator');
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');
            let currentSlide = 0;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('bg-white/70', i === index);
                    indicator.classList.toggle('bg-white/40', i !== index);
                });
                currentSlide = index;
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function prevSlide() {
                currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                showSlide(currentSlide);
            }

            // Event listeners
            nextBtn?.addEventListener('click', nextSlide);
            prevBtn?.addEventListener('click', prevSlide);

            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => showSlide(index));
            });

            // Auto slide
            setInterval(nextSlide, 5000);

            // CSS for slide transitions
            const style = document.createElement('style');
            style.textContent = `
                .slide {
                    display: none;
                }
                .slide.active {
                    display: block;
                }
                .play-button {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    width: 60px;
                    height: 60px;
                    background: rgba(0, 0, 0, 0.7);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    color: white;
                    font-size: 20px;
                }
                .play-button:hover {
                    background: rgba(0, 0, 0, 0.9);
                    transform: translate(-50%, -50%) scale(1.1);
                }
                .line-clamp-2 {
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }
                .line-clamp-3 {
                    display: -webkit-box;
                    -webkit-line-clamp: 3;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }
            `;
            document.head.appendChild(style);

            // Weather Widget Integration
            initializeWeatherWidget();
        });

        // Weather Widget Functions
        function initializeWeatherWidget() {
            // Chờ cho OpenMeteoWeatherWidget sẵn sàng
            if (typeof window.openMeteoWeather === 'undefined') {
                setTimeout(initializeWeatherWidget, 500);
                return;
            }

            console.log('🌤️ Khởi tạo Weather Widget trong Home page...');

            // Custom update function cho Home page
            const originalUpdate = window.openMeteoWeather.updateWeatherDisplay;
            window.openMeteoWeather.updateWeatherDisplay = function(data, cityName) {
                // Gọi function gốc để cập nhật header
                originalUpdate.call(this, data, cityName);

                // Cập nhật Home page widget
                updateHomeWeatherWidget(data, cityName);
            };

            // Event listeners cho Home page
            $('#weather-city-selector').on('change', function() {
                const cityKey = $(this).val();
                if (cityKey) {
                    console.log('🏠 Thay đổi thành phố tại Home:', cityKey);
                    window.openMeteoWeather.changeLocation(cityKey);
                }
            });

            $('#weather-refresh-btn').on('click', function() {
                console.log('🏠 Làm mới thời tiết tại Home...');
                window.openMeteoWeather.refresh();
            });

            // Kiểm tra cache và hiển thị
            const cachedData = localStorage.getItem('openMeteoWeatherCache');
            if (cachedData) {
                const data = JSON.parse(cachedData);
                if (Date.now() - data.timestamp < 60 * 60 * 1000) { // Cache dưới 1 giờ
                    updateHomeWeatherFromCache(data);
                }
            }
        }

        function updateHomeWeatherWidget(apiData, cityName) {
            const weather = apiData.current_weather;
            const temperature = Math.round(weather.temperature);
            const windSpeed = Math.round(weather.windspeed);
            const isDay = weather.is_day === 1;
            const weatherCode = weather.weathercode;

            // Lấy icon và description từ widget chính
            const iconClass = window.openMeteoWeather.getWeatherIcon(weatherCode, isDay);
            const weatherDescription = window.openMeteoWeather.getWeatherDescription(weatherCode);

            // Cập nhật UI
            $('.weather-city-name').text(cityName);
            $('.weather-icon').removeClass('fa-spinner fa-spin text-gray-400').addClass(iconClass.replace('fas ', '')).addClass('text-yellow-500');
            $('.weather-temperature').text(`${temperature}°C`);
            $('.weather-description').text(weatherDescription);
            $('.weather-wind').text(`${windSpeed} km/h`);
            $('.weather-time').text(isDay ? 'Ban ngày' : 'Ban đêm');

            // Cập nhật selected option
            const cityKeys = {
                'Hà Nội': 'hanoi',
                'TP.HCM': 'hochiminh',
                'Đà Nẵng': 'danang',
                'Hải Phòng': 'haiphong',
                'Cần Thơ': 'cantho',
                'Nha Trang': 'nhatrang',
                'Huế': 'hue',
                'Vũng Tàu': 'vungtau',
                'Đà Lạt': 'dalat'
            };

            const cityKey = cityKeys[cityName] || Object.keys(window.openMeteoWeather.vietnamCities).find(key =>
                window.openMeteoWeather.vietnamCities[key].name === cityName
            );

            if (cityKey) {
                $('#weather-city-selector').val(cityKey);
            }

            console.log('🏠 ✅ Đã cập nhật Weather Widget tại Home:', {
                city: cityName,
                temperature: temperature,
                description: weatherDescription,
                windSpeed: windSpeed
            });
        }

        function updateHomeWeatherFromCache(cacheData) {
            console.log('🏠 📦 Sử dụng cache cho Weather Widget:', cacheData);

            $('.weather-city-name').text(cacheData.city);
            $('.weather-icon').removeClass('fa-spinner fa-spin text-gray-400').addClass(cacheData.iconClass.replace('fas ', '')).addClass('text-yellow-500');
            $('.weather-temperature').text(`${cacheData.temperature}°C`);
            $('.weather-description').text(cacheData.description);
            $('.weather-wind').text(`${cacheData.windSpeed} km/h`);
            $('.weather-time').text(cacheData.isDay ? 'Ban ngày' : 'Ban đêm');
        }

        // Newsletter Subscription Handler
        document.getElementById('newsletter-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('newsletter-submit');
            const submitText = submitBtn.querySelector('.submit-text');
            const loadingText = submitBtn.querySelector('.loading-text');
            const resultDiv = document.getElementById('newsletter-result');

            // Get form data
            const formData = new FormData(form);

            // Validate client-side
            const fullname = formData.get('fullname').trim();
            const email = formData.get('email').trim();

            if (!fullname || fullname.length < 2) {
                showNewsletterResult('error', 'Vui lòng nhập họ và tên (ít nhất 2 ký tự)!');
                return;
            }

            if (!email || !validateEmail(email)) {
                showNewsletterResult('error', 'Vui lòng nhập địa chỉ email hợp lệ!');
                return;
            }

            // Disable submit button and show loading
            submitBtn.disabled = true;
            submitText.classList.add('hidden');
            loadingText.classList.remove('hidden');

            // Send AJAX request
            fetch('{{ route('newsletter.subscribe') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNewsletterResult('success', data.message);
                        form.reset(); // Clear form
                    } else {
                        // Handle validation errors
                        if (data.errors) {
                            const errorMessages = Object.values(data.errors).flat().join(' ');
                            showNewsletterResult('error', errorMessages);
                        } else {
                            showNewsletterResult('error', data.message);
                        }
                    }
                })
                .catch(error => {
                    console.error('Newsletter subscription error:', error);
                    showNewsletterResult('error', 'Có lỗi xảy ra khi đăng ký. Vui lòng thử lại sau!');
                })
                .finally(() => {
                    // Re-enable submit button
                    submitBtn.disabled = false;
                    submitText.classList.remove('hidden');
                    loadingText.classList.add('hidden');
                });
        });

        function showNewsletterResult(type, message) {
            const resultDiv = document.getElementById('newsletter-result');

            // Remove existing classes
            resultDiv.classList.remove('hidden', 'bg-green-100', 'text-green-700', 'border-green-400', 'bg-red-100', 'text-red-700', 'border-red-400');

            // Add appropriate classes based on type
            if (type === 'success') {
                resultDiv.classList.add('bg-green-100', 'text-green-700', 'border', 'border-green-400');
            } else {
                resultDiv.classList.add('bg-red-100', 'text-red-700', 'border', 'border-red-400');
            }

            resultDiv.textContent = message;
            resultDiv.classList.remove('hidden');

            // Auto hide after 5 seconds
            setTimeout(() => {
                resultDiv.classList.add('hidden');
            }, 5000);
        }

        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
    </script>
@endsection
