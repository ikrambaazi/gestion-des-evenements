@extends('layouts.app')
@section('title','Créer un événement')
@section('breadcrumb','Créer un événement')
@section('content')
<div class="page-title-row"><div><div class="eyebrow">FAITES PLACE AUX RENCONTRES</div><h1>Créer un <em>événement.</em></h1><p class="intro">Quelques informations suffisent pour donner vie à votre idée.</p></div></div>
<form class="form-card" method="POST" action="{{ route('events.store') }}">@csrf
@if($errors->any())<div class="form-errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="form-section-title"><span>01</span><div><strong>Les essentiels</strong><small>Présentez votre événement à la communauté.</small></div></div>
<div class="form-grid"><label class="field full">Titre de l’événement<input name="title" value="{{ old('title') }}" placeholder="Ex. Forum entreprises & innovation" required></label><label class="field">Catégorie<select name="category_id" required><option value="">Choisir une catégorie</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id')==$category->id)>{{ $category->name }}</option>@endforeach</select></label><label class="field">Lieu<input name="venue" value="{{ old('venue') }}" placeholder="Ex. Amphithéâtre ENSAJ" required></label><label class="field full">Description<textarea name="description" rows="4" placeholder="Décrivez le programme, les objectifs et le public concerné..." required>{{ old('description') }}</textarea></label></div>
<div class="form-section-title"><span>02</span><div><strong>Planification</strong><small>Définissez la date et les horaires.</small></div></div>
<div class="form-grid"><label class="field">Date<input type="date" name="event_date" min="{{ now()->toDateString() }}" value="{{ old('event_date') }}" required></label><label class="field">Capacité maximale<input type="number" name="capacity" min="1" value="{{ old('capacity',100) }}" required></label><label class="field">Heure de début<input type="time" name="start_time" value="{{ old('start_time') }}" required></label><label class="field">Heure de fin<input type="time" name="end_time" value="{{ old('end_time') }}" required></label></div>
<div class="form-actions"><a class="btn-quiet" href="{{ route('events.index') }}">Annuler</a><button class="btn-primary" type="submit">Publier l’événement ↗</button></div>
</form>
@endsection