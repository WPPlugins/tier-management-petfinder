<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$kwm_petfinder_globals = [
    'optionPrefix' => 'kw_pefinder_',
    'fieldVisibility' => [
        'fields' => [
            'Aufnahmedatum' => ['defaults' => [
                'list' => true, 'detail' => true
            ]],
            'Aufenthaltsort' => ['defaults' => [
                'list' => true, 'detail' => true
            ]],
            'Funddatum' => ['defaults' => [
                'list' => false, 'detail' => false
            ]],
            'Fundort' => ['defaults' => [
                'list' => false, 'detail' => false
            ]],
            'Fundtier' => ['defaults' => [
                'list' => true, 'detail' => false
            ]],
            'Geburtsdatum'  => ['defaults' => [
                'list' => true, 'detail' => true
            ]],
            'Geschlecht' => ['defaults' => [
                'list' => true, 'detail' => true
            ]],
            'Gewicht' => ['defaults' => [
                'list' => false, 'detail' => true
            ]],
            'Groesse' => ['defaults' => [
                'list' => false, 'detail' => true
            ]],
            'Kastriert' => ['defaults' => [
                'list' => false, 'detail' => true
            ]],
            'Merkmale' => ['defaults' => [
                'list' => false, 'detail' => true
            ]],
            'Rasse' => ['defaults' => [
                'list' => true, 'detail' => true
            ]],
            'Preis' => ['defaults' => [
                'list' => false, 'detail' => false
            ]],
            'Status' => ['defaults' => [
                'list' => true, 'detail' => true
            ]],
            'Tierart' => ['defaults' => [
                'list' => true, 'detail' => true
            ]],
            'Vermitteltdatum' => ['defaults' => [
                'list' => false, 'detail' => true
            ]],
            'Verstorben' => ['defaults' => [
                'list' => false, 'detail' => false
            ]]
        ],
        'sections' => [
            'Bilder' => ['defaults' => true],
            'Allgemein' => ['defaults' => true],
            'Beschreibung' => ['defaults' => true],
            'Eigenschaften' => ['defaults' => true],
            'Krankheiten' => ['defaults' => true],
            'Impfungen' => ['defaults' => true],
            'Patenschaftsbedarf' => ['defaults' => true],
            'Paten' => ['defaults' => true],
            'Vermittlungskontakt' => ['defaults' => true, 'unsortable' => true],
            'Patenschaftskontakt' => ['defaults' => true, 'unsortable' => true],
            'Teilen' => ['defaults' => true, 'unsortable' => true]
        ],
    ],
    'texts' => [
        'loading' => 'Lädt...',
        'place' => ['default' => 'Aufenthaltsort', 'deactivatable' => true],
        'foundling' => ['default' => 'Fundtier', 'deactivatable' => true],
        'foundPlace' => ['default' => 'Fundort', 'deactivatable' => true],
        'foundDate' => ['default' => 'Funddatum', 'deactivatable' => true],
        'mediatedDate' => ['default' => 'Vermittelt am', 'deactivatable' => true],
        'diedDate' => ['default' => 'Verstorben am', 'deactivatable' => true],
        'sex' => ['default' => 'Geschlecht', 'deactivatable' => true],
        'weight' => ['default' => 'Gewicht', 'deactivatable' => true],
        'castrated' => ['default' => 'Kastriert', 'deactivatable' => true],
        'breed' => ['default' => 'Rasse', 'deactivatable' => true],
        'species' => ['default' => 'Tierart', 'deactivatable' => true],
        'attributes' => ['default' => 'Merkmale', 'deactivatable' => true],
        'allCategories' => 'Alle Kategorien',
        'handicap' => 'Handicap',
        'junior' => 'Junior',
        'senior' => 'Senior',
        'emergency' => 'Notfall',
        'sponsorRequest' => 'Patengesuch',
        'foreignPet' => ['default' => 'Fremdvermittlung', 'deactivatable' => true],
        'next' => 'Nächstes',
        'previous' => 'Vorheriges',
        'description' => ['default' => 'Beschreibung', 'deactivatable' => true],
        'status' => ['default' => 'Status', 'deactivatable' => true],
        'searchingSponsor' => ['default' => 'Paten gesucht', 'deactivatable' => true],
        'noSponsors' => 'Aktuell keine Paten',
        'generalInformation' => ['default' => 'Allgemeine Infos', 'deactivatable' => true],
        'animalNotFound' => ['default' => 'Tier wurde nicht gefunden.', 'deactivatable' => true],
        'error' => ['default' => 'Es ist ein Fehler aufgetreten. Bitte versuchen Sie es später noch einmal.', 'deactivatable' => true],
        'animalsFound' => ['default' => 'Folgende Tiere haben wir passend zu ihrer Suche gefunden', 'deactivatable' => true],
        'noAnimalsFound' => ['default' => 'Es wurden keine Einträge zu ihrer Suche gefunden.', 'deactivatable' => true],
        'nextAnimal' => 'Tier vor',
        'previousAnimal' => 'Tier zurück',
        'backToList' => 'zurück zur Liste',
        'details' => 'Details',
        'errorLoading' => 'Es ist ein Fehler beim Laden der Daten aufgetreten. Bitte versuchen Sie es später erneut.',
        'requestSuccess' => 'Ihre Anfrage wurde erfolgreich übermittelt. Herzlichen Dank!',
        'requestIntro' => 'Herzlichen Dank dass Sie sich für {tiername} interessieren. Bitte geben Sie hier ihre Daten an. Wir setzen uns dann schnellstmöglich mit ihnen in Verbindung. Mit * markierte Felder sind Pflichtfelder.',
        'pleaseSelect' => 'Bitte wählen',
        'personalData' => 'Persönliche Daten',
        'salutation' => 'Anrede',
        'title' => 'Titel',
        'firstname' => 'Vorname',
        'lastname' => 'Nachname',
        'birthday' => 'Geburtsdatum',
        'address' => 'Adresse',
        'street' => 'Straße und Hausnummer',
        'postcode' => 'PLZ',
        'city' => 'Ort',
        'country' => 'Land',
        'contactData' => 'Kontaktdaten',
        'email' => 'E-Mail',
        'phone' => 'Telefon',
        'mobile' => 'Handy',
        'size' => ['default' => 'Größe', 'deactivatable' => true],
        'yourMessage' => 'Ihre Nachricht',
        'dataProtection' => 'Einwilligungserklärung in die Datenverarbeitung*: Ich willige ein, dass meine oben eingegebenen Daten per Email versendet werden und für den Zweck der Kontaktaufnahme elektronisch gespeichert werden. Die Daten werden nach der Bearbeitung meiner Anfrage umgehend gelöscht, sofern keine gesetzlichen Aufbewahrungspflichten bestehen. Eine Nutzung zu einem anderen Zweck oder eine Datenweitergabe an Dritte findet nicht statt. Diese Einwilligung kann ich jederzeit widerrufen. Hierzu genügt die Textform.',
        'sendRequest' => 'Anfrage senden',
        'share' => ['default' => 'Teilen', 'deactivatable' => true],
        'reserved' => ['default' => 'Reserviert', 'deactivatable' => true],
        'protectionFee' => ['default' => 'Schutzgebühr', 'deactivatable' => true],
        'adoptionContact' => ['default' => 'Vermittlungskontakt', 'deactivatable' => true],
        'sponsoringContact' => ['default' => 'Patenschaftskontakt', 'deactivatable' => true],
        'loginToReuqest' => 'Bitte melden Sie sich an oder registrieren Sie sich um Kontakt aufzunehmen.',
        'onlineRequest' => ['default' => 'Vermittlungsanfrage', 'hint' => 'internes Formular'],
        'externalRequest' => ['default' => 'Vermittlungsanfrage', 'hint' => 'externes Formular'],
        'onlineSponsorRequest' => ['default' => 'Patenschaftsanfrage', 'hint' => 'internes Formular'],
        'externalSponsorRequest' => ['default' => 'Patenschaftsanfrage', 'hint' => 'externes Formular'],
        'filterResults' => ['default' => 'Ergebnisse filtern', 'deactivatable' => true],
        'properties' => ['default' => 'Eigenschaften', 'deactivatable' => true],
        'allItemsSelected' => 'Alle ausgewählt',
        'selectItems' => 'Eigenschaften filtern',
        'selectSex' => 'Geschlecht filtern',
        'selectPlace' => 'Aufenthaltsort filtern',
        'selectSpecies' => 'Spezies filtern',
        'insertQuery' => 'Suchbegriff eingeben...',
        'inShelterSince' => ['default' => 'Bei uns seit', 'deactivatable' => true],
        'back' => 'Zurück',
        'forward' => 'Weiter',
        'illnesses' => ['default' => 'Krankheiten', 'deactivatable' => true],
        'vaccinations' => ['default' => 'Impfungen', 'deactivatable' => true],
        'noIllnesses' => 'Keine Krankheiten bekannt',
        'noVaccinations' => 'Keine Impfungen bekannt',
        'noProperties' => 'Keine Eigenschaften bekannt',
        'noData' => 'Keine Daten',
        'sponsoringNeedMonthly' => 'Monatsbedarf',
        'sponsoringNeedOnetime' => 'Einmaliger Bedarf',
        'sponsoringNeedCovered' => 'Davon bereits erhalten',
        'sponsorListHeadline' => ['default' => 'Patenliste', 'deactivatable' => true],
        'sponsorneedsHeadline' => ['default' => 'Patenschaftsbedarf', 'deactivatable' => true],
        'imagesHeadline' => ['default' => 'Bilder', 'deactivatable' => true],
        'sponsorNoNeed' => 'Aktuell kein Bedarf',
        'requestSubject' => [
            'default' => 'Website: {anfrageart} für {tiername} ({lfdnr})',
            'hint' => 'Betreff für Anfrage-Email. Mögliche Platzhalter: {anfrageart} (Adoptionsanfrage, Patenschaftsanfrage), {tiername}, {lfdnr}, {internebezeichnung}'
        ],
        'requestType' => 'Anfrageart',
        'contactPerson' => 'Ansprechpartner',
        'caringPerson' => 'Betreuer',
        'fosterPerson' => 'Pflegestelle',
        'contactName' => [
            'default' => 'Name',
            'hint' => 'Label für Name Kontaktperson'
        ],
        'contactPhone' => [
            'default' => 'Telefon',
            'hint' => 'Label für Telefon Kontaktperson'
        ],
        'contactMobile' => [
            'default' => 'Mobil',
            'hint' => 'Label für Mobil Kontaktperson'
        ],
        'contactEmail' => [
            'default' => 'E-Mail',
            'hint' => 'Label für E-Mail Kontaktperson'
        ],
        'contactAvailable' => [
            'default' => 'Erreichbarkeit',
            'hint' => 'Label für Erreichbarkeit Kontaktperson'
        ],
        'contactCity' => [
            'default' => 'Ort',
            'hint' => 'Label für Ort Kontaktperson'
        ]
    ]
];

$kwm_petfinder_globals['fieldVisibility']['optionConfigureHappened'] = $kwm_petfinder_globals['optionPrefix'] . 'field_visibility_configure_happened';
$kwm_petfinder_globals['fieldVisibility']['optionSectionOrder'] = $kwm_petfinder_globals['optionPrefix'] . 'field_visibility_section_order';
$kwm_petfinder_globals['fieldVisibility']['optionSectionOrderRight'] = $kwm_petfinder_globals['optionPrefix'] . 'field_visibility_section_order_right';
$kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixList'] = $kwm_petfinder_globals['optionPrefix'] . 'field_visibility_field_list_';
$kwm_petfinder_globals['fieldVisibility']['fieldOptionPrefixDetail'] = $kwm_petfinder_globals['optionPrefix'] . 'field_visibility_field_detail_';
$kwm_petfinder_globals['fieldVisibility']['sectionOptionPrefixDetail'] = $kwm_petfinder_globals['optionPrefix'] . 'field_visibility_section_detail_';
