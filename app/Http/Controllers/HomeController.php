<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    // Home page: all the data the view needs lives here, not in routes/web.php
    public function index()
    {
        return view('Home', [
            // Hero image: public/images/homepage.jpeg
            'heroImage' => asset('images/homepage.jpeg'),

            'stats' => [
                ['value' => '185 million', 'label' => 'monthly downloads'],
                ['value' => '24 million',  'label' => 'monthly readers'],
                ['value' => '3 million',   'label' => 'authors submit annually'],
            ],

            // Card images: public/images/
            'cards' => [
                ['title' => 'Discover open access', 'url' => '#',                  'image' => asset('images/64.jpg')],
                ['title' => 'Publish with us',      'url' => route('publish'),     'image' => asset('images/images45.jpeg')],
                ['title' => 'Track your research',  'url' => '#',                  'image' => asset('images/track.jpg')],
            ],

            'calls' => [
                [
                    'type'     => 'Collection',
                    'title'    => 'Hidden diversity: deep divergence, phylogenetics, and new insights into species delimitation and cryptic species',
                    'text'     => 'The intricacies of biodiversity are often concealed beneath the surface…',
                    'deadline' => '1 February 2027',
                    'url'      => '#',
                ],
                [
                    'type'     => 'Collection',
                    'title'    => 'Pluripotency, differentiation, and reprogramming',
                    'text'     => 'BMC Biology invites submissions to our Collection on Pluripotency…',
                    'deadline' => '17 March 2027',
                    'url'      => '#',
                ],
                [
                    'type'     => 'Collection',
                    'title'    => 'Transformative Innovations for Agricultural and Ecosystem Sustainability',
                    'text'     => 'Agriculture and ecosystems are facing unprecedented challenges…',
                    'deadline' => '1 March 2027',
                    'url'      => '#',
                ],
            ],
        ]);
    }
}