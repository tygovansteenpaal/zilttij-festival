<?php

/*
| Golfslag is a fictional festival. Every act, date and price below is
| invented for this concept site.
*/

return [
    'name' => 'Golfslag',
    'tagline' => 'Three days of electronic music on the North Sea coast',
    'dates' => '20 to 22 August 2027',
    'location' => 'A fictional beach on the Dutch coast',

    'stages' => [
        ['name' => 'De Branding', 'about' => 'The main stage, built on the sand with the sea behind it.', 'image' => 'gs-hero.jpg'],
        ['name' => 'Duinpan', 'about' => 'A natural bowl in the dunes for the long sunset sets.', 'image' => 'gs-beach.jpg'],
        ['name' => 'Strandtent', 'about' => 'A wooden beach tent for live bands that run late.', 'image' => 'gs-tent.jpg'],
    ],

    'acts' => [
        [
            'slug' => 'zoutwater-soundsystem', 'name' => 'Zoutwater Soundsystem', 'genre' => 'Dub techno',
            'day' => 'Friday', 'stage' => 'De Branding', 'time' => '23:00', 'headliner' => true,
            'image' => 'gs-dj.jpg', 'color' => '#ff2d6f',
            'bio' => 'Deep, slow and very loud. A four hour closing set built for wind, waves and a sound system that faces the sea.',
        ],
        [
            'slug' => 'luna-vierkant', 'name' => 'Luna Vierkant', 'genre' => 'Synth pop',
            'day' => 'Saturday', 'stage' => 'De Branding', 'time' => '22:45', 'headliner' => true,
            'image' => 'gs-singer.jpg', 'color' => '#ff6ad5',
            'bio' => 'Big choruses over cold synths, played in front of a wall of pink light. The set everyone sings along to on the way home.',
        ],
        [
            'slug' => 'velvet-ebb', 'name' => 'Velvet Ebb', 'genre' => 'Live electronics',
            'day' => 'Saturday', 'stage' => 'Duinpan', 'time' => '21:30', 'headliner' => true,
            'image' => 'gs-synth.jpg', 'color' => '#3fe0b5',
            'bio' => 'A table full of modular synths and no laptop. Every set is built live, so no two nights sound the same.',
        ],
        [
            'slug' => 'hoogtij', 'name' => 'Hoogtij', 'genre' => 'Live drum and bass',
            'day' => 'Friday', 'stage' => 'Strandtent', 'time' => '20:00', 'headliner' => false,
            'image' => 'gs-drums.jpg', 'color' => '#ff8a00',
            'bio' => 'A four piece band playing drum and bass at 174 BPM with real drums, real bass and a lot of confetti.',
        ],
        [
            'slug' => 'static-dunes', 'name' => 'Static Dunes', 'genre' => 'Desert rock',
            'day' => 'Sunday', 'stage' => 'Duinpan', 'time' => '19:15', 'headliner' => false,
            'image' => 'gs-guitar.jpg', 'color' => '#ffb300',
            'bio' => 'Fuzzy guitars and long jams timed to end exactly when the sun touches the water.',
        ],
        [
            'slug' => 'noordwester', 'name' => 'Noordwester', 'genre' => 'Ambient',
            'day' => 'Sunday', 'stage' => 'De Branding', 'time' => '06:00', 'headliner' => false,
            'image' => 'gs-sunrise.jpg', 'color' => '#8ec5ff',
            'bio' => 'The last set of the weekend. Slow ambient for the people who stayed up to watch the sunrise.',
        ],
    ],

    'tickets' => [
        ['name' => 'Day ticket', 'price' => 69, 'note' => 'One day, all stages'],
        ['name' => 'Weekend', 'price' => 159, 'note' => 'Friday to Sunday'],
        ['name' => 'Weekend + camping', 'price' => 199, 'note' => 'Tent spot in the dunes'],
    ],

    'repo' => 'https://github.com/tygovansteenpaal/golfslag-festival',
];
