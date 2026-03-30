@extends('layouts.app')

@php
    $title = $drama['name'] ?? '';
    $epData = collect($episodes)->firstWhere('episode_number', $episodeNum);
    $epTitle = $epData['name'] ?? "Episode {$episodeNum}";
    $prev = $episodeNum - 1;
    $next = $episodeNum + 1;
    $maxEp = count($episodes);
@endphp

@section('title', "{$title} S{$seasonNum}E{$episodeNum}")

@push('styles')
<style>
    .watch-layout { max-width: 1000px; margin: 0 auto; }
    .video-frame { position: relative; width: 100%; padding-top: 56.25%; background: #000; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 40px rgba(0,0,0,0.6); }
    .video-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: none; }
    .watch-header { margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
    .watch-header .left .ep-label { color: var(--accent); font-size: 13px; font-weight: 600; }
    .watch-header .left h1 { font-size: 20px; font-weight: 700; margin-top: 2px; }
    .watch-header .left .ep-sub { color: var(--text-3); font-size: 13px; margin-top: 4px; }
    .watch-nav { display: flex; gap: 8px; flex-shrink: 0; }
    .ep-panel { margin-top: 28px; background: var(--surface); border-radius: var(--radius); padding: 20px; }
    .ep-panel h3 { font-size: 14px; font-weight: 600; color: var(--text-2); margin-bottom: 14px; }
    .ep-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 6px; }
    .ep-chip { display: flex; align-items: center; justify-content: center; padding: 10px 6px; background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--text-3); font-size: 13px; font-weight: 500; transition: var(--transition); }
    .ep-chip:hover { background: var(--surface-3); color: var(--text); border-color: var(--text-3); }
    .ep-chip.active { background: var(--accent); border-color: var(--accent); color: #fff; }
</style>
@endpush

@section('content')
    <div class="watch-layout">
        <div class="video-frame">
            <iframe src="{{ $embedUrl }}" allowfullscreen allow="autoplay; encrypted-media"></iframe>
        </div>

        <div class="watch-header">
            <div class="left">
                <div class="ep-label">Season {{ $seasonNum }} · Episode {{ $episodeNum }}</div>
                <h1>{{ $title }}</h1>
                <div class="ep-sub">{{ $epTitle }}</div>
            </div>
            <div class="watch-nav">
                @if($prev >= 1)
                    <a href="{{ route('drama.watch', [$id, $seasonNum, $prev]) }}" class="btn btn-secondary btn-sm">← Prev</a>
                @endif
                <a href="{{ route('drama.season', [$id, $seasonNum]) }}" class="btn btn-secondary btn-sm">📋 List</a>
                @if($next <= $maxEp)
                    <a href="{{ route('drama.watch', [$id, $seasonNum, $next]) }}" class="btn btn-primary btn-sm">Next →</a>
                @endif
            </div>
        </div>

        <div class="ep-panel">
            <h3>Season {{ $seasonNum }} — {{ count($episodes) }} Episode</h3>
            <div class="ep-grid">
                @foreach($episodes as $ep)
                    <a href="{{ route('drama.watch', [$id, $seasonNum, $ep['episode_number']]) }}"
                       class="ep-chip {{ $ep['episode_number'] == $episodeNum ? 'active' : '' }}">
                        EP {{ $ep['episode_number'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
