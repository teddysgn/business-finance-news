@extends('Master::Master')

@section('title', $news['detail']->meta_title ?: $news['detail']->title . ' - ' . ($news['detail']->category->title ?? ''))

@section('description', $news['detail']->meta_desc ?: Str::limit(strip_tags($news['detail']->short ?: $news['detail']->content), 160))

@section('keywords', $news['detail']->meta_key ?: ($news['detail']->tags instanceof \Illuminate\Support\Collection && $news['detail']->tags->isNotEmpty() ? $news['detail']->tags->pluck('title')->implode(', ') : ''))

@section('robots', 'index, follow')

@section('canonical', route('news.detail', [$news['detail']->category->friendly_link ?? 'tin-tuc', $news['detail']->friendly_link]))

@section('og_type', 'article')
@section('og_title', $news['detail']->meta_title ?: $news['detail']->title)
@section('og_description', $news['detail']->meta_desc ?: Str::limit(strip_tags($news['detail']->short ?: $news['detail']->content), 300))
@section('og_image', $news['detail']->picture ? route('uploads', $news['detail']->picture) : asset('uploads/demo.png'))
@section('og_url', route('news.detail', [$news['detail']->category->friendly_link ?? 'tin-tuc', $news['detail']->friendly_link]))

@section('twitter_title', $news['detail']->meta_title ?: $news['detail']->title)
@section('twitter_description', $news['detail']->meta_desc ?: Str::limit(strip_tags($news['detail']->short ?: $news['detail']->content), 200))
@section('twitter_image', $news['detail']->picture ? route('uploads', $news['detail']->picture) : asset('uploads/demo.png'))

@push('css')
    @if ($news['detail']->hasStockChart())
        <link rel="stylesheet" href="{{ asset('css/stock-chart.css') }}">
    @endif
@endpush

@push('structured_data')
    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "NewsArticle",
    "headline": "{{ $news['detail']->title }}",
    "alternativeHeadline": "{{ $news['detail']->short ?? '' }}",
    "image": "{{ $news['detail']->picture ? route('uploads', $news['detail']->picture) : asset('uploads/demo.png') }}",
    "author": {
        "@type": "Person",
        "name": "{{ $news['detail']->admin_full_name ?? 'Admin' }}"
    },
    "publisher": {
        "@type": "Organization",
        "name": "{{ $master['site']['name'] }}",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ asset($master['site']['logo'] ?: 'images/logo.png') }}"
        }
    },
    "datePublished": "{{ $news['detail']->created_at->toISOString() }}",
    "dateModified": "{{ $news['detail']->updated_at->toISOString() }}",
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ route('news.detail', [$news['detail']->category->friendly_link ?? 'tin-tuc', $news['detail']->friendly_link]) }}"
    },
    "description": "{{ $news['detail']->meta_desc ?: Str::limit(strip_tags($news['detail']->short ?: $news['detail']->content), 200) }}",
    "url": "{{ route('news.detail', [$news['detail']->category->friendly_link ?? 'tin-tuc', $news['detail']->friendly_link]) }}",
    "articleSection": "{{ $news['detail']->category->title ?? '' }}",
    "wordCount": {{ str_word_count(strip_tags($news['detail']->content ?? '')) }},
    @if($news['detail']->tags instanceof \Illuminate\Support\Collection && $news['detail']->tags->isNotEmpty())
    "keywords": [
        @foreach($news['detail']->tags as $tag)
        "{{ $tag->title }}"{{ !$loop->last ? ',' : '' }}
        @endforeach
    ],
    @endif
    "inLanguage": "{{ app()->getLocale() }}"
}
</script>
@endpush
@section('meta')
    <meta name="news-id" content="{{ $news['detail']->id }}">

@endsection
@section('js')
    <script src="{{ asset('js/detail.js') }}"></script>
@endsection

@section('content')
    <main class="max-w-7xl mx-auto px-4 py-6">
        <!-- Breadcrumbs -->
        <div class="text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-primary-600">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="{{ route('news') }}" class="hover:text-primary-600">Tin tức</a>
            @if ($news['detail']->category)
                <span class="mx-2">/</span>
                <a href="{{ route('news.category', $news['detail']->category->friendly_link) }}" class="hover:text-primary-600">{{ $news['detail']->category->title }}</a>
            @endif
            <span class="mx-2">/</span>
            <span class="text-gray-700">{{ Str::limit($news['detail']->title, 50) }}</span>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Main Content -->
            <div class="lg:w-2/3">
                <!-- Article Header -->
                <div class="mb-6">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $news['detail']->title }}</h1>

                    <div class="flex flex-wrap items-center text-sm text-gray-500 gap-4 mb-4">
                        <div class="flex items-center">
                            <img src="{{ asset('uploads/demo.png') }}" alt="Avatar" class="w-8 h-8 rounded-full mr-2">
                            <span>{{ $news['detail']->author ?? 'Admin' }}</span>
                        </div>
                        <span>{{ $news['detail']->created_at->format('d/m/Y, H:i:s') }}</span>
                        <span>{{ ceil(str_word_count(strip_tags($news['detail']->content ?? '')) / 200) }} phút đọc</span>
                        <span class="flex items-center"><i class="fas fa-eye mr-1"></i> {{ number_format($news['detail']->num_view ?? 0) }}</span>
                        @if (isset($news['detail']->comments_count))
                            <span class="flex items-center"><i class="fas fa-comment mr-1"></i> {{ $news['detail']->comments_count }}</span>
                        @endif
                    </div>

                    <!-- Tags -->
                    @if ($news['detail']->tags instanceof \Illuminate\Support\Collection && $news['detail']->tags->isNotEmpty())
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach ($news['detail']->tags as $tag)
                                <a href="{{ route('news', ['tag' => $tag->slug]) }}" class="px-3 py-1 rounded-full text-sm hover:opacity-80 transition" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                    {{ $tag->title }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <!-- Social Share -->
                    <div class="flex items-center space-x-4 mb-6">
                        <span class="text-sm font-medium text-gray-700">Chia sẻ:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(Request::url()) }}" target="_blank" class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(Request::url()) }}&text={{ urlencode($news['detail']->title) }}" target="_blank" class="w-8 h-8 rounded-full bg-blue-400 text-white flex items-center justify-center hover:bg-blue-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($news['detail']->title . ' ' . Request::url()) }}" target="_blank" class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(Request::url()) }}" target="_blank" class="w-8 h-8 rounded-full bg-blue-700 text-white flex items-center justify-center hover:bg-blue-800 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <button onclick="copyToClipboard('{{ Request::url() }}')" class="w-8 h-8 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center hover:bg-gray-300 transition">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="mb-6">
                    <img src="{{ $news['detail']->picture ? route('uploads', $news['detail']->picture) : asset('uploads/demo.png') }}" alt="{{ $news['detail']->title }}" class="w-full h-auto rounded-xl">
                    @if ($news['detail']->short)
                        <p class="text-sm text-gray-500 mt-2 italic">{{ $news['detail']->short }}</p>
                    @endif
                </div>

                <!-- Article Content -->
                <div class="article-content text-gray-800 leading-relaxed mb-8">
                    @if ($news['detail']->short)
                        <p class="font-medium text-lg mb-4">{{ $news['detail']->short }}</p>
                    @endif

                    <div class="prose prose-lg max-w-none">
                        {!! $news['detail']->content ?? '' !!}
                    </div>
                </div>

                <!-- Stock Chart Section -->
                @if ($news['detail']->hasStockChart())
                    <div class="mb-8">
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="px-6 py-4 bg-gradient-to-r from-blue-500 to-blue-600">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <i class="fas fa-chart-line text-white text-xl mr-3"></i>
                                        <div>
                                            <h3 class="text-lg font-bold text-white">Biểu đồ {{ $news['detail']->getStockTypeDisplayName() }}</h3>
                                            <p class="text-blue-100 text-sm">{{ $news['detail']->stock_symbol }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 bg-white/20 text-white text-sm rounded-full">
                                            {{ $news['detail']->getStockTypeDisplayName() }}
                                        </span>
                                        <span class="px-3 py-1 bg-green-500 text-white text-sm rounded-full">
                                            Live
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="relative">
                                <iframe
                                    src="https://s.tradingview.com/widgetembed/?frameElementId=tradingview_chart&symbol={{ $news['detail']->getTradingViewSymbol() }}&interval=D&hidesidetoolbar=1&hidetoptoolbar=0&symboledit=1&saveimage=1&toolbarbg=f1f3f6&studies=[]&hideideas=1&theme=light&style=1&timezone=Etc%2FUTC&studies_overrides={}&overrides={}&enabled_features=[]&disabled_features=[]&locale=vi&utm_source=localhost&utm_medium=widget&utm_campaign=chart&utm_term={{ $news['detail']->getTradingViewSymbol() }}"
                                    class="w-full h-[500px] border-0" allowtransparency="true" scrolling="no" allowfullscreen>
                                </iframe>

                                <!-- Loading Overlay -->
                                <div id="chartLoadingOverlay" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-95 backdrop-blur-sm">
                                    <div class="text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 border-b-2 rounded-full animate-spin border-blue-500"></div>
                                        <p class="font-medium text-gray-600">Đang tải biểu đồ...</p>
                                    </div>
                                </div>
                            </div>

                            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                                <div class="flex items-center justify-between text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        <span>Dữ liệu được cung cấp bởi TradingView</span>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <button onclick="refreshChart()" class="flex items-center text-blue-600 hover:text-blue-700 transition">
                                            <i class="fas fa-refresh mr-1"></i>
                                            Làm mới
                                        </button>
                                        <button onclick="toggleFullscreen()" class="flex items-center text-blue-600 hover:text-blue-700 transition">
                                            <i class="fas fa-expand mr-1"></i>
                                            Toàn màn hình
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Tags -->
                @if ($news['detail']->tags instanceof \Illuminate\Support\Collection && $news['detail']->tags->isNotEmpty())
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Từ khóa</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($news['detail']->tags as $tag)
                                <a href="{{ route('news', ['tag' => $tag->slug]) }}" class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm hover:bg-gray-200 transition">
                                    {{ $tag->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Author Info -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8 border border-gray-200">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset('uploads/demo.png') }}" alt="Tác giả" class="w-16 h-16 rounded-full">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $news['detail']->author ?? 'Admin' }}</h3>
                            <p class="text-gray-600 text-sm mb-2">Biên tập viên</p>
                            <p class="text-gray-700">Chuyên viên phụ trách nội dung tin tức và báo chí.</p>
                        </div>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Bình luận</h3>

                    @auth
                        <!-- Comment Form for logged in users -->
                        <div class="bg-white rounded-xl p-6 mb-6 border border-gray-200">
                            <h4 class="text-lg font-bold text-gray-900 mb-4">Để lại bình luận</h4>
                            <form id="commentForm" data-news-id="{{ $news['detail']->id }}">
                                @csrf
                                <div class="mb-4">
                                    <textarea id="commentContent" name="content" rows="4" placeholder="Viết bình luận của bạn..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required></textarea>
                                    <div id="contentError" class="text-red-500 text-sm mt-1 hidden"></div>
                                </div>
                                <button type="submit" id="submitComment" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span id="submitText">Gửi bình luận</span>
                                    <span id="submitLoading" class="hidden">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>Đang gửi...
                                    </span>
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Login prompt for guests -->
                        <div class="bg-gray-50 rounded-xl p-6 mb-6 border border-gray-200 text-center">
                            <div class="mb-4">
                                <i class="fas fa-user-lock text-4xl text-gray-400 mb-4"></i>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Vui lòng đăng nhập để bình luận</h4>
                                <p class="text-gray-600 mb-4">Bạn cần đăng nhập để có thể bình luận bài viết này.</p>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                <a href="{{ route('login') }}" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
                                </a>
                                <a href="{{ route('register') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                                    <i class="fas fa-user-plus mr-2"></i>Đăng ký
                                </a>
                            </div>
                        </div>
                    @endauth

                    <!-- Comments List -->
                    <div id="commentsList">
                        @if (isset($news['comments']) && $news['comments']->isNotEmpty())
                            <div class="space-y-6">
                                @foreach ($news['comments'] as $comment)
                                    <div class="bg-white rounded-xl p-6 border border-gray-200">
                                        <div class="flex items-start space-x-4">
                                            <img src="{{ $comment->user && $comment->user->avatar ? route('uploads', $comment->user->avatar) : route('uploads', 'images/default-avatar.svg') }}" alt="Avatar" class="w-12 h-12 rounded-full object-cover">
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between mb-2">
                                                    <div class="flex items-center space-x-2">
                                                        <h4 class="font-semibold text-gray-900">{{ $comment->user_name }}</h4>
                                                    </div>
                                                    <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-gray-700 mb-3">{{ $comment->content }}</p>

                                                <!-- Comment actions -->
                                                @auth
                                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                                        {{-- <button class="flex items-center hover:text-primary-600 transition">
                                                            <i class="fas fa-thumbs-up mr-1"></i>
                                                            <span>{{ $comment->likes ?? 0 }}</span>
                                                        </button> --}}
                                                        <button class="flex items-center hover:text-primary-600 transition reply-btn" data-id="{{ $comment->id }}">
                                                            <i class="fas fa-reply mr-1"></i>
                                                            <span>Trả lời</span>
                                                        </button>
                                                    </div>
                                                    <div class="reply-form-container mt-3"></div>
                                                @endauth

                                                <!-- Replies -->
                                                @if ($comment->replies_comment && $comment->replies_comment->isNotEmpty())
                                                    <div class="mt-4 space-y-4">
                                                        @foreach ($comment->replies_comment as $reply)
                                                            <div class="bg-gray-50 rounded-lg p-4 ml-8">
                                                                <div class="flex items-start space-x-3">
                                                                    <img src="{{ $reply->user && $reply->user->avatar ? route('uploads', $reply->user->avatar) : route('uploads', 'images/default-avatar.svg') }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                                                                    <div class="flex-1">
                                                                        <div class="flex items-center justify-between mb-1">
                                                                            <div class="flex items-center space-x-2">
                                                                                <h5 class="font-medium text-gray-900 text-sm">{{ $reply->user_name }}</h5>
                                                                                @if ($reply->user)
                                                                                    <span class="text-xs bg-primary-100 text-primary-800 px-1.5 py-0.5 rounded-full">TV</span>
                                                                                @endif
                                                                            </div>
                                                                            <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                                        </div>
                                                                        <p class="text-gray-700 text-sm">{{ $reply->content }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-comments text-4xl mb-4"></i>
                                <p>Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:w-1/3">
                <!-- Related Articles -->
                @if (isset($news['related']) && $news['related']->isNotEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Bài viết liên quan</h3>
                        <div class="space-y-4">
                            @foreach ($news['related'] as $related)
                                <div class="flex gap-3">
                                    <a href="{{ route('news.detail', [$related->category->friendly_link ?? 'tin-tuc', $related->friendly_link]) }}" class="flex-shrink-0">
                                        <img src="{{ $related->picture ? route('uploads', $related->picture) : asset('uploads/demo.png') }}" alt="{{ $related->title }}" class="w-20 h-16 object-cover rounded">
                                    </a>
                                    <div>
                                        <h4 class="font-medium text-sm hover:text-primary-600">
                                            <a href="{{ route('news.detail', [$related->category->friendly_link ?? 'tin-tuc', $related->friendly_link]) }}">
                                                {{ Str::limit($related->title, 80) }}
                                            </a>
                                        </h4>
                                        <span class="text-xs text-gray-500">{{ $related->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Similar Articles (same tags) -->
                @if (isset($news['similar']) && $news['similar']->isNotEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Bài viết tương tự</h3>
                        <div class="space-y-4">
                            @foreach ($news['similar'] as $similar)
                                <div class="flex gap-3">
                                    <a href="{{ route('news.detail', [$similar->category->friendly_link ?? 'tin-tuc', $similar->friendly_link]) }}" class="flex-shrink-0">
                                        <img src="{{ $similar->picture ? route('uploads', $similar->picture) : asset('uploads/demo.png') }}" alt="{{ $similar->title }}" class="w-20 h-16 object-cover rounded">
                                    </a>
                                    <div>
                                        <h4 class="font-medium text-sm hover:text-primary-600">
                                            <a href="{{ route('news.detail', [$similar->category->friendly_link ?? 'tin-tuc', $similar->friendly_link]) }}">
                                                {{ Str::limit($similar->title, 80) }}
                                            </a>
                                        </h4>
                                        <span class="text-xs text-gray-500">{{ $similar->created_at->diffForHumans() }}</span>
                                        @if ($similar->tags && $similar->tags != '' && $similar->tags->isNotEmpty())
                                            <div class="flex gap-1 mt-1">
                                                @foreach ($similar->tags->take(2) as $tag)
                                                    <span class="text-xs px-2 py-0.5 rounded" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                                        {{ $tag->title }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Popular Tags -->
                @if (isset($news['trending_tags']) && $news['trending_tags']->isNotEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Chủ đề phổ biến</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($news['trending_tags'] as $tag)
                                <a href="{{ route('news', ['tag' => $tag->slug]) }}" class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm hover:bg-primary-100 hover:text-primary-800 transition">
                                    {{ $tag->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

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
            </div>
        </div>

        <!-- Back to Category -->
        <div class="mt-8 mb-4">
            @if ($news['detail']->category)
                <a href="{{ route('news.category', $news['detail']->category->friendly_link) }}" class="inline-flex items-center text-primary-600 hover:text-primary-700">
                    <i class="fas fa-arrow-left mr-2"></i> Quay lại danh mục {{ $news['detail']->category->title }}
                </a>
            @else
                <a href="{{ route('news') }}" class="inline-flex items-center text-primary-600 hover:text-primary-700">
                    <i class="fas fa-arrow-left mr-2"></i> Quay lại tin tức
                </a>
            @endif
        </div>
    </main>
@endsection
@push('js')
    <script>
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

        function copyToClipboard(url) {
            navigator.clipboard.writeText(url).then(function() {
                // Show success message (you can enhance this with a toast notification)
                Swal.fire('Thành công', 'Đã sao chép liên kết!', 'success');
            }, function(err) {
                console.error('Could not copy text: ', err);
            });
        }

        // Chart functions
        function refreshChart() {
            const iframe = document.querySelector('iframe[src*="tradingview.com"]');
            if (iframe) {
                const currentSrc = iframe.src;
                iframe.src = currentSrc;

                // Show loading overlay
                const loadingOverlay = document.getElementById('chartLoadingOverlay');
                if (loadingOverlay) {
                    loadingOverlay.style.display = 'flex';
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 2000);
                }
            }
        }

        function toggleFullscreen() {
            const chartContainer = document.querySelector('.bg-white.rounded-xl.border.border-gray-200.shadow-sm.overflow-hidden');
            if (chartContainer) {
                if (!document.fullscreenElement) {
                    chartContainer.requestFullscreen().catch(err => {
                        console.error('Error attempting to enable fullscreen:', err);
                    });
                } else {
                    document.exitFullscreen();
                }
            }
        }

        // Hide loading overlay when iframe loads
        document.addEventListener('DOMContentLoaded', function() {
            const iframe = document.querySelector('iframe[src*="tradingview.com"]');
            const loadingOverlay = document.getElementById('chartLoadingOverlay');

            if (iframe && loadingOverlay) {
                iframe.addEventListener('load', function() {
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 1000);
                });
            }
        });
    </script>

    <script src="{{ asset('js/comment.js') }}"></script>
    <script type="module" src="{{ asset('js/reading-history.js') }}"></script>
@endpush
