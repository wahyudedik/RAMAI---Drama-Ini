@extends('layouts.app')

@php
    $name = $drama['name'] ?? $drama['bookName'] ?? 'Drama';
    $cover = $drama['cover'] ?? $drama['coverWap'] ?? '';
    $intro = $drama['introduction'] ?? '';
    $tags = $drama['tags'] ?? [];
    $playCount = $drama['playCount'] ?? '';
    $chapterCount = $drama['chapterCount'] ?? 0;
    $chapterList = $chapters['chapterList'] ?? [];
@endphp

@section('title', $name)

@push('styles')
<style>
    .detail-hero { position: relative; margin: -32px -24px 0; overflow: hidden; }
    .detail-bg { position: absolute; inset: 0; background: url('{{ $cover }}') center top/cover no-repeat; filter: blur(50px) brightness(0.2); transform: scale(1.3); }
    .detail-bg-overlay { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(6,6,10,0.5), var(--bg) 95%); }
    .detail-inner { position: relative; z-index: 2; display: flex; gap: 32px; padding: 60px 24px 40px; max-width: 1320px; margin: 0 auto; }
    .detail-poster img { width: 220px; height: 330px; object-fit: cover; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.5); }
    .detail-meta h1 { font-size: 28px; font-weight: 800; margin-bottom: 12px; }
    .detail-meta .synopsis { color: var(--text-2); font-size: 14px; line-height: 1.9; margin-bottom: 16px; }
    .detail-meta .stats { display: flex; gap: 24px; color: var(--text-3); font-size: 13px; margin-bottom: 20px; }
    .detail-meta .stats .val { font-size: 18px; font-weight: 700; color: #fff; display: block; }
    .ep-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 8px; }
    .ep-btn { display: flex; align-items: center; justify-content: center; padding: 12px 8px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--text-2); font-size: 13px; font-weight: 500; transition: var(--transition); }
    .ep-btn:hover { background: var(--accent); border-color: var(--accent); color: #fff; }
    .ep-btn.locked { opacity: 0.35; }
    @media (max-width: 768px) { .detail-inner { flex-direction: column; align-items: center; text-align: center; } }
</style>
@endpush

@section('content')
    <div class="detail-hero">
        <div class="detail-bg"></div>
        <div class="detail-bg-overlay"></div>
        <div class="detail-inner">
            <div class="detail-poster"><img src="{{ $cover }}" alt="{{ $name }}"></div>
            <div class="detail-meta">
                <span class="tag" style="margin-bottom:10px; display:inline-block;">Short Drama</span>
                <h1>{{ $name }}</h1>
                @if(!empty($tags))
                    <div style="margin-bottom:12px">@foreach($tags as $tag)<span class="tag">{{ is_array($tag) ? ($tag['tagName'] ?? '') : $tag }}</span> @endforeach</div>
                @endif
                <p class="synopsis">{{ $intro }}</p>
                <div class="stats">
                    <div><span class="val">{{ $chapterCount }}</span> Episode</div>
                    @if($playCount)<div><span class="val">{{ $playCount }}</span> Ditonton</div>@endif
                </div>
                @if(!empty($chapterList))
                    <a href="{{ route('short.watch', [$bookId, 0]) }}" class="btn btn-primary">▶ Tonton Sekarang</a>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($chapterList))
    <div style="max-width:1320px; margin:24px auto 0; padding:0 24px;">
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Daftar Episode</h2>
                <span style="font-size:13px; color:var(--text-3);">{{ count($chapterList) }} episode</span>
            </div>
            <div class="ep-grid">
                @foreach($chapterList as $ch)
                    <a href="{{ route('short.watch', [$bookId, $ch['chapterIndex']]) }}" class="ep-btn {{ ($ch['isCharge'] ?? 0) ? 'locked' : '' }}">
                        {{ $ch['chapterName'] ?? 'EP ' . ($ch['chapterIndex'] + 1) }}
                        @if($ch['isCharge'] ?? false) 🔒 @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection
