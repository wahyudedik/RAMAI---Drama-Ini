<?php

namespace App\Http\Controllers;

use App\Services\TmdbService;
use App\Services\DramaboxService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DramaController extends Controller
{
    public function __construct(
        protected TmdbService $tmdb,
        protected DramaboxService $dramabox,
    ) {}

    /** Homepage: trending + popular + ongoing + completed + airing */
    public function index(): View
    {
        $trending = $this->tmdb->trending();
        $popular = $this->tmdb->discoverChinese();
        $ongoing = $this->tmdb->ongoing();
        $completed = $this->tmdb->completed();
        $airing = $this->tmdb->airingToday();
        $dramaboxHome = $this->dramabox->getHome();

        return view('pages.index', compact('trending', 'popular', 'ongoing', 'completed', 'airing', 'dramaboxHome'));
    }

    /** Search across TMDB + Dramabox */
    public function search(Request $request): View
    {
        $q = $request->input('q', '');
        $page = (int) $request->input('page', 1);
        $tmdbResults = [];
        $dramaboxResults = [];

        if ($q) {
            $tmdbResults = $this->tmdb->search($q, $page);
            $dramaboxResults = $this->dramabox->search($q);
        }

        return view('pages.search', compact('q', 'page', 'tmdbResults', 'dramaboxResults'));
    }

    /** TMDB drama detail */
    public function show(int $id): View
    {
        $drama = $this->tmdb->detail($id);
        $seasons = $drama['seasons'] ?? [];

        return view('pages.show', compact('drama', 'id'));
    }

    /** Season detail with episodes */
    public function season(int $id, int $seasonNum): View
    {
        $drama = $this->tmdb->detail($id);
        $season = $this->tmdb->season($id, $seasonNum);

        return view('pages.season', compact('drama', 'season', 'id', 'seasonNum'));
    }

    /** Watch episode via 2embed */
    public function watch(int $id, int $seasonNum, int $episodeNum): View
    {
        $drama = $this->tmdb->detail($id);
        $season = $this->tmdb->season($id, $seasonNum);
        $embedUrl = $this->tmdb->embedUrl($id, $seasonNum, $episodeNum);
        $episodes = $season['episodes'] ?? [];

        return view('pages.watch', compact('drama', 'season', 'embedUrl', 'id', 'seasonNum', 'episodeNum', 'episodes'));
    }

    /** Browse by genre */
    public function genres(): View
    {
        $genres = $this->tmdb->genres();
        return view('pages.genres', compact('genres'));
    }

    public function genre(int $genreId, Request $request): View
    {
        $page = (int) $request->input('page', 1);
        $data = $this->tmdb->byGenre($genreId, $page);
        $genres = $this->tmdb->genres();
        $current = collect($genres)->firstWhere('id', $genreId);

        return view('pages.genre', compact('data', 'genres', 'current', 'genreId', 'page'));
    }

    /** Popular page with pagination */
    public function popular(Request $request): View
    {
        $page = (int) $request->input('page', 1);
        $data = $this->tmdb->discoverChinese($page);
        return view('pages.list', ['data' => $data, 'title' => 'Drama Populer', 'page' => $page, 'route' => 'popular']);
    }

    /** Top rated */
    public function topRated(Request $request): View
    {
        $page = (int) $request->input('page', 1);
        $data = $this->tmdb->topRated($page);
        return view('pages.list', ['data' => $data, 'title' => 'Rating Tertinggi', 'page' => $page, 'route' => 'top-rated']);
    }

    /** Ongoing dramas */
    public function ongoing(Request $request): View
    {
        $page = (int) $request->input('page', 1);
        $data = $this->tmdb->ongoing($page);
        return view('pages.list', ['data' => $data, 'title' => 'Drama Ongoing', 'page' => $page, 'route' => 'ongoing']);
    }

    /** Completed dramas */
    public function completed(Request $request): View
    {
        $page = (int) $request->input('page', 1);
        $data = $this->tmdb->completed($page);
        return view('pages.list', ['data' => $data, 'title' => 'Drama Completed', 'page' => $page, 'route' => 'completed']);
    }

    /** Dramabox detail (short dramas) */
    public function dramaboxShow(string $bookId): View
    {
        $chapters = $this->dramabox->getChapters($bookId);
        $home = $this->dramabox->getHome();
        $drama = collect($home)->firstWhere('id', $bookId);
        if (!$drama) {
            $recommend = $this->dramabox->getRecommend();
            $drama = collect($recommend)->firstWhere('bookId', $bookId);
        }

        return view('pages.dramabox-show', compact('drama', 'chapters', 'bookId'));
    }

    /** Dramabox watch */
    public function dramaboxWatch(string $bookId, int $episode): View
    {
        $chapters = $this->dramabox->getChapters($bookId);
        $chapterList = $chapters['chapterList'] ?? [];
        $chapter = collect($chapterList)->firstWhere('chapterIndex', $episode);
        $videoUrl = $chapter ? $this->dramabox->getBestVideoUrl($chapter) : null;

        $home = $this->dramabox->getHome();
        $drama = collect($home)->firstWhere('id', $bookId);
        if (!$drama) {
            $recommend = $this->dramabox->getRecommend();
            $drama = collect($recommend)->firstWhere('bookId', $bookId);
        }

        return view('pages.dramabox-watch', compact('drama', 'chapter', 'chapterList', 'videoUrl', 'bookId', 'episode'));
    }
}
