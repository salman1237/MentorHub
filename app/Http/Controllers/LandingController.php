<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\PageContent;
use App\Models\Event;
use App\Models\Activity;
use App\Models\News;
use App\Models\Service;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $mentors = Mentor::where('is_active', true)
            ->orderBy('display_order')
            ->get();
        
        $pageContents = PageContent::all()->keyBy('section_key');
        
        $events = Event::where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('event_date')
            ->get();
        
        $activities = Activity::where('is_active', true)
            ->orderBy('display_order')
            ->get();
        
        $news = News::where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $services = Service::where('is_active', true)
            ->orderBy('display_order')
            ->get();
        
        return view('landing', compact('mentors', 'pageContents', 'events', 'activities', 'news', 'services'));
    }
}
