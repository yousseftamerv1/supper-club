<?php
// menus.php - the themed dinners, stored in a simple PHP array.
// menus.php, index.php and reservation.php all read from this one list,
// so a dinner only has to be written once.
// The number (1, 2, 3...) is the dinner id used in links and in the form.

$menus = [
    1 => [
        "title"       => "Smoke & Embers",
        "type"        => "Meat",
        "date"        => "Fri 15 Jan 2027",
        "price"       => 650,
        "description" => "A dinner cooked entirely over open fire, served family style.",
        "courses"     => ["Charred leek with smoked butter", "Wood-fired lamb shoulder", "Burnt honey tart"]
    ],
    2 => [
        "title"       => "The Garden Table",
        "type"        => "Vegetarian",
        "date"        => "Fri 29 Jan 2027",
        "price"       => 550,
        "description" => "Seasonal vegetables from small farms, with nothing hidden behind meat.",
        "courses"     => ["Beetroot and labneh", "Roasted pumpkin with tahini", "Fig and pistachio cake"]
    ],
    3 => [
        "title"       => "Salt & Tide",
        "type"        => "Seafood",
        "date"        => "Fri 12 Feb 2027",
        "price"       => 750,
        "description" => "Fish from the morning catch, kept simple and served on shared platters.",
        "courses"     => ["Grilled calamari with lemon", "Sayadiya rice with sea bream", "Orange blossom sorbet"]
    ],
    4 => [
        "title"       => "Winter Hearth",
        "type"        => "Vegetarian",
        "date"        => "Fri 26 Feb 2027",
        "price"       => 600,
        "description" => "Slow, warming bowls for the coldest night of the month.",
        "courses"     => ["Lentil and caramelised onion soup", "Baked aubergine with spiced rice", "Rice pudding with cinnamon"]
    ]
];
