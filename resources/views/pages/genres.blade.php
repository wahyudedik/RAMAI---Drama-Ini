@extends('layouts.app')
@section('title', 'Genre Drama China')

@push('styles')
<style>
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 24px; font-weight: 800; margin-bottom: 6px; }
    .page-header p { color: var(--text-3); font-size: 14px; }
    .genre-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; }
    .genre-item { display: flex; align-items: center; gap: 12px; padding: 16px 20px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); transition: var(--transition); }
    .genre-item:hover { background: var(--surface-2); border-color: var(--accent); transform: translateY(-2px); }
    .genre-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--accent), #ff6b6b); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .genre-name { font-size: 14px; font-weight: 600; color: var(--text); }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Genre Drama China</h1>
        <p>Jelajahi drama berdasarkan genre favoritmu</p>
    </div>
    <div class="genre-grid">
        @foreach($genres as $g)
            <a href="{{ route('genre', $g['id']) }}" class="genre-item">
                <div class="genre-icon">🎭</div>
                <div class="genre-name">{{ $g['name'] }}</div>
            </a>
        @endforeach
    </div>
@endsection
