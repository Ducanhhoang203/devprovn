{{-- layouts/seo.blade.php --}}
<title>{{ $title ?? 'DevproVN - Học lập trình chuyên nghiệp' }}</title>

<meta name="description" content="{{ $description ?? 'Khóa học lập trình chất lượng cao tại DevproVN' }}">
<meta name="keywords" content="{{ $keywords ?? 'khóa học lập trình, devpro, học php, học laravel' }}">
<link rel="canonical" href="{{ url()->current() }}">

<!-- Open Graph -->
<meta property="og:title" content="{{ $title ?? 'DevproVN' }}">
<meta property="og:description" content="{{ $description ?? 'Khóa học lập trình chất lượng cao tại DevproVN' }}">
<meta property="og:image" content="{{ $image ?? asset('assets/images/default-banner.jpg') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title ?? 'DevproVN' }}">
<meta name="twitter:description" content="{{ $description ?? 'Khóa học lập trình chất lượng cao tại DevproVN' }}">
<meta name="twitter:image" content="{{ $image ?? asset('assets/images/default-banner.jpg') }}">

<!-- Schema: Organization -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "DevproVN",
  "url": "https://www.devpro.edu.vn",
  "logo": "{{ asset('assets/images/logos/edu5.png') }}",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+84-985-950-895",
    "contactType": "customer service",
    "areaServed": "VN"
  },
  "sameAs": [
    "https://www.youtube.com/watch?v=n-etlfVH8NE",
    "https://www.facebook.com/devpro.edu.vn"
  ]
}
</script>
