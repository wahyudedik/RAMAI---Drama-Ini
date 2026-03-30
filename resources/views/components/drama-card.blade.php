@props(['href', 'cover' => '', 'title' => '', 'episodes' => 0, 'views' => '', 'badge' => '', 'badgeColor' => '#e63946'])

<a href="{{ $href }}" class="card">
    <div class="card-img">
        <img src="{{ $cover }}" alt="{{ $title }}" loading="lazy">
        <div class="card-overlay">
            <div class="card-play">
                <svg viewBox="0 0 24 24"><polygon points="8,5 20,12 8,19"/></svg>
            </div>
        </div>
        @if($badge)
            <span class="card-badge" style="background:{{ $badgeColor }}">{{ $badge }}</span>
        @endif
    </div>
    <div class="card-body">
        <div class="card-title">{{ $title }}</div>
        <div class="card-meta">
            @if($episodes)<span>{{ $episodes }} Ep</span>@endif
            @if($episodes && $views)<span class="dot"></span>@endif
            @if($views)<span>{{ $views }}</span>@endif
        </div>
    </div>
</a>
