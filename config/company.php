<?php

/*
|--------------------------------------------------------------------------
| Informations de la societe
|--------------------------------------------------------------------------
|
| Ces valeurs apparaissent sur les certificats de travail et dans l'en-tete
| de l'application. Modifiez-les pour votre propre societe.
|
*/

return [
    'name' => env('COMPANY_NAME', 'Atlas Industries SARL'),
    'legal_form' => env('COMPANY_LEGAL_FORM', 'SARL au capital de 1 000 000 DH'),
    'address' => env('COMPANY_ADDRESS', '45, boulevard Mohammed V, 3e etage'),
    'city' => env('COMPANY_CITY', 'Casablanca'),
    'phone' => env('COMPANY_PHONE', '+212 522 45 78 90'),
    'email' => env('COMPANY_EMAIL', 'rh@atlas-industries.ma'),
    'ice' => env('COMPANY_ICE', '001987654000073'),
    'rc' => env('COMPANY_RC', 'RC 245 891 - Casablanca'),
    'cnss' => env('COMPANY_CNSS', 'CNSS 9 874 512'),
    'patente' => env('COMPANY_PATENTE', 'IF 40 218 763'),
    'hr_manager' => env('COMPANY_HR_MANAGER', 'Nadia El Amrani'),
    'hr_manager_title' => env('COMPANY_HR_TITLE', 'Directrice des Ressources Humaines'),
];
