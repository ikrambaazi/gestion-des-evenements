<?php
namespace App\\Http\\Controllers;
use App\\Models\\Category;
use App\\Models\\Event;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\View\\View;
class EventController extends Controller
{
    public function index(): View
    {
        return view('events.index', ['events' => Event::with('category')->latest('event_date')->paginate(9)]);
    }
    public function create(): View
    {
        return view('events.create', ['categories' => Category::orderBy('name')->get()]);
    }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:180'],
            'description' => ['required','string','max:5000'],
            'category_id' => ['required','exists:categories,id'],
            'event_date' => ['required','date','after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['required','after:start_time'],
            'venue' => ['required','string','max:180'],
            'capacity' => ['required','integer','min:1','max:100000'],
        ]);
        $data['organizer_name'] = 'Équipe MonEvenement';
        Event::create($data);
        return redirect()->route('events.index')->with('success', 'Événement créé avec succès.');
    }
    public function show(Event $event): View
    {
        return view('events.show', ['event' => $event->load('category')]);
    }
}