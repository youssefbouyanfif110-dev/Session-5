<?php

function get_projects() {
    $fichier = __DIR__ . '/data/projets.json';

    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);

    $projects = json_decode($contenu_json, true);

    return is_array($projects) ? $projects : [];
}