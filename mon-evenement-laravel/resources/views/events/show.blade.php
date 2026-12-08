@extends('layouts.app')
@section('title',$event->title)
@section('breadcrumb','Détails')
@section('content')
<a class="back-link" href="{{ route('events.index') }}">← Retour aux événements</a>
<div class="detail-cover"><span class="cover-category">{{ $event->category?->name }}</span><span class="detail-star">✳</span></div>
<div class="detail-layout"><article><div class="eyebrow">RENCONTRE À VENIR</div><h1>{{ $event->title }}</h1><p class="intro">{{ $event->description }}</p></article><aside class="detail-info"><div><small>DATE</small><strong>{{ $event->event_date->translatedFormat('d F Y') }}</strong></div><div><small>HORAIRES</small><strong>{{ substr($event->start_time,0,5) }} – {{ substr($event->end_time,0,5) }}</strong></div><div><small>LIEU</small><strong>{{ $event->venue }}</strong></div><div><small>CAPACITÉ</small><strong>{{ $event->capacity }} participants</strong></div><div><small>ORGANISATEUR</small><strong>{{ $event->organizer_name }}</strong></div></aside></div>
@endsection