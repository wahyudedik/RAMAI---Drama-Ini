@extends('layouts.app')

@php
    $title = $drama['name'] ?? '';
    $backdrop = !empty($drama['backdrop_path']) ? "https://image.tmdb.org/t/p/w1280{$drama['backdrop_path']}" : '';
    $poster = !empty($drama['poster_path']) ? "https://image.tmdb.org/t/p/w500{$drama['poster_path']}" : '';
    $overview = $drama['overview'] ?? '';
    $rating = $drama['vote_average'] ?? 0;
    $year = !empty($drama['first_air_date']) ? substr($drama['first_air_date'], 0, 4) : '';
    $genres = $drama['genres'] ?? [];
    $seasons = collect($drama['seasons'] ?? [])->where('season_number', '>', 0)->values();
    $cast = array_slice($drama['credits']['cast'] ?? [], 0, 12);
    $similar = array_slice($drama['similar']['results'] ?? [], 0, 8);
    $totalEps = $drama['number_of_episodes'] ?? 0;
    $status = $drama['status'] ?? '';
@endphp

@section('title', $title)

@push('styles')
<style>
    .detail-hero { position: relative; margin: -32px -24px 0; overflow: hidden; }
    .detail-bg { position: absolute; inset: 0; background: url('{{ $backdrop ?: $poster }}') center top/cover no-repeat; }
    .detail-bg::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to right, var(--bg) 30%, transparent 70%), linear-gradient(to top, var(--bg), transparent 60%); }
    .detail-inner { position: relative; z-index: 2; display: flex; gap: 32px; padding: 80px 24px 48px; max-width: 1320px; margin: 0 auto; }
    .detail-poster img { width: 240px; height: 360px; object-fit: cover; border-radius: 12px; box-shadow: 0 8px 40px rgba(0,0,0,0.5); }
    .detail-meta { flex: 1; }
    .detail-meta h1 { font-size: 32px; font-weight: 800; margin-bottom: 8px; line-height: 1.2; }
    .detail-sub { display: flex; align-items: center; gap: 12px; color: var(--text-3); font-size: 14px; margin-bottom: 16px; flex-wrap: wrap; }
    .detail-sub .rating-badge { background: var(--gold); color: #000; padding: 2px 10px; border-radius: 4px; font-weight: 700; font-size: 13px; }
    .detail-sub .status-badge { background: var(--surface-2); padding: 2px 10px; border-radius: 4px; font-size: 12px; color: var(--text-2); }
    .detail-overview { color: var(--text-2); font-size: 15px; line-height: 1.8; margin-bottom: 20px; max-width: 700px; }
    .detail-actions { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
    .seasons-list { margin-top: 8px; }
    .season-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-sm); margin-bottom: 8px; transition: var(--transition); }
    .season-item:hover { background: var(--surface-2); border-color: var(--text-3); }
    .season-item img { width: 60px; height: 90px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
    .season-item .s-info { flex: 1; }
    .season-item .s-name { font-weight: 600; font-size: 14px; }
    .season-item .s-meta { font-size: 12px; color: var(--text-3); margin-top: 2px; }
    .cast-row { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 14px; }
    .cast-item { text-align: center; }
    .cast-item img { width: 68px; height: 68px; border-radius: 50%; object-fit: cover; margin: 0 auto 6px; border: 2px solid var(--border); }
    .cast-item .c-name { font-size: 11px; color: var(--text-2); font-weight: 500; }
    .cast-item .c-char { font-size: 10px; color: var(--text-3); }
    @media (max-width: 768px) { .detail-inner { flex-direction: column; align-items: center; text-align: center; padding: 50px 20px 32px; } .detail-actions { justify-content: center; } .detail-sub { justify-content: center; } }
</style>
@endpush

@section('content')
    <div class="detail-hero">
        <div class="detail-bg"></div>
        <div class="detail-inner">
            <div class="detail-poster"><img src="{{ $poster }}" alt="{{ $title }}"></div>
            <div class="detail-meta">
                <h1>{{ $title }}</h1>
                <div class="detail-sub">
                    @if($rating)<span class="rating-badge">⭐ {{ number_format($rating, 1) }}</span>@endif
                    @if($year)<span>{{ $year }}</span>@endif
                    @if($totalEps)<span>{{ $totalEps }} Episode</span>@endif
                    @if($status)<span class="status-badge">{{ $status }}</span>@endif
                </div>
                @if(!empty($genres))
                    <div style="margin-bottom:14px">@foreach($genres as $g)<span class="tag">{{ $g['name'] }}</span> @endforeach</div>
                @endif
                <p class="detail-overview">{{ $overview }}</p>
                <div class="detail-actions">
                    @if($seasons->count())
                        <a href="{{ route('drama.watch', [$id, $seasons->first()['season_number'], 1]) }}" class="btn btn-primary">▶ Tonton Sekarang</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div style="max-width:1320px; margin:0 auto; padding:0 24px;">
        {{-- Seasons --}}
        @if($seasons->count())
        <div class="section">
            <h2 class="section-title">Season</h2>
            <div class="seasons-list">
                @foreach($seasons as $s)
                    <a href="{{ route('drama.season', [$id, $s['season_number']]) }}" class="season-item">
                        <img src="{{ !empty($s['poster_path']) ? "https://image.tmdb.org/t/p/w154{$s['poster_path']}" : $poster }}" alt="{{ $s['name'] }}">
                        <div class="s-info">
                            <div class="s-name">{{ $s['name'] }}</div>
                            <div class="s-meta">{{ $s['episode_count'] ?? 0 }} Episode · {{ !empty($s['air_date']) ? substr($s['air_date'], 0, 4) : '' }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Cast --}}
        @if(!empty($cast))
        <div class="section">
            <h2 class="section-title">Pemeran</h2>
            <div class="cast-row">
                @foreach($cast as $c)
                    <div class="cast-item">
                        <img src="{{ !empty($c['profile_path']) ? "https://image.tmdb.org/t/p/w185{$c['profile_path']}" : '' }}" alt="{{ $c['name'] }}" loading="lazy">
                        <div class="c-name">{{ $c['name'] }}</div>
                        <div class="c-char">{{ $c['character'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Similar --}}
        @if(!empty($similar))
        <div class="section">
            <h2 class="section-title">Drama Serupa</h2>
            <div class="grid">
                @foreach($similar as $d)
                    @include('components.tmdb-card', ['d' => $d])
                @endforeach
            </div>
        </div>
        @endif
    </div>
@endsection
