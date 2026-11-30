<?php

/*
|--------------------------------------------------------------------------
| Sadržaj javne stranice projekta
|--------------------------------------------------------------------------
|
| Svaki projekt je zasebna instalacija sa svojom pričom i dizajnom. Ovdje je
| sav "statičan" sadržaj stranice (tekstovi, galerija, tehnički opis, kontakt),
| a stanovi, katovi, fasade i tlocrti dolaze iz baze i uređuju se u adminu.
|
| Izvor podataka: idejno rješenje "Obiteljske zgrade P11 i P13", A-Z Arhitektura,
| listopad 2023.
|
*/

return [

    'name' => 'Plješevička 11 · 13',

    'short_name' => 'Plješevička',

    'meta_description' => 'Dvije obiteljske zgrade u Plješevičkoj ulici u Osijeku: šest stanova od 64 do 97 m², svaki s vlastitim vrtom, lođom ili terasom.',

    'address' => 'Plješevička ulica 11 i 13, Osijek',

    'map_query' => 'Plješevička ulica 11, Osijek, Hrvatska',

    'contact' => [
        'phone' => env('PROJECT_CONTACT_PHONE'),
        'email' => env('PROJECT_CONTACT_EMAIL'),
    ],

    'architect' => [
        'name' => 'A-Z Arhitektura',
        'author' => 'Ivan Jovanovac, ovlašteni arhitekt',
        'url' => 'https://www.instagram.com/az.arhitektura/',
    ],

    'hero' => [
        'image' => 'images/projekt/cover.webp',
        'eyebrow' => 'Osijek · Plješevička ulica',
        'title' => ['Dvije kuće.', 'Šest domova.'],
        'lead' => 'Obiteljske zgrade s tri stana, terakota fasadom i ziđem od opeke — svaki stan sa svojim komadom vanjskog prostora.',
    ],

    'story' => [
        'eyebrow' => 'Projekt',
        'title' => 'Mjerilo obiteljske kuće, komfor novogradnje.',
        'paragraphs' => [
            'Plješevička 11 i 13 dvije su samostojeće obiteljske zgrade jedna do druge, svaka na vlastitoj čestici i sa samo tri stana — po jedan na svakoj etaži. Bez dugih hodnika i bez susjeda iznad glave na svakom koraku.',
            'Stan u prizemlju izlazi na terasu i privatno dvorište, stan na prvom katu dobiva lođu, terasu i vrtnu terasu s vanjskim stubištem, a stan na drugom katu natkrivenu lođu i terasu prema ulici.',
        ],
        'image' => 'images/projekt/vis-vrt.webp',
        'image_caption' => 'Terasa i dvorište stana u prizemlju',
    ],

    'facts' => [
        ['value' => '2', 'label' => 'zgrade'],
        ['value' => '6', 'label' => 'stanova'],
        ['value' => '64–97', 'label' => 'm² neto'],
        ['value' => '11 kW', 'label' => 'sunčana elektrana'],
    ],

    'gallery' => [
        ['file' => 'images/projekt/vis-ulica.webp', 'caption' => 'Pogled s ulice — ulaz, parkiralište i fasada'],
        ['file' => 'images/projekt/vis-vrt.webp', 'caption' => 'Vrt i terasa stana u prizemlju'],
        ['file' => 'images/projekt/vis-stubiste.webp', 'caption' => 'Pogled s vrta — vanjsko stubište i terase'],
        ['file' => 'images/projekt/vis-lodje.webp', 'caption' => 'Lođe 1. kata i ulazna ograda s nasadima'],
        ['file' => 'images/projekt/vis-terase.webp', 'caption' => 'Terase stanova na 2. katu — pogled odozgo'],
        ['file' => 'images/projekt/vis-ulaz.webp', 'caption' => 'Ulaz, parkiralište i fotonaponski paneli'],
        ['file' => 'images/projekt/vis-krov.webp', 'caption' => 'Vanjsko stubište, ziđe od opeke i krovna ploha'],
    ],

    'location' => [
        'title' => 'Plješevička ulica, Osijek',
        'text' => 'Zgrade stoje jedna uz drugu, svaka na svojoj čestici od 302 odnosno 306 m². Ispred zgrada je parkiralište za stanare, a prema stražnjoj strani dvorišta stanova u prizemlju i na prvom katu.',
        'points' => [
            ['label' => 'Čestica kbr. 11', 'value' => '302 m²'],
            ['label' => 'Čestica kbr. 13', 'value' => '306 m²'],
            ['label' => 'Parkiranje', 'value' => 'ispred zgrade, za stanare'],
            ['label' => 'Spremište za otpad', 'value' => 'na čestici'],
        ],
    ],

    'specs' => [
        ['title' => 'Konstrukcija', 'text' => 'Nosivi zidovi od armiranog betona i ziđa od blok opeke. Međukatne ploče su armiranobetonske, polumontažne izvedbe.'],
        ['title' => 'Pregradni zidovi', 'text' => 'Unutarnji pregradni zidovi izvode se od pjenobetona — masivno, bez šupljih gips-kartonskih pregrada.'],
        ['title' => 'Toplinska izolacija', 'text' => 'Ovojnica zgrade izolirana je EPS-om i kamenom vunom.'],
        ['title' => 'Stolarija', 'text' => 'PVC/ALU stolarija s troslojnim staklima.'],
        ['title' => 'Grijanje i hlađenje', 'text' => 'Podno grijanje i hlađenje preko toplinske dizalice zrak-voda na električnu energiju. Vanjske jedinice smještene su na krovu.'],
        ['title' => 'Sunčana elektrana', 'text' => 'Na krovu svake zgrade predviđena je fotonaponska elektrana snage cca 11 kW.'],
        ['title' => 'Ventilacija', 'text' => 'Prirodna ventilacija — svi stanovi imaju otvore na dvije strane zgrade.'],
        ['title' => 'Zajednički prostori', 'text' => 'Zajedničko stubište sa spremištem ispod stubišta i krovnom kupolom za izlaz na krov i odimljavanje.'],
    ],

];
