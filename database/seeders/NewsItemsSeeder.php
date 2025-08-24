<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NewsItem;

class NewsItemsSeeder extends Seeder
{
    public function run(): void
    {
        NewsItem::updateOrCreate(
            ['title' => 'Nieuwe collectie: tijdloze basics & statement pieces'],
            [
                'content' => 'We lanceren onze nieuwe collectie met comfortabele basics en verfijnde statement pieces. '
                    .'Verwacht zachte materialen, doordachte details en tijdloze kleuren die je makkelijk kunt combineren. '
                    .'Onze eerste drop focust op pasvorm en duurzaamheid, zodat je items seizoen na seizoen meegaan. '
                    .'Binnenkort volgen extra maten en nieuwe tinten die aansluiten bij het najaar.',
                'published_at' => now()->subDays(2),
            ]
        );

        NewsItem::updateOrCreate(
            ['title' => 'Update: extra maten, kleuren en mid-season drop'],
            [
                'content' => 'Dank voor alle feedback op de eerste release! We voegen binnenkort meer maten toe en werken aan een uitgebreide maattabel. '
                    .'Daarnaast komt er een kleine mid-season drop met lichte knitwear en accessoires. '
                    .'Blijf ons volgen voor previews, tips over styling en onderhoud, en updates over voorraad.',
                'published_at' => now()->subDay(),
            ]
        );
    }
}
