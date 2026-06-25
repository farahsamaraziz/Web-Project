<?php
// Shared event schedule — used by events.php and booking.php
define('EVENT_TIME', '5:00 PM');
define('EVENT_PRICE', 'PKR 500');
define('GENERAL_PRICE', 'PKR 300');

$schedule = [
    0 => ['day'=>'Sunday',    'animal'=>'Lion',        'emoji'=>'🦁', 'species'=>'Panthera leo',             'id'=>33, 'image'=>'lion.jpg',     'loc'=>'Lion Enclosure, Zone A',    'dur'=>'45 Min',
          'desc'=>'Watch the majestic Lion up close during live feeding time! Our keeper shares fascinating facts about lion behavior, pride dynamics, hunting techniques, and conservation efforts. Witness the king of the jungle in action — an experience you will never forget.'],
    1 => ['day'=>'Monday',    'animal'=>'Elephant',    'emoji'=>'🐘', 'species'=>'Loxodonta africana',        'id'=>35, 'image'=>'elephant.jpg', 'loc'=>'Elephant Yard, Zone B',     'dur'=>'60 Min',
          'desc'=>'Join an unforgettable Elephant experience! Watch our elephants bathe, play, and bond with their keepers. Learn about their incredible memory, complex social structures, and the ongoing conservation programs protecting African elephants in the wild.'],
    2 => ['day'=>'Tuesday',   'animal'=>'Tiger',       'emoji'=>'🐅', 'species'=>'Panthera tigris',           'id'=>34, 'image'=>'tiger.jpg',    'imgPos'=>'18% 42%', 'loc'=>'Tiger Territory, Zone A',   'dur'=>'45 Min',
          'desc'=>'Experience the raw power of the Tiger! Our keepers walk you through the life of this apex predator — from territorial behavior to hunting strategies. Watch the tiger patrol its domain and learn why this magnificent species is critically endangered.'],
    3 => ['day'=>'Wednesday', 'animal'=>'Giant Panda', 'emoji'=>'🐼', 'species'=>'Ailuropoda melanoleuca',    'id'=>38, 'image'=>'panda.png',    'loc'=>'Panda House, Zone C',       'dur'=>'40 Min',
          'desc'=>'Spend the afternoon with our adorable Giant Panda during bamboo feeding time! Learn about global panda conservation programs, their unique diet, and why less than 1,800 remain in the wild.'],
    4 => ['day'=>'Thursday',  'animal'=>'Peacock',     'emoji'=>'🦚', 'species'=>'Pavo cristatus',            'id'=>32, 'image'=>'peacock.jpg',  'loc'=>'Bird Aviary, Zone D',       'dur'=>'35 Min',
          'desc'=>'Marvel at the Peacock\'s breathtaking display! Our peacocks roam freely during this special event. Witness the iconic tail fan display up close, learn about the science behind their iridescent colors, and discover their fascinating mating rituals.'],
    5 => ['day'=>'Friday',    'animal'=>'Eagle',       'emoji'=>'🦅', 'species'=>'Haliaeetus leucocephalus',  'id'=>28, 'image'=>'eagle.jpg',    'loc'=>'Bird Aviary, Zone D',       'dur'=>'40 Min',
          'desc'=>'Witness the Eagle in its full glory during a live flight demonstration! Learn about the eagle\'s extraordinary eyesight — eight times sharper than a human\'s — its incredible speed, and how these magnificent birds have been symbols of power across all cultures.'],
    6 => ['day'=>'Saturday',  'animal'=>'Brown Bear',  'emoji'=>'🐻', 'species'=>'Ursus arctos',              'id'=>39, 'image'=>'bear.png',     'loc'=>'Bear Den, Zone B',          'dur'=>'50 Min',
          'desc'=>'A perfect weekend event for the whole family! Watch our Brown Bear during live feeding with fresh fruits and fish, learn about hibernation cycles and foraging behavior, and discover how these powerful animals survive harsh winters in the wild.'],
];

foreach ($schedule as $n => $evt) {
    $schedule[$n]['time']  = EVENT_TIME;
    $schedule[$n]['price'] = EVENT_PRICE;
}
