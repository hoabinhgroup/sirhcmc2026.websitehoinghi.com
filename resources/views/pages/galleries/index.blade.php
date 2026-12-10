@extends('layout.index')
@section('title', 'Galleries · Ngày ' . $day)

@push('styles')
  <style>
    .gallery-tabs .nav-link:hover,
    .gallery-tabs .nav-link:focus { color: #8b171b; background-color: #fff2f2; }
    .gallery-tabs .nav-link:focus-visible { outline: 2px solid #8b171b; outline-offset: 2px; }
    .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 210px), 1fr)); gap: 12px; }
    .gallery-grid img { width: 100%; aspect-ratio: 3 / 2; object-fit: cover; display: block; border-radius: 4px; }
    .gallery-pages .pagination { flex-wrap: wrap; justify-content: center; }
  </style>
@endpush

@section('content')
  <section class="breadcrumb-section">
    <div class="container breadcrumb-text">
      <h1>Galleries</h1>
      <div class="bt-option"><a href="{{ route('home') }}">Trang chủ</a><span>Thư viện ảnh</span></div>
    </div>
  </section>
  <main class="container py-5" lang="vi">
    <nav class="gallery-tabs nav nav-tabs mb-4" aria-label="Chọn ngày hội nghị">
      @foreach (['16', '17'] as $tab)
        <a class="nav-link {{ $day === $tab ? 'active' : '' }}"
           href="{{ route('galleries', ['day' => $tab]) }}" @if ($day === $tab) aria-current="page" @endif>
          Ngày {{ $tab }}
        </a>
      @endforeach
    </nav>
    <p>{{ $photos->total() }} ảnh</p>
    <div class="gallery-grid">
      @foreach ($photos as $fileId)
        @php($imageUrl = 'https://lh3.googleusercontent.com/d/' . $fileId)
        <a href="{{ $imageUrl }}=w1600">
          <img src="{{ $imageUrl }}=w640" loading="lazy" decoding="async" referrerpolicy="no-referrer"
               alt="Ảnh hội nghị ngày {{ $day }}, số {{ $photos->firstItem() + $loop->index }}">
        </a>
      @endforeach
    </div>
    <div class="gallery-pages mt-4">{{ $photos->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
  </main>
@endsection

@push('scripts')
  <script>
    $('.gallery-grid').magnificPopup({ delegate: 'a', type: 'image', gallery: { enabled: true } });
  </script>
@endpush
