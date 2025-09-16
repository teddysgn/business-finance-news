# Hướng dẫn Frontend Tin tức - News Module

## 🎯 Tổng quan

Module tin tức frontend đã được hoàn thiện với đầy đủ tính năng hiển thị tin tức từ database thực, bao gồm:

-   **Hiển thị tin tức** từ database với Eloquent relationships
-   **Phân loại theo danh mục** với filter động
-   **Tags hệ thống** với màu sắc tùy chỉnh
-   **Sắp xếp và tìm kiếm** tin tức
-   **Tin nổi bật** và **đọc nhiều nhất**
-   **Responsive design** với TailwindCSS

## 🚀 Routes và URLs

### Frontend Routes

```
GET  /tin-tuc                    - Danh sách tin tức
GET  /tin-tuc/{friendly_link}    - Chi tiết tin tức
```

### URL Parameters

```
/tin-tuc?category=1              - Lọc theo danh mục
/tin-tuc?tag=2                   - Lọc theo tag
/tin-tuc?sort=popular            - Sắp xếp (newest, oldest, popular)
```

## 📋 Cấu trúc Controller

### NewsController.php

#### Method `News(Request $request)`

**Chức năng chính:**

-   Lấy tin tức theo danh mục và tags
-   Xử lý filter và sort
-   Hiển thị tin nổi bật và mới nhất
-   Sidebar với trending tags và most read
-   Eager loading để optimize performance

**Dữ liệu trả về:**

```php
$data = [
    'setting' => [],              // Cấu hình module
    'news_groups' => [],          // Danh mục tin tức
    'news_focus' => [],           // Tin nổi bật (6 bài)
    'latest_news' => [],          // Tin mới nhất (10 bài)
    'most_viewed' => [],          // Đọc nhiều nhất (5 bài)
    'trending_tags' => [],        // Tags thịnh hành (5 tags)
    'filtered_news' => [],        // Tin tức theo filter (phân trang)
    'all_tags' => []              // Tất cả tags active
];
```

#### Method `Detail($news)`

**Chức năng chính:**

-   Hiển thị chi tiết tin tức
-   Tăng lượt view tự động
-   Tin tức liên quan cùng danh mục
-   Tin tức tương tự cùng tags

## 🎨 Cấu trúc View

### News.blade.php

#### 1. Header Section

```blade
<div class="bg-primary-600 text-white">
    <h1>{{ $news['setting']['news_title'] ?? 'Tin tức' }}</h1>
    <p>{{ $news['setting']['news_description'] ?? 'Cập nhật tin tức...' }}</p>
</div>
```

#### 2. Filter Section

```blade
<!-- Dynamic category filters -->
@foreach($news['news_groups'] as $group)
    <a href="{{ route('news', ['category' => $group->group_id]) }}">
        {{ $group->title }}
    </a>
@endforeach

<!-- Sort dropdown -->
<select onchange="window.location.href = updateUrlParameter(...)">
    <option value="newest">Mới nhất</option>
    <option value="popular">Xem nhiều nhất</option>
</select>
```

#### 3. Featured Banner

```blade
@if($news['news_focus']->isNotEmpty())
    @php $featuredNews = $news['news_focus']->first(); @endphp
    <div class="relative">
        <img src="{{ asset($featuredNews->picture) }}">
        <h3>{{ $featuredNews->title }}</h3>
        <p>{{ Str::limit(strip_tags($featuredNews->short), 120) }}</p>
    </div>
@endif
```

#### 4. Top Stories Grid

```blade
@foreach($news['news_focus']->skip(1)->take(4) as $topStory)
    <article class="bg-white rounded-lg shadow-md">
        <img src="{{ asset($topStory->picture) }}">
        @if($topStory->category)
            <span>{{ $topStory->category->title }}</span>
        @endif
        @foreach($topStory->tags->take(1) as $tag)
            <span style="color: {{ $tag->color }}">{{ $tag->title }}</span>
        @endforeach
        <h3>{{ $topStory->title }}</h3>
    </article>
@endforeach
```

#### 5. Latest News List

```blade
@forelse($news['latest_news'] as $article)
    <li class="p-4 hover:bg-gray-50">
        <img src="{{ asset($article->picture) }}">
        <h3>{{ $article->title }}</h3>
        <p>{{ Str::limit(strip_tags($article->short), 120) }}</p>
        <span>{{ $article->created_at->diffForHumans() }}</span>
    </li>
@empty
    <li>Không có tin tức nào.</li>
@endforelse
```

#### 6. Sidebar Components

**Trending Tags:**

```blade
@foreach($news['trending_tags'] as $index => $tag)
    <a href="{{ route('news', ['tag' => $tag->id]) }}">
        <span>#{{ $index + 1 }} Trending</span>
        <h4 style="color: {{ $tag->color }}">{{ $tag->title }}</h4>
        <span>{{ $tag->news_count }} bài viết</span>
    </a>
@endforeach
```

**Most Read:**

```blade
@foreach($news['most_viewed'] as $index => $article)
    <article class="flex gap-3">
        <span>{{ sprintf('%02d', $index + 1) }}</span>
        <div>
            <h4>{{ Str::limit($article->title, 60) }}</h4>
            <p>{{ number_format($article->num_view) }} lượt đọc</p>
        </div>
    </article>
@endforeach
```

## 🔧 Features Implementation

### 1. Dynamic Category Filtering

-   Categories được load từ `News_Group` model
-   URL parameters tự động với `route('news', ['category' => $id])`
-   Active state highlighting với `request('category')`

### 2. Tag System

-   Many-to-many relationship qua `news_tag_pivot`
-   Màu sắc custom cho từng tag
-   Tag filtering và trending display
-   Transparent background với opacity 20%

### 3. Sorting System

-   JavaScript function `updateUrlParameter()`
-   3 options: newest, oldest, popular (by views)
-   URL parameter persistence

### 4. Image Handling

-   Sử dụng `asset()` helper cho đường dẫn ảnh
-   Fallback với demo.png nếu không có ảnh
-   Responsive images với object-cover

### 5. Date & Time Display

-   Carbon timestamps với `diffForHumans()`
-   Format date `d/m/Y` cho ngày tháng
-   View count formatting với `number_format()`

### 6. Responsive Design

-   TailwindCSS classes
-   Hover effects với JavaScript
-   Mobile-friendly layout

## 🎛️ Model Relationships

### News Model

```php
// Category relationship
public function category()
{
    return $this->belongsTo(News_Group::class, 'group_id', 'group_id');
}

// Tags many-to-many
public function tags()
{
    return $this->belongsToMany(
        \App\Models\NewsTag::class,
        'news_tag_pivot',
        'news_id',
        'tag_id'
    )->withTimestamps();
}
```

### Eager Loading

```php
// Trong controller
News::with(['category', 'tags'])
    ->where('is_show', 1)
    ->orderBy('created_at', 'desc')
    ->get();
```

## 🎨 CSS Classes và Styling

### TailwindCSS Classes

```css
.hover-scale:hover {
    transform: scale(1.02);
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.text-shadow {
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
}
```

### Dynamic Tag Colors

```blade
<span style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
    {{ $tag->title }}
</span>
```

## 📊 Database Structure

### Key Tables

-   `news` - Bài viết tin tức
-   `news_group` - Danh mục tin tức
-   `news_tags` - Tags hệ thống
-   `news_tag_pivot` - Liên kết News-Tags
-   `news_setting` - Cấu hình module

### Important Fields

```sql
-- news table
is_show (boolean)          -- Hiển thị/ẩn
is_focus (boolean)         -- Tin nổi bật
num_view (integer)         -- Lượt xem
friendly_link (string)     -- SEO URL
created_at (timestamp)     -- Thời gian tạo

-- news_tags table
color (string)             -- Màu sắc hex
is_active (boolean)        -- Kích hoạt tag
```

## 🔄 Data Flow

### 1. Request → Controller

```
URL: /tin-tuc?category=1&sort=popular
↓
NewsController@News()
↓
Process filters & parameters
↓
Query database with Eloquent
```

### 2. Controller → View

```
Controller builds $data array
↓
Pass to News.blade.php
↓
Blade processes loops & conditions
↓
Render HTML with dynamic content
```

### 3. Frontend Interactions

```
User clicks category filter
↓
JavaScript updates URL
↓
Page reloads with new parameters
↓
Controller processes new filters
```

## 🚀 Performance Optimizations

### 1. Eager Loading

```php
News::with(['category', 'tags']) // Tránh N+1 queries
```

### 2. Pagination

```php
$newsQuery->paginate(12); // Limit records per page
```

### 3. Selective Fields

```php
->select(['id', 'title', 'picture', 'created_at']) // Chỉ lấy field cần thiết
```

### 4. Caching (Có thể implement)

```php
Cache::remember('trending_tags', 3600, function() {
    return NewsTag::withCount('news')->get();
});
```

## 🛠️ Customization Guide

### 1. Thay đổi số lượng hiển thị

```php
// In NewsController
->limit(6)    // Tin nổi bật
->limit(10)   // Tin mới nhất
->limit(5)    // Most read
```

### 2. Thêm fields mới

```php
// Trong News model fillable
'new_field',

// Trong view
{{ $article->new_field }}
```

### 3. Custom styling

```css
/* Trong @section('js') */
.custom-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}
```

### 4. Meta tags SEO

```blade
@section('meta')
    <meta name="description" content="{{ $news['setting']['news_meta_desc'] }}">
    <meta property="og:title" content="{{ $news['setting']['news_meta_title'] }}">
@endsection
```

## 🔍 Debugging Tips

### 1. Check Data in View

```blade
@dump($news['latest_news'])  // Laravel dump helper
```

### 2. Debug Queries

```php
DB::enableQueryLog();
// ... your queries
dd(DB::getQueryLog());
```

### 3. Route Issues

```bash
php artisan route:clear
php artisan route:cache
```

## 📝 Maintenance

### 1. Regular Tasks

-   Xóa tin tức cũ không cần thiết
-   Optimize ảnh uploads
-   Update tags phù hợp xu hướng
-   Monitor performance queries

### 2. Content Management

-   Sử dụng Admin Panel `/admin/news`
-   Bulk actions cho multiple posts
-   SEO optimization cho friendly URLs

---

**🎉 Module tin tức frontend đã sẵn sàng sử dụng với đầy đủ tính năng modern và responsive!**

## 🔧 Sử dụng

1. Truy cập /tin-tuc để xem danh sách tin tức
2. Click vào danh mục để lọc theo chủ đề
3. Sử dụng dropdown để sắp xếp
4. Click vào tiêu đề để xem chi tiết
