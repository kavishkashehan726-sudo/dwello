<?php

/*
| Dwello photo list.
| Each name points to a free photo on Unsplash (unsplash.com/license: free to use,
| no permission needed). The pages first look for a copy in public/images/<name>.jpg
| (download them with download-images.bat). If that file is missing, the browser
| loads the photo from Unsplash instead, so the site never shows a broken image.
|
| Use it in Blade like:  config('dwello.photos.listings')
*/

$u = fn (string $id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=1600&q=70";

return [
    'photos' => [
        'hero-bg'  => $u('1512917774080-9991f1c4c750'), // white villa with pool (home page background)
        'hero-1'   => $u('1600585154340-be6161a56a0c'), // modern house under a big tree, evening
        'hero-2'   => $u('1600607687939-ce8a6c25118c'), // bright living room
        'hero-3'   => $u('1564013799919-ab600027ffc6'), // house with palm trees and pool
        'listings' => $u('1613490493576-7fde63acd811'), // white modern house, All Listings
        'my'       => $u('1570129477492-45c003edd2be'), // white house with a porch, My Listings
        'add'      => $u('1580587771525-78b9dba3b914'), // modern pool house, Add Listing
        'edit'     => $u('1600566753190-17f0baa2a6c3'), // wood and glass house, Edit Listing
        'login'    => $u('1568605114967-8130f3a36994'), // cosy house at dusk, Login
        'register' => $u('1600596542815-ffad4c1539a9'), // white villa with pool, Register
    ],
];
