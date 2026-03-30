@extends('layouts.app')
@section('title', $q ? "Hasil: {$q}" : 'Cari Drama China')

@push('styles')
<style>
    .search-hero { text-align: center; padding: 20px 0 36px; }
    .search-hero h1 { font-size: 26px; font-weight: 800; margin-bottom: 8px; }
    .search-hero p { color: var(--text-3); font-size: 14px; margin-bottom: 24px; }
    .search-bar { max-width: 560px; margin: 0 auto; display: flex; gap: 10px; }
    .search-bar input { flex: 1; padding: 14px 20px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); color: #fff; font-size: 15px; font-family: inherit; outline: none; transition: var(--transition); }
    .search-bar input:focus { border-color: var(--accent); }
    .source-label { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: var(--surface-2); border-radius: 20px; font-size: 11px; color: var(--text-2); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .pagination { display: flex; gap: 8px; justify-content: center; margin-top: 24px; }
</style>
@endpush

@section('content')
    <div class="search-hero">
        <h1>Cari Drama China</h1>
        <p>Cari dari ribuan drama China di TMDB dan Dramabox</p>
        <form action="{{ route('search') }}" method="GET" class="search-bar">
            <input type="text" name="q" value="{{ $q }}" placeholder="Ketik judul drama..." autofocus>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    @if($q)
        @if(!empty($tmdbResults['results']))
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Hasil dari TMDB</h2>
                    <span class="source-label">{{ $tmdbResults['total_results'] ?? 0 }} hasil</span>
                </div>
                <div class="grid">
                    @foreach($tmdbResults['results'] as $d)
                        @include('components.tmdb-card', ['d' => $d])
                    @endforeach
                </div>
                @if(($tmdbResults['total_pages'] ?? 1) > 1)
                    <div class="pagination">
                        @if($page > 1)<a href="{{ route('search', ['q' => $q, 'page' => $page - 1]) }}" class="btn btn-secondary btn-sm">← Prev</a>@endif
                        <span class="btn btn-secondary btn-sm" style="pointer-events:none;">{{ $page }} / {{ $tmdbResults['total_pages'] }}</span>
                        @if($page < ($tmdbResults['total_pages'] ?? 1))<a href="{{ route('search', ['q' => $q, 'page' => $page + 1]) }}" class="btn btn-primary btn-sm">Next →</a>@endif
                    </div>
                @endif
            </div>
        @endif

        @if(!empty($dramaboxResults))
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Short Drama</h2>
                    <span class="source-label">Dramabox</span>
                </div>
                <div class="grid">
                    @foreach($dramaboxResults as $d)
                        @php $dbId = $d['bookId'] ?? $d['id'] ?? ''; @endphp
                        <x-drama-card :href="route('short.show', $dbId)" :cover="$d['coverWap'] ?? $d['cover'] ?? ''" :title="$d['bookName'] ?? $d['name'] ?? ''" :episodes="$d['chapterCount'] ?? 0" />
                    @endforeach
                </div>
            </div>
        @endif

        @if(empty($tmdbResults['results']) && empty($dramaboxResults))
            <div class="empty"><div class="empty-icon">🔍</div><p>Tidak ada hasil untuk "{{ $q }}"</p></div>
        @endif
    @endif
@endsection
