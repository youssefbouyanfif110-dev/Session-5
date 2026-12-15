
<?php

function get_books(): array
{
    $file = __DIR__ . '/data/books.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);

    if ($json === false) {
        return [];
    }

    $books = json_decode($json, true);

    return is_array($books) ? $books : [];
}
