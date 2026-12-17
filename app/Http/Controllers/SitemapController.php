<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Specialty;
use Symfony\Component\HttpFoundation\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = collect();

        // Static frontend routes
        $urls->push(['url' => route('home'), 'lastmod' => now()]);
        $urls->push(['url' => route('front.doctors.index'), 'lastmod' => now()]);
        $urls->push(['url' => route('front.hospitals.index'), 'lastmod' => now()]);
        $urls->push(['url' => route('front.services.index'), 'lastmod' => now()]);
        $urls->push(['url' => route('front.locations.index'), 'lastmod' => now()]);
        $urls->push(['url' => route('front.specialties'), 'lastmod' => now()]);
        $urls->push(['url' => route('blogs.index'), 'lastmod' => now()]);
        $urls->push(['url' => route('front.contact'), 'lastmod' => now()]);
        $urls->push(['url' => route('search'), 'lastmod' => now()]);

        // Doctors
        Doctor::where('status', 0)->get()->each(function ($doctor) use ($urls) {
            $urls->push(['url' => route('front.doctors.show', $doctor->slug), 'lastmod' => $doctor->updated_at]);
        });

        // Hospitals
        Hospital::where('status', 0)->get()->each(function ($hospital) use ($urls) {
            $urls->push(['url' => route('front.hospitals.show', $hospital->slug), 'lastmod' => $hospital->updated_at]);
        });

        // Specialties
        Specialty::where('status', 0)->each(function ($specialty) use ($urls) {
            $urls->push(['url' => route('front.doctors.specialty', $specialty->slug), 'lastmod' => now()]);
        });

        // Blogs
        Blog::where('status', 0)->get()->each(function ($blog) use ($urls) {
            $urls->push(['url' => route('blogs.show', $blog->post_slug), 'lastmod' => $blog->updated_at]);
        });

        // Remove duplicate URLs and sort
        $urls = $urls->unique('url')->sortBy('url')->values();

        return $this->renderSitemap($urls);
    }

    public function hospitalIndex()
    {
        $urls = collect();

        $urls->push(['url' => route('front.hospitals.index'), 'lastmod' => now()]);

        Hospital::where('status', 0)->get()->each(function ($hospital) use ($urls) {
            $urls->push(['url' => route('front.hospitals.show', $hospital->slug), 'lastmod' => $hospital->updated_at]);
        });

        $urls = $urls->unique('url')->sortBy('url')->values();

        return $this->renderSitemap($urls);
    }

    public function doctorIndex()
    {
        $urls = collect();

        $urls->push(['url' => route('front.doctors.index'), 'lastmod' => now()]);

        Doctor::where('status', 0)->get()->each(function ($doctor) use ($urls) {
            $urls->push(['url' => route('front.doctors.show', $doctor->slug), 'lastmod' => $doctor->updated_at]);
        });

        $urls = $urls->unique('url')->sortBy('url')->values();

        return $this->renderSitemap($urls);
    }

    public function specialtyIndex()
    {
        $urls = collect();

        $urls->push(['url' => route('front.specialties'), 'lastmod' => now()]);

        Specialty::where('status', 0)->each(function ($specialty) use ($urls) {
            $urls->push(['url' => route('front.doctors.specialty', $specialty->slug), 'lastmod' => now()]);
        });

        $urls = $urls->unique('url')->sortBy('url')->values();

        return $this->renderSitemap($urls);
    }

    public function blogIndex()
    {
        $urls = collect();

        $urls->push(['url' => route('blogs.index'), 'lastmod' => now()]);

        Blog::where('status', 0)->get()->each(function ($blog) use ($urls) {
            $urls->push(['url' => route('blogs.show', $blog->post_slug), 'lastmod' => $blog->updated_at]);
        });

        $urls = $urls->unique('url')->sortBy('url')->values();

        return $this->renderSitemap($urls);
    }

    protected function renderSitemap($urls): Response
    {
        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }
}
