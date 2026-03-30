<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TmdbService
{
    protected string $key;
    protected string $base;
    protected string $img;

    public function __construct()
    {
        $this->key = config('services.tmdb.api_key') ?? '';
        $this->base = 'https://api.themoviedb.org/3';
        $this->img = 'https://image.tmdb.org/t/p';
    }

    /** Discover Chinese dramas with sorting */
    public function discoverChinese(int $page = 1, string $sort = 'popularity.desc'): array
    {
        return Cache::remember("tmdb_cn_{$sort}_{$page}", 1800, function () use ($page, $sort) {
            return Http::get("{$this->base}/discover/tv", [
                'api_key' => $this->key,
                'with_origin_country' => 'CN',
                'sort_by' => $sort,
                'page' => $page,
                'language' => 'id-ID',
            ])->json() ?? [];
        });
    }

    /** Trending Chinese dramas this week */
    public function trending(int $page = 1): array
    {
        return Cache::remember("tmdb_cn_trend_{$page}", 1800, function () use ($page) {
            $data = Http::get("{$this->base}/trending/tv/week", [
                'api_key' => $this->key,
                'page' => $page,
                'language' => 'id-ID',
            ])->json();
            // Filter only Chinese
            if (!empty($data['results'])) {
                $data['results'] = array_values(array_filter($data['results'], fn($d) =>
                    in_array('CN', $d['origin_country'] ?? [])
                ));
            }
            return $data ?? [];
        });
    }

    /** Top rated Chinese dramas */
    public function topRated(int $page = 1): array
    {
        return $this->discoverChinese($page, 'vote_average.desc');
    }

    /** Airing today Chinese dramas */
    public function airingToday(int $page = 1): array
    {
        return Cache::remember("tmdb_cn_airing_{$page}", 900, function () use ($page) {
            $data = Http::get("{$this->base}/tv/airing_today", [
                'api_key' => $this->key,
                'page' => $page,
                'language' => 'id-ID',
            ])->json();
            if (!empty($data['results'])) {
                $data['results'] = array_values(array_filter($data['results'], fn($d) =>
                    in_array('CN', $d['origin_country'] ?? [])
                ));
            }
            return $data ?? [];
        });
    }

    /** Search Chinese dramas */
    public function search(string $query, int $page = 1): array
    {
        return Cache::remember("tmdb_cn_search_" . md5($query) . "_{$page}", 1800, function () use ($query, $page) {
            return Http::get("{$this->base}/search/tv", [
                'api_key' => $this->key,
                'query' => $query,
                'page' => $page,
                'language' => 'id-ID',
            ])->json() ?? [];
        });
    }

    /** Get TV show detail */
    public function detail(int $id): array
    {
        return Cache::remember("tmdb_tv_{$id}", 3600, function () use ($id) {
            $data = Http::get("{$this->base}/tv/{$id}", [
                'api_key' => $this->key,
                'language' => 'id-ID',
                'append_to_response' => 'credits,videos,images,external_ids,recommendations,similar',
            ])->json();
            if (empty($data['imdb_id']) && !empty($data['external_ids']['imdb_id'])) {
                $data['imdb_id'] = $data['external_ids']['imdb_id'];
            }
            return $data ?? [];
        });
    }

    /** Get season detail with episodes */
    public function season(int $tvId, int $seasonNum): array
    {
        return Cache::remember("tmdb_season_{$tvId}_{$seasonNum}", 3600, function () use ($tvId, $seasonNum) {
            return Http::get("{$this->base}/tv/{$tvId}/season/{$seasonNum}", [
                'api_key' => $this->key,
                'language' => 'id-ID',
            ])->json() ?? [];
        });
    }

    /** Get genres for TV */
    public function genres(): array
    {
        return Cache::remember('tmdb_genres_tv', 86400, function () {
            return Http::get("{$this->base}/genre/tv/list", [
                'api_key' => $this->key,
                'language' => 'id-ID',
            ])->json()['genres'] ?? [];
        });
    }

    /** Discover by genre */
    public function byGenre(int $genreId, int $page = 1): array
    {
        return Cache::remember("tmdb_cn_genre_{$genreId}_{$page}", 1800, function () use ($genreId, $page) {
            return Http::get("{$this->base}/discover/tv", [
                'api_key' => $this->key,
                'with_origin_country' => 'CN',
                'with_genres' => $genreId,
                'sort_by' => 'popularity.desc',
                'page' => $page,
                'language' => 'id-ID',
            ])->json() ?? [];
        });
    }

    /** Ongoing Chinese dramas (Returning Series) */
    public function ongoing(int $page = 1): array
    {
        return Cache::remember("tmdb_cn_ongoing_{$page}", 1800, function () use ($page) {
            return Http::get("{$this->base}/discover/tv", [
                'api_key' => $this->key,
                'with_origin_country' => 'CN',
                'with_status' => '0',
                'sort_by' => 'popularity.desc',
                'page' => $page,
                'language' => 'id-ID',
            ])->json() ?? [];
        });
    }

    /** Completed Chinese dramas (Ended) */
    public function completed(int $page = 1): array
    {
        return Cache::remember("tmdb_cn_completed_{$page}", 1800, function () use ($page) {
            return Http::get("{$this->base}/discover/tv", [
                'api_key' => $this->key,
                'with_origin_country' => 'CN',
                'with_status' => '3|4',
                'sort_by' => 'popularity.desc',
                'page' => $page,
                'language' => 'id-ID',
            ])->json() ?? [];
        });
    }

    /** Image URL helper */
    public function imageUrl(?string $path, string $size = 'w500'): ?string
    {
        return $path ? "{$this->img}/{$size}{$path}" : null;
    }

    /** Embed URL for streaming */
    public function embedUrl(int $tmdbId, ?int $season = null, ?int $episode = null): string
    {
        if ($season !== null && $episode !== null) {
            return "https://www.2embed.stream/embed/tv/{$tmdbId}/{$season}/{$episode}";
        }
        return "https://www.2embed.stream/embed/tv/{$tmdbId}/1/1";
    }
}
