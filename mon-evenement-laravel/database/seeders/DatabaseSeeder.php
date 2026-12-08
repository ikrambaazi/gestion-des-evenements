<?php
namespace Database\\Seeders;
use App\\Models\\Category;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Str;
class DatabaseSeeder extends Seeder
{
    public function run(): void {
        foreach (['Conférences','Forums','Formations','Séminaires','Ateliers','Réunions','Activités culturelles','Journées portes ouvertes'] as $name) {
            Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'color' => '#7957E8']);
        }
    }
}