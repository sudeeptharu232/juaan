<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Route;

use Carbon\Carbon;


Route::get('/', function () {
      $home = json_decode(
    Setting::where('key', 'home')->value('value'),
    true
);
      $homeb = json_decode(
    Setting::where('key', 'homepage_banners')->value('value'),
    true
);
// dd($homeb);
    return view('filament/pages/page',compact('home','homeb'));
});
Route::get('/events',function(){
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
return view('filament.pages.event',compact('events','upcoming','past'));
});
Route::get('/about',function(){
    $about = json_decode(
    Setting::where('key', 'about')->value('value'),
    true
);
// dd($about);
return view('filament.pages.about',compact('about'));
});
Route::get('/join',function(){
    $join = json_decode(
    Setting::where('key', 'join')->value('value'),
    true
);
return view('filament.pages.join',compact('join'));
});
Route::get('/news',function(){
     $news = json_decode(
    Setting::where('key', 'news')->value('value'),
    true
);
// dd($news);
return view('filament.pages.news',compact('news'));
});
Route::get('/alumni',function(){
     $alumni = json_decode(
    Setting::where('key', 'alumni')->value('value'),
    true
);
// dd($alumni);
return view('filament.pages.alumni',compact('alumni'));
});
Route::get('/contact',function(){
      $contact = json_decode(
    Setting::where('key', 'contact')->value('value'),
    true
);
// dd($contact);
return view('filament.pages.contact',compact('contact'));
});
Route::get('/publication',function(){
//       $contact = json_decode(
//     Setting::where('key', 'contact')->value('value'),
//     true
// );
// dd($contact);
return view('filament.pages.publication');
});
