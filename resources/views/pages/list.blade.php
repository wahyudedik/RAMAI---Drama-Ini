@extends('layouts.app')
@section('title', $title)

@push('styles')
<style>
    .pagination { display: flex; gap: 8px; justify-content: center; margin-top: 24px; }
</style>
@endpush

@section('content')
    <h1 style="font-size:24px; font-weight:800; margin-bottom:24px;">{{ $title }}</h1>

    @if(!empty($data['results']))
        <div class="grid grid-wide">
            @foreach($data['results'] as $d)
                @include('components.tmdb-card', ['d' => $d])
            @endforeach
        </div>
        @if(($data['total_pages'] ?? 1) > 1)
            <div class="pagination">
                @if($page > 1)<a href="{{ route($route, ['page' => $page - 1]) }}" class="btn btn-secondary btn-sm">← Prev</a>@endif
                <span class="btn btn-secondary btn-sm" style="pointer-events:none;">{{ $page }} / {{ min($data['total_pages'], 500) }}</span>
                @if($page < ($data['total_pages'] ?? 1))<a href="{{ route($route, ['page' => $page + 1]) }}" class="btn btn-primary btn-sm">Next →</a>@endif
            </div>
        @endif
    @else
        <div class="empty"><div class="empty-icon">📺</div><p>Tidak ada drama ditemukan</p></div>
    @endif
@endsection
