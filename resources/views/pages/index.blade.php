@extends('layouts.app')
@section('title', 'Beranda')

@push('styles')
<style>
    .hero { position: relative; margin: -32px -24px 40px; padding: 80px 24px 60px; overflow: hidden; }
    .hero::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(230,57,70,0.15), transparent 60%), linear-gradient(to top, var(--bg), transparent); z-index: 1; }
    .hero-bg { position: absolute; inset: 0; background: url('{{ !empty($popular['results'][0]['backdrop_path']) ? "https://image.tmdb.org/t/p/w1280" . $popular["results"][0]["backdrop_path"] : "" }}') center/cover no-repeat; filter: blur(20px) brightness(0.25); transform: scale(1.1); }
    .hero-content { position: relative; z-index: 2; max-width: 600px; }
    .hero h1 { font-size: 36px; font-weight: 800; line-height: 1.2; margin-bottom: 12px; }
    .hero h1 span { color: var(--gold); }
    .hero p { color: var(--text-2); font-size: 16px; margin-bottom: 24px; line-height: 1.7; }
    .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .scroll-row { display: flex; gap: 16px; overflow-x: auto; padding-bottom: 12px; scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch; }
    .scroll-row::-webkit-scrollbar { height: 4px; }
    .scroll-row::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 2px; }
    .scroll-row .card { min-width: 175px; max-width: 175px; scroll-snap-align: start; }
    @media (max-width: 768px) { .hero { padding: 50px 20px 40px; } .hero h1 { font-size: 26px; } .scroll-row .card { min-width: 150px; max-width: 150px; } }
</style>
@endpush

@section('content')
    <div class="hero">
        <div class="hero-bg"></div>
        <div class="hero-content">
            <h1>Nonton Drama <span>China</span> Sub Indo</h1>
            <p>Ribuan drama China lengkap dengan subtitle Indonesia. Streaming gratis langsung dari browser.</p>
            <div class="hero-actions">
                <a href="{{ route('search') }}" class="btn btn-primary">🔍 Cari Drama</a>
                <a href="{{ route('genres') }}" class="btn btn-secondary">📂 Genre</a>
                <a href="{{ route('popular') }}" class="btn btn-secondary">🔥 Populer</a>
            </div>
        </div>
    </div>

    {{-- Trending --}}
    @if(!empty($trending['results']))
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Trending Minggu Ini</h2>
        </div>
        <div class="scroll-row">
            @foreach($trending['results'] as $d)
                @include('components.tmdb-card', ['d' => $d])
            @endforeach
        </div>
    </div>
    @endif

    {{-- Popular --}}
    @if(!empty($popular['results']))
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Drama Populer</h2>
            <a href="{{ route('popular') }}" class="section-link">Lihat Semua →</a>
        </div>
        <div class="grid">
            @foreach(array_slice($popular['results'], 0, 12) as $d)
                @include('components.tmdb-card', ['d' => $d])
            @endforeach
        </div>
    </div>
    @endif

    {{-- Airing Today --}}
    @if(!empty($airing['results']))
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Tayang Hari Ini</h2>
        </div>
        <div class="scroll-row">
            @foreach($airing['results'] as $d)
                @include('components.tmdb-card', ['d' => $d])
            @endforeach
        </div>
    </div>
    @endif

    {{-- Ongoing --}}
    @if(!empty($ongoing['results']))
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Drama Ongoing</h2>
            <a href="{{ route('ongoing') }}" class="section-link">Lihat Semua →</a>
        </div>
        <div class="grid">
            @foreach(array_slice($ongoing['results'], 0, 12) as $d)
                @include('components.tmdb-card', ['d' => $d])
            @endforeach
        </div>
    </div>
    @endif

    {{-- Completed --}}
    @if(!empty($completed['results']))
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Drama Completed</h2>
            <a href="{{ route('completed') }}" class="section-link">Lihat Semua →</a>
        </div>
        <div class="grid">
            @foreach(array_slice($completed['results'], 0, 12) as $d)
                @include('components.tmdb-card', ['d' => $d])
            @endforeach
        </div>
    </div>
    @endif

    {{-- Short Dramas from Dramabox --}}
    @if(!empty($dramaboxHome))
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">Short Drama</h2>
        </div>
        <div class="scroll-row">
            @foreach($dramaboxHome as $d)
                <a href="{{ route('short.show', $d['id']) }}" class="card">
                    <div class="card-img">
                        <img src="{{ $d['cover'] ?? '' }}" alt="{{ $d['name'] ?? '' }}" loading="lazy">
                        <div class="card-overlay"><div class="card-play"><svg viewBox="0 0 24 24"><polygon points="8,5 20,12 8,19"/></svg></div></div>
                        @if(!empty($d['cornerName']))<span class="card-badge" style="background:{{ $d['cornerColor'] ?? '#e63946' }}">{{ $d['cornerName'] }}</span>@endif
                    </div>
                    <div class="card-body">
                        <div class="card-title">{{ $d['name'] ?? '' }}</div>
                        <div class="card-meta"><span>{{ $d['chapterCount'] ?? 0 }} Ep</span><span class="dot"></span><span>{{ $d['playCount'] ?? '' }}</span></div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif
@endsection
