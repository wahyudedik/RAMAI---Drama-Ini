@extends('layouts.app')
@section('title', ($current['name'] ?? 'Genre') . ' — Drama China')

@push('styles')
<style>
    .filter-bar { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 28px; padding-bottom: 20px; border-bottom: 1px solid var(--border); }
    .filter-chip { padding: 6px 16px; background: var(--surface); border: 1px solid var(--border); border-radius: 20px; font-size: 12px; font-weight: 500; color: var(--text-3); transition: var(--transition); }
    .filter-chip:hover { background: var(--surface-2); color: var(--text); border-color: var(--text-3); }
    .filter-chip.active { background: var(--accent); border-color: var(--accent); color: #fff; }
    .pagination { display: flex; gap: 8px; justify-content: center; margin-top: 24px; }
</style>
@endpush

@section('content')
    <h1 style="font-size:24px; font-weight:800; margin-bottom:16px;">{{ $current['name'] ?? 'Genre' }}</h1>

    <div class="filter-bar">
        @foreach($genres as $g)
            <a href="{{ route('genre', $g['id']) }}" class="filter-chip {{ $g['id'] == $genreId ? 'active' : '' }}">{{ $g['name'] }}</a>
        @endforeach
    </div>

    @if(!empty($data['results']))
        <div class="grid">
            @foreach($data['results'] as $d)
                @include('components.tmdb-card', ['d' => $d])
            @endforeach
        </div>
        @if(($data['total_pages'] ?? 1) > 1)
            <div class="pagination">
                @if($page > 1)<a href="{{ route('genre', ['genreId' => $genreId, 'page' => $page - 1]) }}" class="btn btn-secondary btn-sm">← Prev</a>@endif
                <span class="btn btn-secondary btn-sm" style="pointer-events:none;">{{ $page }} / {{ $data['total_pages'] }}</span>
                @if($page < ($data['total_pages'] ?? 1))<a href="{{ route('genre', ['genreId' => $genreId, 'page' => $page + 1]) }}" class="btn btn-primary btn-sm">Next →</a>@endif
            </div>
        @endif
    @else
        <div class="empty"><div class="empty-icon">📂</div><p>Belum ada drama di genre ini</p></div>
    @endif
@endsection
