<?php
use Illuminate\\Support\\Facades\\Artisan;
Artisan::command('about-project', function () { $this->comment('MonEvenement — plateforme de gestion des événements.'); })->purpose('Afficher les informations du projet');