{{-- layouts/seo.blade.php --}}
<title>{{ $title ? $title . ' | DevproVN' : 'DevproVN - Học lập trình chuyên nghiệp' }}</title>

<meta name="description" content="{{ $description ?? 'DevproVN cung cấp khóa học lập trình chất lượng cao: PHP, Laravel, Frontend, Backend, đào tạo bài bản từ cơ bản đến nâng cao.' }}">
<meta name="keywords" content="{{ $keywords ?? 'khóa học lập trình, học PHP, học Laravel, học Frontend, học Backend, DevproVN' }}">
<link rel="canonical" href="{{ url()->current() }}">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="DevproVN">
<meta property="og:title" content="{{ $title ?? 'DevproVN - Học lập trình chuyên nghiệp' }}">
<meta property="og:description" content="{{ $description ?? 'DevproVN cung cấp khóa học lập trình chất lượng cao: PHP, Laravel, Frontend, Backend...' }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $image ?? asset('assets/images/default-banner.jpg') }}">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title ?? 'DevproVN - Học lập trình chuyên nghiệp' }}">
<meta name="twitter:description" content="{{ $description ?? 'Khóa học lập trình tại DevproVN - nơi đào tạo lập trình viên chuyên nghiệp.' }}">
<meta name="twitter:image" content="{{ $image ?? asset('assets/images/default-banner.jpg') }}">

<!-- Schema: Organization -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "DevproVN",
  "url": "https://www.devpro.edu.vn",
  "logo": "https://www.devpro.edu.vn/assets/images/logos/edu5.png",
  "contactPoint": [{
    "@type": "ContactPoint",
    "telephone": "+84-985-950-895",
    "contactType": "customer service",
    "areaServed": "VN",
    "availableLanguage": ["Vietnamese","English"]
  }],
  "sameAs": [
    "https://www.facebook.com/devpro.edu.vn",
    "https://www.youtube.com/@devprovn"
  ]
}
</script>

<!-- Schema: Website (SearchAction) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "url": "https://www.devpro.edu.vn",
  "name": "DevproVN",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://www.devpro.edu.vn/tim-kiem?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>

<!-- Schema: Breadcrumb -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Trang chủ",
      "item": "https://www.devpro.edu.vn"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "{{ $title ?? 'Khóa học' }}",
      "item": "{{ url()->current() }}"
    }
  ]
}
</script>

<!-- Schema: Course (chỉ hiển thị khi là trang khóa học) -->
@if(isset($course))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "{{ $course->title }}",
  "description": "{{ strip_tags(Str::limit($course->description, 200)) }}",
  "provider": {
    "@type": "Organization",
    "name": "DevproVN",
    "sameAs": "https://www.devpro.edu.vn"
  }
}
</script>
@endif
