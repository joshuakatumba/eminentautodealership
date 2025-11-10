<?php

return [
    'home' => [
        'name' => 'Homepage',
        'route' => 'home',
        'url' => '/',
    ],
    'vehicles' => [
        'name' => 'All Vehicles',
        'route' => 'vehicles.index',
        'url' => '/vehicles',
    ],
    'new_arrivals' => [
        'name' => 'New Arrivals',
        'route' => 'api.vehicles.new-arrivals',
        'url' => '/vehicles?filter=new-arrivals',
    ],
    'special_offers' => [
        'name' => 'Special Offers',
        'route' => 'api.vehicles.special-offers',
        'url' => '/vehicles?filter=special-offers',
    ],
    'hot_deals' => [
        'name' => 'Hot Deals',
        'route' => 'api.vehicles.hot-deals',
        'url' => '/vehicles?filter=hot-deals',
    ],
    'contact' => [
        'name' => 'Contact Us',
        'route' => 'contact',
        'url' => '/contact',
    ],
    'test_drive' => [
        'name' => 'Book Test Drive',
        'route' => 'test-drive',
        'url' => '/test-drive',
    ],
];
