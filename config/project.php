<?php

/*
|--------------------------------------------------------------------------
| Sadržaj javne stranice projekta
|--------------------------------------------------------------------------
|
| Svaki projekt je zasebna instalacija sa svojim dizajnom. Kad je stranica
| spojena na centralni portal, sav sadržaj (tekstovi, galerija, interijeri,
| stanovi, tlocrti) uređuje se ondje i zamjenjuje ono što piše ovdje
| (App\Support\PortalProject::content). Ove vrijednosti vrijede bez portala.
|
| Izvor podataka: idejno rješenje "Obiteljske zgrade P11 i P13", A-Z Arhitektura,
| listopad 2023.
|
*/

return [

    'name' => 'Plješevička 11 · 13',

    'brand' => ['name' => 'Plješevička', 'mark' => '11·13'],

    'meta_title' => 'Plješevička 11 · 13 — novi stanovi u Osijeku',

    'meta_description' => 'Dvije obiteljske zgrade u Plješevičkoj ulici u Osijeku: šest stanova od 64 do 97 m², svaki s vlastitim vrtom, lođom ili terasom.',

    'address' => 'Plješevička ulica 11 i 13, Osijek',

    'map_query' => 'Plješevička ulica 11, Osijek, Hrvatska',

    /*
     * Centralni portal. Kad je PORTAL_URL postavljen, stanovi, statusi, cijene, tlocrti
     * i PDF dolaze odande, a upiti se šalju tamo (App\Support\PortalProject).
     */
    'portal' => [
        'url' => env('PORTAL_URL'),
        'project' => env('PORTAL_PROJECT', 'pljesevicka'),
    ],

    'contact' => [
        'phone' => env('PROJECT_CONTACT_PHONE'),
        'email' => env('PROJECT_CONTACT_EMAIL'),
    ],

    'investor' => [
        'name' => 'Esseker Grupa',
        'city' => 'Osijek',
        'url' => 'https://esseker.com/',
    ],

    'architect' => [
        'name' => 'A-Z Arhitektura',
        'city' => 'Osijek',
        'url' => 'https://www.instagram.com/az.arhitektura/',
    ],

    'hero' => [
        'image' => 'images/projekt/cover.webp',
        // Vizualizacije eksterijera koje se izmjenjuju u pozadini, iza naslovne.
        'slides' => [
            'images/projekt/vis-ulica.webp',
            'images/projekt/vis-vrt.webp',
            'images/projekt/vis-lodje.webp',
            'images/projekt/vis-stubiste.webp',
            'images/projekt/vis-ulaz.webp',
        ],
        'eyebrow' => 'Osijek · Plješevička ulica · Obiteljske zgrade',
        'title' => 'Dvije kuće.',
        'accent' => 'Šest domova.',
        'lead' => 'Obiteljske zgrade s tri stana, terakota fasadom i ziđem od opeke — svaki stan sa svojim komadom vanjskog prostora.',
    ],

    // Odjeljak s etažama; slika i opis po rednom broju etaže. Bez naslova se ne prikazuje.
    'levels' => [
        'title' => '',
        'accent' => 'neba.',
        'text' => 'Jedan stan po etaži, u svakoj zgradi. Odaberite etažu i pogledajte stanove.',
        'items' => [
            ['order' => 0, 'text' => 'Terasa i privatno dvorište, izlaz ravno iz dnevnog boravka.', 'image' => 'images/projekt/vis-vrt.webp'],
            ['order' => 1, 'text' => 'Lođa, terasa i vrtna terasa — vanjskim stubištem silazi se u dvorište.', 'image' => 'images/projekt/vis-stubiste.webp'],
            ['order' => 2, 'text' => 'Natkrivena lođa prema ulici i terasa iznad krošanja.', 'image' => 'images/projekt/vis-terase.webp'],
        ],
    ],

    // Priča o projektu s brojkama i velikom slikom. Bez naslova se ne prikazuje.
    'story' => [
        'title' => '',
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

    'gallery_intro' => [
        'title' => 'Opeka, terakota',
        'accent' => 'i zelenilo.',
        'text' => 'Fasada u tonu pečene zemlje, ziđe od opeke prema dvorištu i staklene ograde lođa — pogledajte zgrade iz svih kutova.',
    ],

    'construction' => [
        'title' => 'Tehnički opis',
        'intro' => 'Prema idejnom rješenju (A-Z Arhitektura, listopad 2023.). Detalji se mogu mijenjati sukladno daljnjoj projektnoj dokumentaciji.',
    ],

    'contact_intro' => [
        'title' => 'Pronađimo',
        'accent' => 'vaš stan.',
        'text' => 'Pošaljite upit za konkretan stan ili općenito o projektu. Odgovaramo s cijenom, dinamikom gradnje i terminom za razgovor.',
    ],

    'footer' => [
        'tagline' => 'Dvije zgrade, 6 stanova, 4 vrta.',
        'disclaimer' => 'Vizualizacije su informativnog karaktera i mogu odstupati od izvedenog stanja.',
    ],

    'location' => [
        'title' => 'Plješevička ulica, Osijek',
        'text' => 'Osnovna škola, vrtić, tramvajska stanica i trgovina udaljeni su od 200 do 400 metara.',
        'points' => [
            ['label' => 'Udaljenost do osnovne škole', 'value' => '300 m'],
            ['label' => 'Udaljenost do vrtića', 'value' => '400 m'],
            ['label' => 'Udaljenost do stanice tramvaja', 'value' => '200 m'],
            ['label' => 'Udaljenost do lokalne trgovine', 'value' => '400 m'],
            ['label' => 'Izvadak iz zemljišne knjige', 'value' => 'na upit'],
        ],
    ],

    /*
     * Prostorni prikazi interijera: WebP slike u {path}/{oznaka stana}/, s umanjenima
     * u podmapi thumbs/. Ime datoteke počinje kraticom prostorije (db-01, kup-a-02...),
     * a redoslijed kratica ovdje je redoslijed prikaza. Stan bez mape nema gumb.
     */
    'interiors' => [
        'path' => 'images/projekt/interijeri',
        'rooms' => [
            'db' => 'Dnevni boravak',
            'log' => 'Lođa',
            'gs' => 'Spavaća soba',
            'ds' => 'Dječja soba',
            'kup' => 'Kupaonica',
            'hod' => 'Hodnik',
            'ter' => 'Terasa',
        ],
    ],

    /*
     * A4 prezentacija stana (PDF). Situacija je isječak lista "Situacija i opis"; zone su
     * u % dimenzija te slike, po oznaci stana: sam stan (zgrada), dvorište i parkiralište.
     * Dvorišno pročelje je vizualizacija iz vrta (zgrada 13 lijevo, 11 desno), sa zonom
     * etaže po oznaci stana.
     */
    'sheet' => [
        'investor' => env('PROJECT_INVESTOR', 'Esseker Grupa'),
        'subtitle' => ['Obiteljska', 'zgrada'],
        'parking' => '1 PM',
        'ceiling_height' => 'Svijetla visina svih prostorija iznosi 2,7 m.',
        'notes' => [
            'Iskazane površine stanova informativnog su karaktera i moguća su manja odstupanja prije potpisivanja kupoprodajnog ugovora.',
        ],
        'yard_facade' => [
            'image' => 'images/projekt/vis-stubiste.webp',
            'units' => [
                '1A' => [[49.6, 59.3], [95.8, 59.3], [95.8, 88], [49.6, 88]],
                '2A' => [[49.6, 32.9], [89.4, 32.9], [89.4, 59.3], [49.6, 59.3]],
                '3A' => [[49.6, 6.9], [85.7, 6.9], [85.7, 32.9], [49.6, 32.9]],
                '1B' => [[4.1, 59.3], [49.6, 59.3], [49.6, 88], [4.1, 88]],
                '2B' => [[9.9, 32.9], [49.6, 32.9], [49.6, 59.3], [9.9, 59.3]],
                '3B' => [[13.6, 6.9], [49.6, 6.9], [49.6, 32.9], [13.6, 32.9]],
            ],
        ],
        'site_plan' => [
            'image' => 'images/projekt/situacija.png',
            'units' => [
                '1A' => [
                    'house' => [[65.2, 2.78], [65.2, 49.37], [37.06, 49.37], [37.06, 2.78]],
                    'yard' => [[85.71, 2.78], [85.71, 22.78], [79.27, 43.8], [65.63, 43.8], [65.63, 2.78]],
                    'parking' => [[36.2, 20.76], [36.2, 49.37], [16.11, 49.37], [9.88, 25.57], [9.88, 20.76]],
                ],
                '2A' => [
                    'house' => [[65.2, 2.78], [65.2, 49.37], [37.06, 49.37], [37.06, 2.78]],
                    'yard' => [[99.14, 2.78], [99.14, 49.37], [65.63, 49.37], [65.63, 43.8], [79.27, 43.8], [85.71, 22.78], [85.71, 2.78]],
                    'parking' => [[36.2, 20.76], [36.2, 49.37], [16.11, 49.37], [9.88, 25.57], [9.88, 20.76]],
                ],
                '3A' => [
                    'house' => [[65.2, 2.78], [65.2, 49.37], [37.06, 49.37], [37.06, 2.78]],
                    'parking' => [[36.2, 20.76], [36.2, 49.37], [16.11, 49.37], [9.88, 25.57], [9.88, 20.76]],
                ],
                '1B' => [
                    'house' => [[65.2, 50.38], [65.2, 97.22], [37.06, 97.22], [37.06, 50.38]],
                    'yard' => [[85.71, 97.22], [85.71, 76.96], [79.27, 55.95], [65.63, 55.95], [65.63, 97.22]],
                    'parking' => [[36.2, 50.38], [36.2, 78.99], [9.88, 78.99], [9.88, 74.18], [16.11, 50.38]],
                ],
                '2B' => [
                    'house' => [[65.2, 50.38], [65.2, 97.22], [37.06, 97.22], [37.06, 50.38]],
                    'yard' => [[99.14, 50.38], [99.14, 97.22], [85.71, 97.22], [85.71, 76.96], [79.27, 55.95], [65.63, 55.95], [65.63, 50.38]],
                    'parking' => [[36.2, 50.38], [36.2, 78.99], [9.88, 78.99], [9.88, 74.18], [16.11, 50.38]],
                ],
                '3B' => [
                    'house' => [[65.2, 50.38], [65.2, 97.22], [37.06, 97.22], [37.06, 50.38]],
                    'parking' => [[36.2, 50.38], [36.2, 78.99], [9.88, 78.99], [9.88, 74.18], [16.11, 50.38]],
                ],
            ],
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
