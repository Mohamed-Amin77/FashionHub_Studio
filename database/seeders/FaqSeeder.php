<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FaqCategory;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run()
    {
        // categorie => lijst met [vraag, antwoord]
        $data = [
            'Bestellingen & Betaling' => [
                ['Hoe kan ik betalen?', 'Je kunt betalen met Bancontact, kredietkaart en iDEAL. Alle betalingen verlopen veilig via onze betaalpartner.'],
                ['Kan ik achteraf betalen?', 'Momenteel bieden we geen achteraf betalen aan. We werken eraan om dit binnenkort toe te voegen.'],
                ['Ik heb geen bevestigingsmail ontvangen. Wat nu?', 'Controleer je spamfolder. Staat de mail daar niet tussen? Neem even contact op via het contactformulier.'],
            ],
            'Verzending & Levering' => [
                ['Wat zijn de verzendkosten?', 'Verzending is gratis vanaf €50. Daaronder rekenen we €4,95 verzendkosten binnen België.'],
                ['Hoe lang duurt de levering?', 'Bestellingen worden doorgaans geleverd binnen 1–3 werkdagen. Tijdens drukke periodes kan dit iets langer zijn.'],
                ['Kan ik mijn zending volgen?', 'Ja, zodra je pakket verzonden is ontvang je een tracking-link per e-mail.'],
            ],
            'Retouren & Terugbetalingen' => [
                ['Kan ik een artikel retourneren?', 'Ja, je kunt binnen 14 dagen na ontvangst retourneren, ongedragen en in originele verpakking.'],
                ['Hoe vraag ik een retour aan?', 'Meld je retour aan via je account bij “Mijn bestellingen”. Je ontvangt vervolgens instructies per e-mail.'],
                ['Wanneer krijg ik mijn geld terug?', 'Na ontvangst en controle van je retour storten we het bedrag binnen 5–7 werkdagen terug op je rekening.'],
            ],
            'Producten & Maten' => [
                ['Hoe valt de maat?', 'Bij elk product vind je een maattabel. Twijfel je? Neem gerust contact op, we helpen graag.'],
                ['Zijn jullie producten duurzaam?', 'We selecteren waar mogelijk duurzame materialen en leveranciers. Raadpleeg de productbeschrijving voor details.'],
                ['Zijn de kleuren zoals op de foto?', 'We doen ons best om kleuren zo waarheidsgetrouw mogelijk weer te geven, maar lichte afwijkingen zijn mogelijk.'],
            ],
            'Account & Privacy' => [
                ['Heb ik een account nodig om te bestellen?', 'Nee, je kunt ook als gast afrekenen. Een account geeft wel inzicht in bestellingen en snellere checkout.'],
                ['Hoe wijzig ik mijn wachtwoord?', 'Log in, ga naar “Dashboard” → “Profiel bewerken” en wijzig daar je wachtwoord.'],
                ['Wat doen jullie met mijn gegevens?', 'We gebruiken je gegevens uitsluitend om je bestelling te verwerken en onze dienstverlening te verbeteren. Zie ook onze privacyverklaring.'],
            ],
        ];

        foreach ($data as $categoryName => $faqs) {
            // categorie aanmaken (of ophalen)
            $category = FaqCategory::firstOrCreate(['name' => $categoryName]);

            // vragen/antwoorden upserten onder de categorie
            foreach ($faqs as [$question, $answer]) {
                Faq::updateOrCreate(
                    [
                        'faq_category_id' => $category->id,
                        'question'        => $question,
                    ],
                    [
                        'answer'          => $answer,
                    ]
                );
            }
        }
    }
}