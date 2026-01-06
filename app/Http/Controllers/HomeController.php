<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = [
            [
                'title' => 'Solar Energy',
                'description' => 'We design and install high-efficiency solar panel systems tailored to your energy needs.',
                'icon' => 'sun',
                'color' => 'primary'
            ],
            [
                'title' => 'Wind Power',
                'description' => 'Our wind turbine solutions provide reliable, renewable energy for your property.',
                'icon' => 'wind',
                'color' => 'primary'
            ],
            [
                'title' => 'Energy Storage',
                'description' => 'We offer advanced battery storage solutions to optimize your energy usage.',
                'icon' => 'battery-charging',
                'color' => 'primary'
            ],
            [
                'title' => 'Consulting',
                'description' => 'Our expert consultants provide guidance on renewable energy solutions and sustainability.',
                'icon' => 'users',
                'color' => 'primary'
            ]
        ];

        $projects = [
            [
                'title' => 'Green Energy Solar Farm',
                'description' => 'A large-scale solar farm providing clean energy to the community and supporting local jobs.',
                'image' => 'https://image.pollinations.ai/prompt/modern%20solar%20farm%20with%20solar%20panels%20in%20sunny%20field%20clean%20energy%20project%20800x600',
                'year' => '2022',
                'category' => 'Solar Farm'
            ],
            [
                'title' => 'EcoPower Wind Farm',
                'description' => 'A wind turbine farm providing renewable energy and supporting local economic development.',
                'image' => 'https://image.pollinations.ai/prompt/modern%20wind%20turbine%20farm%20with%20wind%20turbines%20in%20open%20field%20clean%20energy%20project%20800x600',
                'year' => '2021',
                'category' => 'Wind Farm'
            ],
            [
                'title' => 'SunPower Residential Solar',
                'description' => 'Residential solar panel installations helping homeowners reduce their energy costs and carbon footprint.',
                'image' => 'https://image.pollinations.ai/prompt/modern%20residential%20solar%20panel%20installation%20on%20rooftop%20clean%20energy%20project%20800x600',
                'year' => '2023',
                'category' => 'Residential'
            ]
        ];

        return view('welcome', compact('services', 'projects'));
    }
}