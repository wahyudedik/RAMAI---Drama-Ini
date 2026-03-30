@extends('layouts.app')

@php
    $name = $drama['name'] ?? $drama['bookName'] ?? 'Drama';
    $epName = $chapter['chapterName'] ?? 'Episode ' . ($episode + 1);
    $prev = $episode - 1;
    $next = $episode + 1;
    $max = count($chapterList) - 1;
@endphp

@section('title', "{$name} — {$epName}")

@push('styles')
<style>
    .watch-layout { max-width: 960px; margin: 0 auto; }
    .video-wrapper { background: #000; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 40px rgba(0,0,0,0.6); }
    .video-wrapper video { width: 100%; display: block; max-height: 540px; }
    .no-video { padding: 120px 20px; text-align: center; color: var(--text-3); background: var(--surface); border-radius: 12px; }
    .watch-header { margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
    .watch-header .left .ep-label { color: var(--accent); font-size: 13px; font-weight: 600; }
    .watch-header .left h1 { font-size: 20px; font-weight: 700; margin-top: 2px; }
    .watch-nav { display: flex; gap: 8px; }
    .ep-panel { margin-top: 28px; background: var(--surface); border-radius: var(--radius); padding: 20px; }
    .ep-panel h3 { font-size: 14px; font-weight: 600; color: var(--text-2); margin-bottom: 14px; }
    .ep-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(72px, 1fr)); gap: 6px; }
    .ep-chip { display: flex; align-items: center; justify-content: center; padding: 9px 6px; background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--text-3); font-size: 12px; font-weight: 500; transition: var(--transition); }
    .ep-chip:hover { background: var(--surface-3); color: var(--text); }
    .ep-chip.active { background: var(--accent); border-color: var(--accent); color: #fff; }
</style>
@endpush

@section('content')
    <div class="watch-layout">
        @if($videoUrl)
            <div class="video-wrapper"><video controls autoplay><source src="{{ $videoUrl }}" type="video/mp4"></video></div>
        @else
            <div class="no-video"><p>⚠ Video tidak tersedia untuk episode ini</p></div>
        @endif

        <div class="watch-header">
            <div class="left">
                <div class="ep-label">{{ $epName }}</div>
                <h1>{{ $name }}</h1>
            </div>
            <div class="watch-nav">
                @if($prev >= 0)<a href="{{ route('short.watch', [$bookId, $prev]) }}" class="btn btn-secondary btn-sm">← Prev</a>@endif
                <a href="{{ route('short.show', $bookId) }}" class="btn btn-secondary btn-sm">📋 List</a>
                @if($next <= $max)<a href="{{ route('short.watch', [$bookId, $next]) }}" class="btn btn-primary btn-sm">Next →</a>@endif
            </div>
        </div>

        <div class="ep-panel">
            <h3>Semua Episode ({{ count($chapterList) }})</h3>
            <div class="ep-grid">
                @foreach($chapterList as $ch)
                    <a href="{{ route('short.watch', [$bookId, $ch['chapterIndex']]) }}" class="ep-chip {{ $ch['chapterIndex'] == $episode ? 'active' : '' }}">
                        {{ $ch['chapterName'] ?? 'EP ' . ($ch['chapterIndex'] + 1) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
