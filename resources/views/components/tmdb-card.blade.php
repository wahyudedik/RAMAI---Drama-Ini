@php
    $title = $d['name'] ?? $d['original_name'] ?? '';
    $poster = !empty($d['poster_path']) ? "https://image.tmdb.org/t/p/w342{$d['poster_path']}" : '';
    $year = !empty($d['first_air_date']) ? substr($d['first_air_date'], 0, 4) : '';
    $rating = !empty($d['vote_average']) ? number_format($d['vote_average'], 1) : '';
@endphp
<a href="{{ route('drama.show', $d['id']) }}" class="card">
    <div class="card-img">
        <img src="{{ $poster }}" alt="{{ $title }}" loading="lazy">
        <div class="card-overlay"><div class="card-play"><svg viewBox="0 0 24 24"><polygon points="8,5 20,12 8,19"/></svg></div></div>
        @if($rating)<span class="card-badge" style="background:rgba(0,0,0,0.7)">⭐ {{ $rating }}</span>@endif
    </div>
    <div class="card-body">
        <div class="card-title">{{ $title }}</div>
        <div class="card-meta">
            @if($year)<span>{{ $year }}</span>@endif
        </div>
    </div>
</a>
