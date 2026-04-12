<?php 
// # Fichier protégé par le .gitignore
// On pourra donc y mettre des constantes critiques
// Comme des login / Mot de passe / Clés,...
// Si non présent, on duplique config.ini.php
// sous le nom de config.php
// Et on met les constantes à jours

const ROOT_PATH = __DIR__; # Racine du projet quelque sois son emplacement

// Pages acceptées pour le projet 

const ARRAY_VALID_PAGES = [
    'Accueil',
    'contact',
    'culture',
    'Galerie',
    'geographie',
    'hisoire',
    'liens',
];