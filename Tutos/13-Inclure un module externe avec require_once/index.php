<?php

require_once 'fonction.php';

$articles = get_derniers_articles();

$categories = get_categories();

require 'index_template.php';