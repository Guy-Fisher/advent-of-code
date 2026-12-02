<?php

declare(strict_types=1);

$inputLines = file("input.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$briefInputLines = file("brief_input.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$idCounts = array_count_values($inputLines);

arsort($idCounts);

$popularCrateProducts = array_product(array_keys(array_slice($idCounts, 0, 3, true)));

$unpopularCrateProducts = array_product(array_keys(array_slice($idCounts, -3, 3, true)));

echo($popularCrateProducts . "\n");

echo($unpopularCrateProducts . "\n");

//First attempt lol
/*
$uniqueIds = array_unique($inputLines);
$idCounts = [];

foreach($uniqueIds as $uniqueId) {
    $idCounts[$uniqueId] = ;
}

foreach($inputLines as $crateId) {
    if(!in_array($crateId, $uniqueIds)) {
        array_push($uniqueIds, $crateId);
        array_push(array_unique()
    }
    echo($crateId);
}
*/
