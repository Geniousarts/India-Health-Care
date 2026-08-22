<x-front-layout>

    @php
        $doctors = App\Models\Doctor::where('status', 0)->where('featured', 1)->get();
        $hospitals = App\Models\Hospital::where('status', 0)->where('featured', 1)->get();
        $specialties = App\Models\Specialty::withCount('doctors')->where('status', 0)->get();
    @endphp
    @section('main')
    @section('title', $template->site_title)
    @section('meta_description', $template->meta_description ?? '')
    @section('meta_keywords', $template->meta_keywords ?? '')

    <x-home.hero />
    <x-home.doctors :$doctors />
    <x-home.hospitals :$hospitals />
    <x-home.specialty :$specialties />
    {{-- <x-home.home-why-choose />
    <x-home.home-logos :$brands />
    <x-home.home-values />
    <x-home.home-service :$categories />
    <x-home.home-testimonials :$testimonials /> --}}
    <x-home.blog :blogs='$recentBlogs' />

    {{-- <x-home.home-call   /> --}}
    @section('script')
    @stop
</x-front-layout>
