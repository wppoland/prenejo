<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package prenejo-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Prenejo Pro',
    'url'        => 'https://plogins.com/prenejo-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'Per-location capacity, blackouts, slot pricing and calendar export ship in the 0.4.0 release.',
        'pl' => 'Pojemność per lokalizacja, blackouty, ceny za slot i eksport do kalendarza są dostępne w wydaniu 0.4.0.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Per-location capacity', 'desc' => 'Override the global per-slot limit for individual pickup locations.'],
            'pl' => ['title' => 'Limit dla punktu odbioru', 'desc' => 'Nadpisz globalny limit odbiorów w jednym terminie dla wybranych punktów odbioru.'],
        ],
        [
            'en' => ['title' => 'Blackout dates', 'desc' => 'Block holidays and one-off closures so slots are never offered.'],
            'pl' => ['title' => 'Dni wyłączone', 'desc' => 'Zablokuj święta i jednorazowe zamknięcia, żeby w te dni nie oferować terminów odbioru.'],
        ],
        [
            'en' => ['title' => 'Slot blackouts', 'desc' => 'Disable specific time windows on a date, optionally for one location only.'],
            'pl' => ['title' => 'Blokada przedziałów czasowych', 'desc' => 'Wyłącz wybrane przedziały czasowe w danym dniu, we wszystkich punktach odbioru albo tylko w jednym.'],
        ],
        [
            'en' => ['title' => 'Per-slot pricing', 'desc' => 'Charge a fee or offer a discount for specific pickup slots.'],
            'pl' => ['title' => 'Cena terminu odbioru', 'desc' => 'Nalicz opłatę lub rabat za wybrane terminy odbioru.'],
        ],
        [
            'en' => ['title' => 'Calendar export', 'desc' => 'Download booked pickups as an iCalendar (.ics) file per location.'],
            'pl' => ['title' => 'Eksport do kalendarza', 'desc' => 'Pobierz zarezerwowane odbiory jako plik iCalendar (.ics), osobno dla każdego punktu odbioru.'],
        ],
    ],
];
