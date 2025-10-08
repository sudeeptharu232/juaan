<?php

use App\Models\Registration;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

use Carbon\Carbon;
use Illuminate\Http\Request;

Route::get('/', function () {
    $home = json_decode(
        Setting::where('key', 'gallery')->value('value'),
        true
    );
    $about = json_decode(
        Setting::where('key', 'about')->value('value'),
        true
    );

    // dd($publications);
    $newsData = json_decode(
        Setting::where('key', 'news')->value('value'),
        true
    );
    // dd($newsData);
    usort($newsData['articles'], function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

    // Get only the 3 latest
    $news = array_slice($newsData['articles'], 0, 3);
    $raw = Setting::where('key', 'homepage_banners')->value('value');
    $eventsData = json_decode(
        Setting::where('key', 'events')->value('value'),
        true
    );
   
    usort($eventsData['events'], function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

    // Get only the 3 latest
    $events = array_slice($eventsData['events'], 0, 3);

    // dd($events, $news);
    $homepage_banners = json_decode($raw, true);
    // dd($news);
    if (is_string($homepage_banners)) {
        $homepage_banners = json_decode($homepage_banners, true);
    }
    // dd($homepage_banners);
    return view('filament/pages/page', compact('home', 'homepage_banners', 'news', 'events'));
});
Route::get('/events', function (Request $request) {
    $eventsData = json_decode(
        Setting::where('key', 'events')->value('value'),
        true
    );
   
    usort($eventsData['events'], function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

    // Get only the 3 latest
    $latestEvents = array_slice($eventsData['events'], 0, 3);
    // dd($latestEvents,$eventsData);
    //     $eventsData['events'] = $events;
    return view('filament.pages.event', compact('latestEvents', 'eventsData'));
    // return view('filament.pages.event', compact('eventsData', 'pagination'));
});
Route::get('/about', function () {
    $about = json_decode(
        Setting::where('key', 'about')->value('value'),
        true
    );
    // dd($about);
    return view('filament.pages.about', compact('about'));
});
Route::get('/announcements', function (Request $request) {
    $announcementData = json_decode(
        Setting::where('key', 'announcements')->value('value'),
        true
    );
    // dd($newsData);
    usort($announcementData['announcements'], function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

    // Get only the 3 latest
    $latestannouncements = array_slice($announcementData['announcements'], 0, 3);
    // $newsData['articles'] = $articles;
    return view('filament.pages.announcements', compact('latestannouncements', 'announcementData'));
    // return view('filament.pages.news', compact('newsData', 'pagination'));
});
Route::get('announcement/{slug}', function ($slug) {
    $announcementData = json_decode(Setting::where('key', 'announcements')->value('value'), true);

    $announcement = collect($announcementData['announcements'] ?? [])->firstWhere('slug', $slug);
   
//    dd($announcement);
    return view('filament.pages.single-announcement', compact('announcement'));
})->name('announcement.single');

Route::get('/news', function (Request $request) {
    $newsData = json_decode(
        Setting::where('key', 'news')->value('value'),
        true
    );
    // dd($newsData);
    usort($newsData['articles'], function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

    // Get only the 3 latest
    $latestNews = array_slice($newsData['articles'], 0, 3);
    // $newsData['articles'] = $articles;
    return view('filament.pages.news', compact('latestNews', 'newsData'));
    // return view('filament.pages.news', compact('newsData', 'pagination'));
});
Route::get('/news/{slug}', function ($slug) {
    $newsData = json_decode(Setting::where('key', 'news')->value('value'), true);

    $news = collect($newsData['articles'] ?? [])->firstWhere('slug', $slug);
    // dd($news);
    if (!$news) {
        abort(404);
    }
   
    return view('filament.pages.single-news', compact('news'));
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
    return view('filament.pages.single-publication', compact('article', 'related'));
})->name('publication.single');

Route::get('/event/{slug}', function ($slug) {
    $newsData = json_decode(Setting::where('key', 'events')->value('value'), true);
    // dd($newsData);
    $event = collect($newsData['events'] ?? [])->firstWhere('slug', $slug);
    // dd($article);
    if (!$event) {
        abort(404);
    }

  
    return view('filament.pages.single-event', compact('event'));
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
Route::get('/members', function (Request $request) {
    $members = Registration::paginate(10);

    // dd($members);
    return view('filament.pages.members', compact('members'));
});
Route::get('/president-message', function (Request $request) {
    $message = json_decode(
        Setting::where('key', 'president_message')->value('value'),
        true
    );
    // dd($message);
    return view('filament.pages.president-message', compact('message'));
});
Route::get('/past-president', function (Request $request) {
     $presidents = json_decode(
        Setting::where('key', 'presidents')->value('value'),
        true
    );
    // dd($presidents);
    return view('filament.pages.past-president',compact('presidents'));
});
Route::get('/gallery', function (Request $request) {
    $galleries = json_decode(
        Setting::where('key', 'gallery')->value('value'),
        true
    );
    return view('filament.pages.gallery', compact('galleries'));
});
Route::get('/member-registration', function (Request $request) {
    $registration = json_decode(
        Setting::where('key', 'registration')->value('value'),
        true
    );
    return view('filament.pages.register', compact('registration'));
});

Route::get('/executive-members', function (Request $request) {
    $registration = json_decode(
        Setting::where('key', 'registration')->value('value'),
        true
    );
    return view('filament.pages.executive-members', compact('registration'));
});

Route::get('/document', function (Request $request) {
    $documents = json_decode(
        Setting::where('key', 'documents')->value('value'),
        true
    );

    // Sort by date (descending)
    usort($documents['documents'], function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

    // Take only 3 latest
    $latestDocuments = array_slice($documents['documents'], 0, 3);

    // Helper to format size
    $formatSize = function ($bytes) {
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)   return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)      return number_format($bytes / 1024, 2) . ' KB';
        if ($bytes > 1)          return $bytes . ' bytes';
        if ($bytes == 1)         return $bytes . ' byte';
        return '0 bytes';
    };

    // Attach file_type & file_size to each document
    foreach ($documents['documents'] as &$doc) {
        $doc['file_type'] = pathinfo($doc['file'], PATHINFO_EXTENSION);

        // If you store in storage/app/public
        $path = storage_path('app/public/' . $doc['file']);
        $doc['file_size'] = file_exists($path) ? $formatSize(filesize($path)) : 'N/A';
    }

    return view('filament.pages.document', compact('documents', 'latestDocuments'));
});

Route::get('/imanishi', function (Request $request) {
    $documents = json_decode(
        Setting::where('key', 'imanishi')->value('value'),
        true
    );

    // Sort by date (descending)
    usort($documents['imanishi'], function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

    // Take only 3 latest
    $latestDocuments = array_slice($documents['imanishi'], 0, 3);

    // Helper to format size
    $formatSize = function ($bytes) {
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)   return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)      return number_format($bytes / 1024, 2) . ' KB';
        if ($bytes > 1)          return $bytes . ' bytes';
        if ($bytes == 1)         return $bytes . ' byte';
        return '0 bytes';
    };

    // Attach file_type & file_size to each document
    foreach ($documents['imanishi'] as &$doc) {
        $doc['file_type'] = pathinfo($doc['file'], PATHINFO_EXTENSION);

        // If you store in storage/app/public
        $path = storage_path('app/public/' . $doc['file']);
        $doc['file_size'] = file_exists($path) ? $formatSize(filesize($path)) : 'N/A';
    }
    // dd($documents,$latestDocuments);
    return view('filament.pages.imanishi', compact('documents', 'latestDocuments'));
});
Route::get('/member-benefits', function (Request $request) {
    $benefits = json_decode(
        Setting::where('key', 'benefits')->value('value'),
        true
    );
    $terms = json_decode(
        Setting::where('key', 'terms_conditions')->value('value'),
        true
    );
    // dd($benefits,$terms);
    return view('filament.pages.member-benefits', compact('benefits', 'terms'));
});
