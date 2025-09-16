<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

use Carbon\Carbon;
use Illuminate\Http\Request;

Route::get('/', function () {
    $home = json_decode(
        Setting::where('key', 'home')->value('value'),
        true
    );
    $about = json_decode(
        Setting::where('key', 'about')->value('value'),
        true
    );
    $publications = json_decode(
        Setting::where('key', 'publications')->value('value'),
        true
    );
    // dd($publications);
    $news = json_decode(
        Setting::where('key', 'news')->value('value'),
        true
    );
    $raw = Setting::where('key', 'homepage_banners')->value('value');
    $events = json_decode(
        Setting::where('key', 'events')->value('value'),
        true
    );
    $projectCategory = json_decode(
        Setting::where('key', 'project_category')->value('value'),
        true
    );
    // dd($projectCategory);
    $today = Carbon::today();

    $upcoming = collect($events['events'] ?? [])
        ->filter(fn($event) => Carbon::parse($event['date'])->isFuture())
        ->sortByDesc('date')
        ->take(3)->values();

    $past = collect($events['events'] ?? [])
        ->filter(fn($event) => Carbon::parse($event['date'])->isPast())
        ->sortByDesc('date')
        ->take(4)->values();
    // dd($upcoming,$past);
    $homepage_banners = json_decode($raw, true);
    // dd($news);
    if (is_string($homepage_banners)) {
        $homepage_banners = json_decode($homepage_banners, true);
    }
    // dd($homepage_banners);
    return view('filament/pages/page', compact('home', 'homepage_banners', 'news', 'past', 'upcoming', 'about','publications','projectCategory'));
});
Route::get('/events', function (Request $request) {
   $eventsData = json_decode(
        Setting::where('key', 'events')->value('value'),
        true
    );
    
    $allEvents = $eventsData['events'] ?? [];
    $perPage = 6; // Number of events per page
    $currentPage = $request->get('page', 1);
    $offset = ($currentPage - 1) * $perPage;
    
    // Get events for current page
    $events = array_slice($allEvents, $offset, $perPage);
    
    // Calculate pagination data
    $totalEvents = count($allEvents);
    $totalPages = ceil($totalEvents / $perPage);
    
    $pagination = [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'per_page' => $perPage,
        'total' => $totalEvents,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'prev_page' => $currentPage > 1 ? $currentPage - 1 : null,
        'next_page' => $currentPage < $totalPages ? $currentPage + 1 : null,
    ];
    
    $eventsData['events'] = $events;
    
    return view('filament.pages.event', compact('eventsData', 'pagination'));
});
Route::get('/about', function () {
    $about = json_decode(
        Setting::where('key', 'about')->value('value'),
        true
    );
    // dd($about);
    return view('filament.pages.about', compact('about'));
});

Route::get('/news', function (Request $request) {
    $newsData = json_decode(
        Setting::where('key', 'news')->value('value'),
        true
    );
    // dd($newsData);
    $allArticles = $newsData['articles'] ?? [];
    $perPage = 6; // Number of news articles per page
    $currentPage = $request->get('page', 1);
    $offset = ($currentPage - 1) * $perPage;
    
    // Get articles for current page
    $articles = array_slice($allArticles, $offset, $perPage);
    
    // Calculate pagination data
    $totalArticles = count($allArticles);
    $totalPages = ceil($totalArticles / $perPage);
    
    $pagination = [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'per_page' => $perPage,
        'total' => $totalArticles,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'prev_page' => $currentPage > 1 ? $currentPage - 1 : null,
        'next_page' => $currentPage < $totalPages ? $currentPage + 1 : null,
    ];
    
    $newsData['articles'] = $articles;
    
    return view('filament.pages.news', compact('newsData', 'pagination'));
});
Route::get('/news/{slug}', function ($slug) {
    $newsData = json_decode(Setting::where('key', 'news')->value('value'), true);

    $article = collect($newsData['articles'] ?? [])->firstWhere('slug', $slug);
// dd($article);
    if (!$article) {
        abort(404);
    }
        $articles = collect($newsData['articles'] ?? []);

        $related = $articles
        ->where('slug', '!=', $slug)
        ->sortByDesc('date')
        ->take(3);
    return view('filament.pages.single-news', compact('article','related'));
})->name('news.single');

Route::get('/publication/{slugs}', function ($slugs) {
    $newsData = json_decode(Setting::where('key', 'publications')->value('value'), true);

    $article = collect($newsData['publications'] ?? [])->firstWhere('slugs', $slugs);
// dd($article);
    if (!$article) {
        abort(404);
    }
        $articles = collect($newsData['publications'] ?? []);

        $related = $articles
        ->where('slugs', '!=', $slugs)
        // ->sortByDesc('date')
        ->take(3);
        // dd($newsData,$related);
    return view('filament.pages.single-publication', compact('article','related'));
})->name('publication.single');

Route::get('/event/{slug}', function ($slug) {
    $newsData = json_decode(Setting::where('key', 'events')->value('value'), true);
// dd($newsData);
    $article = collect($newsData['events'] ?? [])->firstWhere('slug', $slug);
// dd($article);
    if (!$article) {
        abort(404);
    }
        $articles = collect($newsData['events'] ?? []);

        $related = $articles
        ->where('slug', '!=', $slug)
        // ->sortByDesc('date')
        ->take(3);
        // dd($newsData,$related);
    return view('filament.pages.single-event', compact('article','related'));
})->name('event.single');

Route::get('/contact', function () {
    $contact = json_decode(
        Setting::where('key', 'contact')->value('value'),
        true
    );
    // dd($contact);
    return view('filament.pages.contact', compact('contact'));
});
Route::get('/publication', function (Request $request) {
    $publicationsData = json_decode(
        Setting::where('key', 'publications')->value('value'),
        true
    );
    
    $allPublications = $publicationsData['publications'] ?? [];
    $perPage = 6; // Number of publications per page
    $currentPage = $request->get('page', 1);
    $offset = ($currentPage - 1) * $perPage;
    
    // Get publications for current page
    $publications = array_slice($allPublications, $offset, $perPage);
    
    // Calculate pagination data
    $totalPublications = count($allPublications);
    $totalPages = ceil($totalPublications / $perPage);
    
    $pagination = [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'per_page' => $perPage,
        'total' => $totalPublications,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'prev_page' => $currentPage > 1 ? $currentPage - 1 : null,
        'next_page' => $currentPage < $totalPages ? $currentPage + 1 : null,
    ];
    
    $publicationsData['publications'] = $publications;
    
    return view('filament.pages.publication', compact('publicationsData', 'pagination'));
});
