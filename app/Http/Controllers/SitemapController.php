<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Specialty;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = collect();

        // Static frontend routes
        $urls->push(route('home'));
        $urls->push(route('front.doctors.index'));
        $urls->push(route('front.hospitals.index'));
        $urls->push(route('front.services.index'));
        $urls->push(route('front.locations.index'));
        $urls->push(route('front.specialties'));
        $urls->push(route('blogs.index'));
        $urls->push(route('front.contact'));
        $urls->push(route('search'));

        // Doctors
        Doctor::where('status', 0)->get()->each(function ($doctor) use ($urls) {
            $urls->push(route('front.doctors.show', $doctor->slug));
        });

        // Hospitals
        Hospital::where('status', 0)->get()->each(function ($hospital) use ($urls) {
            $urls->push(route('front.hospitals.show', $hospital->slug));
        });

        // Specialties
        Specialty::where('status', 0)->get()->each(function ($specialty) use ($urls) {
            $urls->push(route('front.specialties').'#'.$specialty->slug);
        });

        // Blogs
        Blog::where('status', 0)->get()->each(function ($blog) use ($urls) {
            $urls->push(route('blogs.show', $blog->post_slug));
        });

        // Remove duplicates and sort
        $urls = $urls->unique()->sort();

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }
}
