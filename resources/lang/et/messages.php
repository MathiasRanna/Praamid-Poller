<?php

return [
    // Navigation and Layout
    'home' => 'Avaleht',
    'dashboard' => 'Armatuurlaud',
    'profile' => 'Profiil',
    'settings' => 'Seaded',
    'logout' => 'Logi välja',
    'login' => 'Logi sisse',
    'register' => 'Registreeri',
    
    // Ferry Request System
    'ferry_requests' => 'Praami Taotlused',
    'create_ferry_request' => 'Loo Praami Taotlus',
    'edit_ferry_request' => 'Muuda Praami Taotlust',
    'delete_ferry_request' => 'Kustuta Praami Taotlus',
    'ferry_request_created' => 'Praami taotlus loodud edukalt',
    'ferry_request_updated' => 'Praami taotlus uuendatud edukalt',
    'ferry_request_deleted' => 'Praami taotlus kustutatud edukalt',
    'ferry_polling_scheduled_successfully' => 'Praami jälgimine planeeritud edukalt!',
    'ferry_request_deleted_successfully' => 'Praami taotlus kustutatud edukalt!',
    
    // Form Fields
    'route' => 'Marsruut',
    'departure_date' => 'Väljumise Kuupäev',
    'departure_time' => 'Väljumise Aeg',
    'passengers' => 'Reisijad',
    'vehicles' => 'Sõidukid',
    'submit' => 'Esita',
    'cancel' => 'Tühista',
    'save' => 'Salvesta',
    'edit' => 'Muuda',
    'delete' => 'Kustuta',
    'confirm' => 'Kinnita',
    
    // Status and Messages
    'active' => 'Aktiivne',
    'inactive' => 'Mitteaktiivne',
    'pending' => 'Ootel',
    'completed' => 'Lõpetatud',
    'system_active' => 'Süsteem Aktiivne',
    'monitor_ferry_availability' => 'Jälgi praami saadavust ja saa teateid, kui piletid saadavaks muutuvad',
    
    // Confirmation Dialog
    'confirm_action' => 'Kinnita Tegevus',
    'are_you_sure' => 'Kas oled kindel, et soovid jätkata?',
    'confirm_delete' => 'Kas oled kindel, et soovid selle praami taotluse kustutada?',
    'this_action_cannot_be_undone' => 'Seda tegevust ei saa tagasi võtta.',
    
    // Notifications
    'ferry_available' => 'Praam Saadaval',
    'ferry_tickets_available' => 'Praami piletid on nüüd saadaval teie taotletud marsruudile!',
    'check_availability' => 'Kontrolli Saadavust',
    
    // Language
    'language' => 'Keel',
    'english' => 'Inglise',
    'estonian' => 'Eesti',
    'switch_language' => 'Vaheta Keelt',
    
    // Ferry Request List
    'no_ferry_requests_yet' => 'Praami taotlusi pole veel',
    'create_first_ferry_request' => 'Loo oma esimene praami jälgimise taotlus ülaloleva vormi abil.',
    'your_ferry_polling_requests' => 'Teie Praami Jälgimise Taotlused',
    'truck' => 'Veoauto',
    'car' => 'Auto',
    'notified' => 'Teatatud',
    'monitoring' => 'Jälgimine',
    
    // Ferry Polling Form
    'schedule_ferry_polling' => 'Planeeri Praami Jälgimine',
    'vehicle_type' => 'Sõiduki Tüüp',
    'date' => 'Kuupäev',
    'time_from' => 'Algusaeg',
    'time_to' => 'Lõppaeg',
    'select_a_route' => 'Vali marsruut',
    'scheduling' => 'Planeerimine...',
    'schedule_polling' => 'Planeeri Jälgimine',
    
    // Welcome Screen
    'welcome' => 'Tere tulemast',
    'ferry_poller' => 'Praami Jälgija',
    'never_miss_ferry' => 'Ära kunagi jää praamipiletita. Saa teateid, kui teie eelistatud marsruutidel vabu kohti avaneb.',
    'log_in' => 'Logi sisse',
    'create_account' => 'Loo konto',
    
    // Authentication
    'email' => 'E-post',
    'password' => 'Parool',
    'name' => 'Nimi',
    'confirm_password' => 'Kinnita Parool',
    'remember_me' => 'Jäta mind meelde',
    'forgot_password' => 'Unustasid parooli?',
    'forgot_password_title' => 'Unustatud Parool',
    'forgot_password_description' => 'Unustasid parooli? Pole probleemi. Lihtsalt anna meile teada oma e-posti aadress ja me saadame sulle parooli lähtestamise lingi, mis võimaldab sul valida uue parooli.',
    'email_password_reset_link' => 'Saada Parooli Lähtestamise Link',
    'already_registered' => 'Juba registreeritud?',
    'do_not_have_account' => 'Pole kontot?',
    'register' => 'Registreeri',
    
    // Profile
    'profile_information' => 'Profiili Teave',
    'update_profile_description' => 'Uuenda oma konto profiili teavet ja e-posti aadressi.',
    'current_password' => 'Praegune Parool',
    'new_password' => 'Uus Parool',
    'update_password' => 'Uuenda Parool',
    'update_password_description' => 'Veendu, et teie konto kasutab pikka, juhuslikku parooli turvalisuse tagamiseks.',
    'delete_account' => 'Kustuta Konto',
    'delete_account_description' => 'Kui teie konto on kustutatud, kõik selle ressursid ja andmed kustutatakse jäädavalt. Enne konto kustutamist laadige alla kõik andmed või teave, mida soovite säilitada.',
    'delete_account_confirm' => 'Kas olete kindel, et soovite oma konto kustutada?',
    'delete_account_confirm_description' => 'Kui teie konto on kustutatud, kõik selle ressursid ja andmed kustutatakse jäädavalt. Sisestage oma parool, et kinnitada, et soovite oma konto jäädavalt kustutada.',
    'email_unverified' => 'Teie e-posti aadress ei ole kinnitatud.',
    'click_to_resend_verification' => 'Klõpsake siin, et saata kinnitamise e-kiri uuesti.',
    'verification_link_sent' => 'Uus kinnitamise link on saadetud teie e-posti aadressile.',
    'saved' => 'Salvestatud.',
    
    // Email Notifications
    'ferry_tickets_available' => 'Praami Piletid Saadaval!',
    'great_news' => 'Suurepärane uudis! Teie taotletud praami marsruudil on saadaval pileteid.',
    'your_polling_details' => 'Teie Jälgimise Andmed',
    'time_window' => 'Ajaaken',
    'available_departures' => 'Saadaolevad Väljumised',
    'available_slots' => 'Saadaolevad kohad',
    'book_now' => 'Broneeri Kohe',
    'keep_tracking' => 'Jätka jälgimist',
    'notification_explanation' => 'See teatis saadeti, kuna te palusite teavet, kui praami piletid selle marsruudi ja ajaakna jaoks saadavaks muutuvad.',
    'praamid_poller_service' => 'Praamid Jälgija - Teie praami saadavuse jälgimise teenus',
    'contact_email' => 'Kui saite selle e-kirja eksikombel, palun võtke ühendust finfratech@finfratech.ee.',
    
    // Common
    'yes' => 'Jah',
    'no' => 'Ei',
    'loading' => 'Laadimine...',
    'error' => 'Viga',
    'success' => 'Edukas',
    'warning' => 'Hoiatus',
    'info' => 'Teave',
    'close' => 'Sulge',
    'back' => 'Tagasi',
    'next' => 'Järgmine',
    'previous' => 'Eelmine',
    'search' => 'Otsi',
    'filter' => 'Filtreeri',
    'clear' => 'Tühjenda',
    'reset' => 'Lähtesta',
    'apply' => 'Rakenda',
    'select' => 'Vali',
    'all' => 'Kõik',
    'none' => 'Ükski',
    
    // Cookie Consent
    'cookie_consent_message' => 'Kasutame küpsiseid saidi kasutuse analüüsimiseks ja teie kogemuse parandamiseks.',
    'cookie_consent_description' => 'Nõustudes lubate meil kasutada Google Analyticsi teie veebisaidi kasutamise jälgimiseks.',
    'accept_cookies' => 'Nõustu Küpsistega',
    'reject_cookies' => 'Keeldu',
    
    // Keep Tracking Confirmation
    'keep_tracking_confirmation' => 'Jälgimine Taasaktiveeritud',
    'polling_reactivated' => 'Oleme teie jälgimise taotluse taasaktiveerinud, teavitame teid uuesti, kui uued kohad avanevad.',
    'reacted_late_message' => 'Reageerisid hilja ja ei saanud piletit? Jätka jälgimist',
    'date_selection_reminder' => 'Oluline',
    'date_selection_instruction' => 'Link suunab teid praamid.ee lehele, kuid peate ise valima õige kuupäeva!',
];
