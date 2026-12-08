<?php
namespace App\\Http\\Controllers;
use App\\Models\\Event;
use Illuminate\\View\\View;
class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'eventsCount' => Event::count(),
            'upcomingCount' => Event::whereDate('event_date', '>=', now()->toDateString())->count(),
            'events' => Event::with('category')->orderBy('event_date')->limit(4)->get(),
        ]);
    }
}