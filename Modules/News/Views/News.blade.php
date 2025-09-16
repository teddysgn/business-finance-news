@extends('Master::Master')
@section('title')
    @if (isset($news['current_category']))
        {{ $news['current_category']->title }} - {{ $master['site']['name'] }}
    @else
        {{ $news['setting']['news_meta_title'] ?? 'Tin tức - ' . $master['site']['name'] }}
    @endif
@endsection
@section('description')
    @if (isset($news['current_category']))
        {{ $news['current_category']->short ?? 'Tin tức mới nhất về ' . $news['current_category']->title . ' tại ' . $master['site']['name'] }}
    @else
        {{ $news['setting']['news_meta_desc'] ?? 'Cập nhật những tin tức mới nhất và nổi bật nhất tại ' . $master['site']['name'] }}
    @endif
@endsection
@section('keywords')
    @if (isset($news['current_category']))
        {{ $news['current_category']->title }}, tin tức {{ strtolower($news['current_category']->title) }}, {{ $master['site']['keywords'] }}
    @else
        {{ $news['setting']['news_meta_key'] ?? $master['site']['keywords'] }}
    @endif
@endsection
@section('robots', 'index, follow')
@section('canonical')
    @if (isset($news['current_category']))
        {{ route('news.category', $news['current_category']->friendly_link) }}
    @else
        {{ route('news') }}
    @endif
@endsection
@section('og_type', 'website')
@section('og_title')
    @if (isset($news['current_category']))
        {{ $news['current_category']->title }} - {{ $master['site']['name'] }}
    @else
        {{ $news['setting']['news_meta_title'] ?? 'Tin tức - ' . $master['site']['name'] }}
    @endif
@endsection
@section('og_description')
    @if (isset($news['current_category']))
        {{ $news['current_category']->short ?? 'Tin tức mới nhất về ' . $news['current_category']->title . ' tại ' . $master['site']['name'] }}
    @else
        {{ $news['setting']['news_meta_desc'] ?? 'Cập nhật những tin tức mới nhất và nổi bật nhất tại ' . $master['site']['name'] }}
    @endif
@endsection
@section('og_image', asset($news['setting']['news_banner'] ?? ($master['site']['logo'] ?? 'uploads/demo.png')))
@section('og_url')
    @if (isset($news['current_category']))
        {{ route('news.category', $news['current_category']->friendly_link) }}
    @else
        {{ route('news') }}
    @endif
@endsection
@push('structured_data')
    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "@if(isset($news['current_category'])){{ $news['current_category']->title }}@else{{ $news['setting']['news_title'] ?? 'Tin tức' }}@endif",
    "description": "@if(isset($news['current_category'])){{ $news['current_category']->short ?? 'Tin tức mới nhất về ' . $news['current_category']->title }}@else{{ $news['setting']['news_description'] ?? 'Cập nhật những tin tức mới nhất và nổi bật nhất.' }}@endif",
    "url": "@if(isset($news['current_category'])){{ route('news.category', $news['current_category']->friendly_link) }}@else{{ route('news') }}@endif",
    "mainEntity": {
        "@type": "ItemList",
        "numberOfItems": {{ $news['latest_news']->count() ?? 0 }},
        "itemListElement": [
            @if(isset($news['latest_news']))
                @foreach($news['latest_news']->take(10) as $article)
                {
                    "@type": "NewsArticle",
                    "position": {{ $loop->iteration }},
                    "headline": "{{ $article->title }}",
                    "url": "{{ route('news.detail', [$article->category->friendly_link ?? 'tin-tuc', $article->friendly_link]) }}",
                    "datePublished": "{{ $article->created_at->toISOString() }}",
                    "image": "{{ $article->picture ? route('uploads', $article->picture) : asset('uploads/demo.png') }}",
                    "author": {
                        "@type": "Person",
                        "name": "{{ $article->admin_full_name ?? 'Admin' }}"
                    }
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            @endif
        ]
    },
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Trang chủ",
                "item": "{{ route('home') }}"
            },
            {
                "@type": "ListItem",
                "position": 2,
                "name": "@if(isset($news['current_category'])){{ $news['current_category']->title }}@else Tin tức @endif",
                "item": "@if(isset($news['current_category'])){{ route('news.category', $news['current_category']->friendly_link) }}@else{{ route('news') }}@endif"
            }
        ]
    }
}
</script>
@endpush
@section('content')
    <!-- Category Header -->
    <div class="bg-primary-600 text-white">
        <div class="container mx-auto px-4 py-8">
            @if (isset($news['current_category']))
                <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $news['current_category']->title }}</h1>
                <p class="text-primary-100 max-w-2xl">{{ $news['current_category']->short ?? 'Tin tức mới nhất về ' . $news['current_category']->title }}</p>
            @else
                <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $news['setting']['news_title'] ?? 'Tin tức' }}</h1>
                <p class="text-primary-100 max-w-2xl">{{ $news['setting']['news_description'] ?? 'Cập nhật những tin tức mới nhất và nổi bật nhất.' }}</p>
            @endif
        </div>
    </div>
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <!-- Filters Section -->
        <section class="mb-8">
            <div class="bg-white rounded-lg shadow-md p-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    {{-- <div>
                        <h2 class="text-lg font-semibold mb-2">Danh mục tin tức</h2>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('news') }}" class="bg-primary-600 text-white px-4 py-1.5 rounded-full text-sm font-medium {{ !request()->route('category_slug') ? 'bg-primary-800' : '' }}">Tất cả</a>
                            @foreach ($news['news_groups'] as $group)
                                @php
                                    $isCurrentCategory = isset($news['current_category']) && $news['current_category']->group_id == $group->group_id;
                                @endphp
                                <a href="{{ route('news.category', $group->friendly_link) }}" class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors {{ $isCurrentCategory ? 'bg-primary-100 text-primary-800' : 'bg-gray-100 hover:bg-gray-200 text-gray-800' }}">
                                    {{ $group->title }}
                                </a>
                            @endforeach
                        </div>
                    </div> --}}
                    <div class="flex items-center gap-2">
                        <label for="sort" class="text-sm font-medium text-gray-700">Sắp xếp:</label>
                        <select id="sort" class="bg-white border border-gray-200 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" onchange="window.location.href = updateUrlParameter(window.location.href, 'sort', this.value)">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Xem nhiều nhất</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Banner -->
        @if (isset($news['news_focus']) && $news['news_focus']->isNotEmpty())
            <section class="mb-12">
                @php $featuredNews = $news['news_focus']->first(); @endphp
                <div class="relative rounded-xl overflow-hidden shadow-lg hover-scale">
                    <img src="{{ $featuredNews->picture ? route('uploads', $featuredNews->picture) : asset('uploads/demo.png') }}" alt="{{ $featuredNews->title }}" class="w-full h-[400px] object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                        <span class="inline-block bg-primary-600 text-white px-3 py-1 text-xs font-semibold rounded-full mb-2">Nổi bật</span>
                        <a href="{{ route('news.detail', [$featuredNews->category->friendly_link ?? 'tin-tuc', $featuredNews->friendly_link]) }}" class="block">
                            <h3 class="text-2xl md:text-3xl font-bold text-white text-shadow mb-2 hover:text-primary-200 transition-colors">{{ $featuredNews->title }}</h3>
                        </a>
                        <p class="text-gray-200 mb-2">{{ Str::limit(strip_tags($featuredNews->short), 120) }}</p>
                        <div class="flex items-center text-gray-300 text-sm">
                            <span>{{ $featuredNews->category->title ?? 'Tin tức' }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $featuredNews->created_at->diffForHumans() }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ number_format($featuredNews->num_view) }} lượt xem</span>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Main Content Area -->
            <div class="lg:w-2/3">
                <!-- Top Stories -->
                @if (isset($news['news_focus']) && $news['news_focus']->count() > 1)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold mb-6 pb-2 border-b border-gray-200">Tin nổi bật</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($news['news_focus']->skip(1)->take(4) as $topStory)
                                <article class="bg-white rounded-lg overflow-hidden shadow-md hover-scale">
                                    <a href="{{ route('news.detail', [$topStory->category->friendly_link ?? 'tin-tuc', $topStory->friendly_link]) }}">
                                        <img src="{{ $topStory->picture ? route('uploads', $topStory->picture) : asset('uploads/demo.png') }}" alt="{{ $topStory->title }}" class="w-full h-48 object-cover">
                                    </a>
                                    <div class="p-4">
                                        @if ($topStory->category)
                                            <a href="{{ route('news.category', $topStory->category->friendly_link) }}">
                                                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 text-xs font-semibold rounded-md mb-2">{{ $topStory->category->title }}</span>
                                            </a>
                                        @endif
                                        @if ($topStory->tags && $topStory->tags != '' && $topStory->tags->isNotEmpty())
                                            @foreach ($topStory->tags->take(1) as $tag)
                                                <span class="inline-block px-2 py-1 text-xs font-semibold rounded-md mb-2" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">{{ $tag->title }}</span>
                                            @endforeach
                                        @endif
                                        <a href="{{ route('news.detail', [$topStory->category->friendly_link ?? 'tin-tuc', $topStory->friendly_link]) }}">
                                            <h3 class="text-lg font-semibold mb-2 hover:text-primary-600 transition-colors">{{ $topStory->title }}</h3>
                                        </a>
                                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit(strip_tags($topStory->short), 100) }}</p>
                                        <div class="flex items-center text-gray-500 text-xs">
                                            <span>{{ $topStory->created_at->diffForHumans() }}</span>
                                            <span class="mx-2">•</span>
                                            <span>{{ number_format($topStory->num_view) }} lượt xem</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- Latest Articles (List Format) -->
                <section class="mb-12">
                    <h2 class="text-2xl font-bold mb-6 pb-2 border-b border-gray-200">Tin tức mới nhất</h2>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <ul class="divide-y divide-gray-100">
                            @forelse($news['latest_news'] as $article)
                                <li class="p-4 hover:bg-gray-50 transition-colors">
                                    <article class="flex gap-4">
                                        <a href="{{ route('news.detail', [$article->category->friendly_link ?? 'tin-tuc', $article->friendly_link]) }}">
                                            <img src="{{ $article->picture ? route('uploads', $article->picture) : asset('uploads/demo.png') }}" alt="{{ $article->title }}" class="w-24 h-24 object-cover rounded-md hidden sm:block">
                                        </a>
                                        <div class="flex-1">
                                            @if ($article->category)
                                                <a href="{{ route('news.category', $article->category->friendly_link) }}">
                                                    <span class="inline-block bg-blue-100 text-blue-800 px-2 py-0.5 text-xs font-medium rounded mb-2">{{ $article->category->title }}</span>
                                                </a>
                                            @endif
                                            @if ($article->tags && $article->tags != '' && $article->tags->isNotEmpty())
                                                @foreach ($article->tags->take(1) as $tag)
                                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded mb-2 ml-1" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">{{ $tag->title }}</span>
                                                @endforeach
                                            @endif
                                            <a href="{{ route('news.detail', [$article->category->friendly_link ?? 'tin-tuc', $article->friendly_link]) }}">
                                                <h3 class="font-semibold mb-1 hover:text-primary-600 transition-colors">{{ $article->title }}</h3>
                                            </a>
                                            <p class="text-sm text-gray-600 mb-2 line-clamp-2">{{ Str::limit(strip_tags($article->short), 120) }}</p>
                                            <div class="flex items-center text-gray-500 text-xs">
                                                <span>{{ $article->created_at->diffForHumans() }}</span>
                                                <span class="mx-2">•</span>
                                                <span>{{ number_format($article->num_view) }} lượt xem</span>
                                            </div>
                                        </div>
                                    </article>
                                </li>
                            @empty
                                <li class="p-4 text-center text-gray-500">
                                    Không có tin tức nào.
                                </li>
                            @endforelse
                        </ul>
                        @if (isset($news['latest_news']) && $news['latest_news']->count() >= 10)
                            <div class="bg-gray-50 p-3 text-center">
                                <a href="{{ route('news') }}" class="text-primary-600 text-sm font-medium hover:text-primary-700">Xem thêm tin tức</a>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="lg:w-1/3">
                <div class="sticky top-24">
                    <!-- Trending Topics -->
                    @if (isset($news['trending_tags']) && $news['trending_tags'] != '' && $news['trending_tags']->isNotEmpty())
                        <section class="bg-white rounded-lg shadow-md p-6 mb-8">
                            <h3 class="text-lg font-bold mb-4 pb-2 border-b border-gray-200">Thẻ thịnh hành</h3>
                            <div class="space-y-3">
                                @foreach ($news['trending_tags'] as $index => $tag)
                                    <a href="{{ route('news', ['tag' => $tag->slug]) }}" class="block p-3 rounded-lg hover:bg-gray-50 transition-colors">
                                        <span class="text-xs font-medium text-primary-600">#{{ $index + 1 }} Trending</span>
                                        <h4 class="font-medium" style="color: {{ $tag->color }};">{{ $tag->title }}</h4>
                                        <span class="text-xs text-gray-500">{{ $tag->news_count }} bài viết</span>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <!-- Most Read -->
                    @if (isset($news['most_viewed']) && $news['most_viewed']->isNotEmpty())
                        <section class="bg-white rounded-lg shadow-md p-6 mb-8">
                            <h3 class="text-lg font-bold mb-4 pb-2 border-b border-gray-200">Đọc nhiều nhất</h3>
                            <div class="space-y-4">
                                @foreach ($news['most_viewed'] as $index => $article)
                                    <article class="flex gap-3">
                                        <span class="text-2xl font-bold text-primary-600">{{ sprintf('%02d', $index + 1) }}</span>
                                        <div>
                                            <a href="{{ route('news.detail', [$article->category->friendly_link ?? 'tin-tuc', $article->friendly_link]) }}">
                                                <h4 class="font-medium text-sm hover:text-primary-600 transition-colors">{{ Str::limit($article->title, 60) }}</h4>
                                            </a>
                                            <p class="text-gray-500 text-xs mt-1">{{ number_format($article->num_view) }} lượt đọc</p>
                                            @if ($article->category)
                                                <span class="text-xs text-primary-600">{{ $article->category->title }}</span>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>
            </aside>
        </div>
    </main>
@endsection

@section('js')
    <script>
        // Function to update URL parameters
        function updateUrlParameter(url, param, paramVal) {
            var newAdditionalURL = "";
            var tempArray = url.split("?");
            var baseURL = tempArray[0];
            var additionalURL = tempArray[1];
            var temp = "";
            if (additionalURL) {
                tempArray = additionalURL.split("&");
                for (var i = 0; i < tempArray.length; i++) {
                    if (tempArray[i].split('=')[0] != param) {
                        newAdditionalURL += temp + tempArray[i];
                        temp = "&";
                    }
                }
            }
            var rows_txt = temp + "" + param + "=" + paramVal;
            return baseURL + "?" + newAdditionalURL + rows_txt;
        }
    </script>
@endsection
