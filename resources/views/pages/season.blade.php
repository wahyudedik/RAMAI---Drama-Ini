@extends('layouts.app')

@php
    $title = $drama['name'] ?? '';
    $sName = $season['name'] ?? "Season {$seasonNum}";
    $episodes = $season['episodes'] ?? [];
    $poster = !empty($season['poster_path']) ? "https://image.tmdb.org/t/p/w500{$season['poster_path']}" : (!empty($drama['poster_path']) ? "https://image.tmdb.org/t/p/w500{$drama['poster_path']}" : '');
@endphp

@section('title', "{$title} — {$sName}")

@push('styles')
<style>
    .season-header { display: flex; gap: 24px; margin-bottom: 32px; }
    .season-header img { width: 160px; height: 240px; object-fit: cover; border-radius: 10px; flex-shrink: 0; }
    .season-info h1 { font-size: 24px; font-weight: 800; margin-bottom: 4px; }
    .season-info .sub { color: var(--text-3); font-size: 14px; margin-bottom: 12px; }
    .season-info .overview { color: var(--text-2); font-size: 14px; line-height: 1.8; }
    .ep-list { display: flex; flex-direction: column; gap: 8px; }
    .ep-row { display: flex; align-items: center; gap: 16px; padding: 14px 18px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-sm); transition: var(--transition); }
    .ep-row:hover { background: var(--surface-2); border-color: var(--accent); }
    .ep-row img { width: 120px; height: 68px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
    .ep-row .ep-num { font-size: 14px; font-weight: 700; color: var(--accent); min-width: 32px; }
    .ep-row .ep-info { flex: 1; }
    .ep-row .ep-title { font-size: 14px; font-weight: 600; }
    .ep-row .ep-meta { font-size: 12px; color: var(--text-3); margin-top: 2px; }
    @media (max-width: 768px) { .season-header { flex-direction: column; align-items: center; text-align: center; } .ep-row img { display: none; } }
</style>
@endpush

@section('content')
    <div class="season-header">
        <img src="{{ $poster }}" alt="{{ $sName }}">
        <div class="season-info">
            <a href="{{ route('drama.show', $id) }}" style="color:var(--accent); font-size:13px;">← {{ $title }}</a>
            <h1>{{ $sName }}</h1>
            <div class="sub">{{ count($episodes) }} Episode</div>
            @if(!empty($season['overview']))<p class="overview">{{ $season['overview'] }}</p>@endif
        </div>
    </div>

    @if(!empty($episodes))
    <div class="section">
        <h2 class="section-title">Episode</h2>
        <div class="ep-list">
            @foreach($episodes as $ep)
                <a href="{{ route('drama.watch', [$id, $seasonNum, $ep['episode_number']]) }}" class="ep-row">
                    <span class="ep-num">{{ $ep['episode_number'] }}</span>
                    @if(!empty($ep['still_path']))
                        <img src="https://image.tmdb.org/t/p/w300{{ $ep['still_path'] }}" alt="" loading="lazy">
                    @endif
                    <div class="ep-info">
                        <div class="ep-title">{{ $ep['name'] ?? "Episode {$ep['episode_number']}" }}</div>
                        <div class="ep-meta">
                            @if(!empty($ep['air_date'])){{ $ep['air_date'] }}@endif
                            @if(!empty($ep['runtime'])) · {{ $ep['runtime'] }} menit @endif
                            @if(!empty($ep['vote_average'])) · ⭐ {{ number_format($ep['vote_average'], 1) }} @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif
@endsection
