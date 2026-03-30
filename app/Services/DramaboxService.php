<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class DramaboxService
{
    protected string $baseUrl = 'https://api.dracinsubindo.com';

    public function getHome(): array
    {
        return Cache::remember('db_home', 1800, function () {
            return Http::get("{$this->baseUrl}/api/home")->json()['data'] ?? [];
        });
    }

    public function getRecommend(): array
    {
        return Cache::remember('db_recommend', 1800, function () {
            return Http::get("{$this->baseUrl}/api/recommend")->json()['data'] ?? [];
        });
    }

    public function getVip(): array
    {
        return Cache::remember('db_vip', 1800, function () {
            $data = Http::get("{$this->baseUrl}/api/vip")->json()['data']['data'] ?? [];
            return $data['columnVoList'] ?? [];
        });
    }

    public function search(string $query): array
    {
        return Cache::remember('db_search_' . md5($query), 900, function () use ($query) {
            return Http::get("{$this->baseUrl}/api/search", ['keyword' => $query])->json()['data'] ?? [];
        });
    }

    public function getCategories(): array
    {
        return Cache::remember('db_categories', 86400, function () {
            return Http::get("{$this->baseUrl}/api/categories")->json()['data'] ?? [];
        });
    }

    public function getByCategory(int $categoryId): array
    {
        return Cache::remember("db_cat_{$categoryId}", 1800, function () use ($categoryId) {
            return Http::get("{$this->baseUrl}/api/category/{$categoryId}")->json()['data'] ?? [];
        });
    }

    public function getChapters(string $bookId): array
    {
        return Cache::remember("db_ch_{$bookId}", 3600, function () use ($bookId) {
            return Http::get("{$this->baseUrl}/api/chapters/{$bookId}")->json()['data'] ?? [];
        });
    }

    public function getStream(string $chapterId): array
    {
        return Cache::remember("db_stream_{$chapterId}", 1800, function () use ($chapterId) {
            return Http::get("{$this->baseUrl}/api/stream", ['chapterId' => $chapterId])->json()['data'] ?? [];
        });
    }

    public function getBestVideoUrl(array $chapter, int $quality = 720): ?string
    {
        $cdnList = $chapter['cdnList'] ?? [];
        if (empty($cdnList)) return null;

        $cdn = collect($cdnList)->firstWhere('isDefault', 1) ?? $cdnList[0];
        $videos = $cdn['videoPathList'] ?? [];
        if (empty($videos)) return null;

        $video = collect($videos)->firstWhere('quality', $quality)
            ?? collect($videos)->firstWhere('isDefault', 1)
            ?? $videos[0];

        return $video['videoPath'] ?? null;
    }
}
