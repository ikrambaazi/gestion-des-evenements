@extends('layouts.app')
@section('title','Événements')
@section('breadcrumb','Événements')
@section('content')
<div class="page-title-row"><div><div class="eyebrow">LE PROGRAMME DE VOTRE COMMUNAUTÉ</div><h1>Événements <em>& rencontres.</em></h1><p class="intro">Retrouvez les conférences, forums, formations et moments à partager.</p></div><a class="btn-primary" href="{{ route('events.create') }}">＋ Nouvel événement</a></div>
<div class="event-grid listing-grid">
@forelse($events as $event)
<article class="event-card"><div class="event-cover cover-{{ $loop->iteration % 3 }}"><span class="cover-category">{{ $event->category?->name }}</span><span class="cover-symbol">✦</span></div><div class="event-body"><div class="event-date">{{ $event->event_date->translatedFormat('d M Y') }} · {{ substr($event->start_time,0,5) }}</div><h3>{{ $event->title }}</h3><p class="event-venue">⌖ &nbsp; {{ $event->venue }}</p><div class="event-foot"><span>{{ $event->capacity }} places</span><a href="{{ route('events.show',$event) }}">Voir détails ↗</a></div></div></article>
@empty<div class="empty-state"><h3>Aucun événement pour le moment</h3><p>Ajoutez votre premier événement.</p></div>@endforelse
</div><div class="pagination">{{ $events->links() }}</div>
@endsection