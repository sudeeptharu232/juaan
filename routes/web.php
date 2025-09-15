<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Route;

use Carbon\Carbon;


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
Route::get('/events', function () {
    $events = json_decode(
        Setting::where('key', 'events')->value('value'),
        true
    );

    $today = Carbon::today();

    $upcoming = collect($events['event_list'] ?? [])->filter(function ($event) use ($today) {
        return Carbon::parse($event['date'])->isFuture() || Carbon::parse($event['date'])->isToday();
    });

    $past = collect($events['event_list'] ?? [])->filter(function ($event) use ($today) {
        return Carbon::parse($event['date'])->isPast();
    });
    // dd($events);
    return view('filament.pages.event', compact('events', 'upcoming', 'past'));
});
Route::get('/about', function () {
    $about = json_decode(
        Setting::where('key', 'about')->value('value'),
        true
    );
    // dd($about);
    return view('filament.pages.about', compact('about'));
});
Route::get('/join', function () {
    $join = json_decode(
        Setting::where('key', 'join')->value('value'),
        true
    );
    return view('filament.pages.join', compact('join'));
});
Route::get('/news', function () {
    $news = json_decode(
        Setting::where('key', 'news')->value('value'),
        true
    );
    // dd($news);
    return view('filament.pages.news', compact('news'));
});
Route::get('/alumni', function () {
    $alumni = json_decode(
        Setting::where('key', 'alumni')->value('value'),
        true
    );
    // dd($alumni);
    return view('filament.pages.alumni', compact('alumni'));
});
Route::get('/contact', function () {
    $contact = json_decode(
        Setting::where('key', 'contact')->value('value'),
        true
    );
    // dd($contact);
    return view('filament.pages.contact', compact('contact'));
});
Route::get('/publication', function () {
    $publications = json_decode(
        Setting::where('key', 'publications')->value('value'),
        true
    );
    // dd($publications);
    return view('filament.pages.publication', compact('publications'));
});
