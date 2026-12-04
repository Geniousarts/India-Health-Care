<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Mail\EnquiryMail;
use App\Models\Blog;
use App\Models\Blogcategory;
use App\Models\Blogtag;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Hospital;
use App\Models\Location;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Specialty;
use Barryvdh\Debugbar\Facade as Debugbar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    public ?SiteSetting $template;


    public function __construct()
    {
        Debugbar::disable();
        $this->template = SiteSetting::select('site_title', 'meta_description', 'meta_keywords')->find(1);
    }

    public function index()
    {
        $template = $this->template;
        // // Get featured hospitals first, then top rated if no featured
        // $featuredHospitals = Hospital::orderByDesc('featured')
        //     ->orderByDesc('rating')
        //     ->take(6)
        //     ->get();

        // // Get featured doctors first, then top rated if no featured
        // $featuredDoctors = Doctor::with('hospital')
        //     ->orderByDesc('featured')
        //     ->orderByDesc('rating')
        //     ->take(8)
        //     ->get();

        // $specialties = Specialty::where('status', 0)
        //     ->latest()
        //     ->take(12)
        //     ->get();

        // $locations = Location::where('status', 0)
        //     ->latest()
        //     ->take(8)
        //     ->get();

        // $hospitalsCount = Hospital::where('status', 0)->count();
        // $doctorsCount = Doctor::where('status', 0)->count();
        $specialtiesCount = Specialty::where('status', 0)->count();

        $recentBlogs = Blog::where('status', 0)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.home', compact(
            // 'featuredHospitals',
            // 'featuredDoctors',
            // 'specialties',
            // 'locations',
            // 'hospitalsCount',
            'template',
            'specialtiesCount',
            'recentBlogs'
        ));
    }

    public function pages($slug)
    {

        $template = $this->template;
        $menu = Menu::select('id', 'url')->where('url', $slug)->where('status', 0)->with('meta')->first();
        if (! $menu) {
            abort(404);
        }
        $page = Page::where('menu_id', $menu->id)->where('status', 0)->firstOrFail();
        if (! $page) {
            abort(404);
        }

        return view('frontend.page', compact('template', 'menu', 'page'));
    }

    public function hospitals(Request $request)
    {
        $menu = Menu::select('id', 'url')->where('url', 'hospitals')->where('status', 0)->with('meta')->first();
        $template = $this->template;
        $hospitals = Hospital::where('status', 0)->where('rating', '>', 0)
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('address', 'like', '%'.$request->search.'%')
                    ->orWhere('short_description', 'like', '%'.$request->search.'%');
            })
            ->when($request->location, function ($query) use ($request) {
                $query->where('location_ids', 'like', '%'.$request->location.'%');
            })
            ->when($request->specialty, function ($query) use ($request) {
                $query->where('specialty_ids', 'like', '%'.$request->specialty.'%');
            })
            ->when($request->min_rating, function ($query) use ($request) {
                $query->where('rating', '>=', $request->min_rating);
            })
            ->when($request->min_beds, function ($query) use ($request) {
                $query->where('number_of_beds', '>=', $request->min_beds);
            })
            ->when($request->featured, function ($query) {
                $query->where('featured', 1);
            })
            ->when($request->sort, function ($query) use ($request) {
                switch ($request->sort) {
                    case 'rating':
                        $query->orderByDesc('rating');
                        break;
                    case 'beds':
                        $query->orderByDesc('number_of_beds');
                        break;
                    case 'name':
                        $query->orderBy('name');
                        break;
                    default:
                        $query->latest();
                }
            }, function ($query) {
                $query->latest()->orderByDesc('rating');
            })
            ->paginate(12);

        $locations = Location::where('status', 0)->get();
        $specialties = Specialty::where('status', 0)->get();

        return view('frontend.hospitals.index', compact('hospitals', 'template', 'menu', 'locations', 'specialties'));
    }

    public function hospitalShow($slug)
    {
        $hospital = Hospital::where('slug', $slug)->with('meta')
            ->where('status', 0)
            ->firstOrFail();

        $doctors = Doctor::whereIn('id', explode(',', $hospital->doctor_ids ?? ''))->get();

        $specialties = Specialty::whereIn('id', explode(',', $hospital->specialty_ids ?? ''))->get();
        $facilities = Facility::whereIn('id', explode(',', $hospital->facilities_ids ?? ''))->get();
        $branches = $hospital->branches()->where('status', 0)->get();
        $template = SiteSetting::find(1);

        return view('frontend.hospitals.show', compact('template', 'hospital', 'doctors', 'specialties', 'facilities', 'branches'));
    }

    public function doctors(Request $request)
    {
        $menu = Menu::select('id', 'url')->where('url', 'doctors')->where('status', 0)->with('meta')->first();
        $template = $this->template;
        $doctors = Doctor::where('status', 0)
            ->with('hospital')
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', '%'.$search.'%')
                        ->orWhere('last_name', 'like', '%'.$search.'%')
                        ->orWhere('middle_name', 'like', '%'.$search.'%')
                        ->orWhereRaw("CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE ?", ['%'.$search.'%'])
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%'.$search.'%'])
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('short_description', 'like', '%'.$search.'%');
                });
            })
            ->when($request->specialty, function ($query) use ($request) {
                $query->whereHas('specialties', function ($q) use ($request) {
                    $q->where('specialties.id', $request->specialty);
                });
            })
            ->when($request->hospital, function ($query) use ($request) {
                $query->where('hospital_id', $request->hospital);
            })
            ->when($request->gender, function ($query) use ($request) {
                $query->where('gender', $request->gender);
            })
            ->when($request->featured, function ($query) {
                $query->where('featured', 1);
            })
            ->when($request->min_price, function ($query) use ($request) {
                $query->where('consultation_price', '>=', $request->min_price);
            })
            ->when($request->max_price, function ($query) use ($request) {
                $query->where('consultation_price', '<=', $request->max_price);
            })
            ->when($request->sort, function ($query) use ($request) {
                switch ($request->sort) {
                    case 'rating':
                        $query->orderByDesc('rating');
                        break;
                    case 'price_low':
                        $query->orderBy('consultation_price');
                        break;
                    case 'price_high':
                        $query->orderByDesc('consultation_price');
                        break;
                    case 'name':
                        $query->orderBy('first_name');
                        break;
                    default:
                        $query->orderByDesc('rating')->latest();
                }
            }, function ($query) {
                $query->orderByDesc('rating')
                    ->latest();
            })
            ->paginate(12);

        $hospitals = Hospital::where('status', 0)->get();
        $specialties = Specialty::where('status', 0)->get();
        $locations = Location::where('status', 0)->get();

        return view('frontend.doctors.index', compact('doctors', 'template', 'menu', 'hospitals', 'specialties', 'locations'));
    }

    public function doctorsBySpecialty($slug)
    {
        $specialty = Specialty::where('slug', $slug)->where('status', 0)->firstOrFail();

        request()->merge(['specialty' => $specialty->id]);

        return $this->doctors(request());
    }

    public function doctorShow($slug)
    {
        $doctor = Doctor::where('slug', $slug)
            ->where('status', 0)
            ->with('hospital', 'meta') // Eager load the meta relationship
            ->firstOrFail();

        $specialtyNames = $doctor->specialties->pluck('name')->toArray();

        $serviceNames = $doctor->services->pluck('name')->toArray();

        $relatedDoctors = Doctor::where('id', '!=', $doctor->id)
            ->where('hospital_id', $doctor->hospital_id)
            ->where('status', 0)
            ->take(4)
            ->get();
        $template = SiteSetting::find(1);

        return view('frontend.doctors.show', compact('template', 'doctor', 'specialtyNames', 'serviceNames', 'relatedDoctors'));
    }

    public function services()
    {
        $services = Service::where('status', 0)->get();

        return view('frontend.services.index', compact('services'));
    }

    public function locations()
    {
        $locations = Location::where('status', 0)->latest()->get();

        return view('frontend.locations.index', compact('locations'));
    }

    public function blogs(Request $request)
    {
        $template = $this->template;
        $menu = Menu::select('id', 'url')->where('url', 'blogs')->where('status', 0)->with('meta')->first();

        $blogs = Blog::where('status', 0)
            ->when($request->category, function ($query) use ($request) {
                $query->where('blogcat_id', $request->category);
            })
            ->when($request->tag, function ($query) use ($request) {
                $query->where('post_tags', 'like', '%'.$request->tag.'%');
            })
            ->when($request->search, function ($query) use ($request) {
                $query->where('post_title', 'like', '%'.$request->search.'%')
                    ->orWhere('short_descp', 'like', '%'.$request->search.'%');
            })
            ->latest()
            ->paginate(9);

        $categories = Blogcategory::where('status', 0)->get();
        $tags = Blogtag::where('status', 0)->get();
        $recentBlogs = Blog::where('status', 0)->latest()->take(5)->get();

        return view('frontend.blog', compact('blogs', 'template', 'menu', 'categories', 'tags', 'recentBlogs'));
    }

    public function blogShow($slug)
    {
        $template = $this->template;
        $blog = Blog::where('post_slug', $slug)->with('meta')->where('status', 0)->firstOrFail();

        $relatedBlogs = Blog::where('id', '!=', $blog->id)
            ->where('blogcat_id', $blog->blogcat_id)
            ->where('status', 0)
            ->latest()
            ->take(3)
            ->get();

        $categories = Blogcategory::where('status', 0)->get();
        $recentBlogs = Blog::where('status', 0)->latest()->take(5)->get();

        return view('frontend.blog-details', compact('blog', 'template', 'relatedBlogs', 'categories', 'recentBlogs'));
    }

    public function specialties()
    {
        $template = $this->template;
        $menu = Menu::select('id', 'url')->where('url', 'specialties')->where('status', 0)->with('meta')->first();

        $specialties = Specialty::where('status', 0)->withCount('doctors')->get();

        return view('frontend.specialties', compact('specialties', 'template', 'menu'));
    }

    public function contact()
    {
        $template = SiteSetting::select('site_title', 'meta_description', 'meta_keywords','phone','email')->find(1);;
        $menu = Menu::select('id', 'url')->where('url', 'specialties')->where('status', 0)->with('meta')->first();

        return view('frontend.contact', compact('template', 'menu'));
    }

    public function thankyou()
    {

        $template = $this->template;
        $menu = Menu::select('id', 'url')->where('url', 'thankyou')->where('status', 0)->with('meta')->first();

        return view('frontend.thankyou', compact('template', 'menu'));
    }

    public function contactsend(Request $request)
    {

        // Validate the incoming request data
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'subject' => 'required',
            'message' => 'required|string',
        ]);

        // Retrieve site settings
        $siteSetting = SiteSetting::select('site_title', 'email','send_email')->find(1);

        if (! $siteSetting) {
            return back()->withErrors(['site' => 'Site settings not found.'])->withInput();
        }

        // Prepare email data
         $subject = 'Enquiry Form - '.$siteSetting->site_title;
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'user_subject' => $request->subject,
            'subject' =>$subject,
            'message' => $request->message
        ];

        try {
            // Send the email
            $recipient = $siteSetting->send_email; // Or use $siteSetting->email if dynamic

		 //  $recipient = "chamanrastogi@gmail.com";

            Mail::to($recipient)->send(new ContactMail($data));

            // Return thank you view with notification
            return view('frontend.thankyou')->with([
                'message' => 'Thank you for contacting us!',
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            Log::error('Contact Mail Error: '.$e->getMessage());

            return back()->withErrors([
                'email' => 'Failed to send your message. Please try again later.',
            ])->withInput();
        }
    }

    public function enquirysend(Request $request)
    {

        // Validate the incoming request data
        $validated = $request->validate(
            [
                'patient_name' => 'required|string|min:2|max:100',
                'whatsapp_number' => ['required', 'regex:/^\+?[1-9]\d{6,14}$/'],
                'country_name' => 'required|string|max:100',
                'treatment_history' => 'required|string|min:5',
            ],
            [
                'patient_name.required' => 'Please enter your full name.',
                'patient_name.min' => 'Please enter your full name (at least 2 characters).',

                'whatsapp_number.required' => 'Please enter your WhatsApp number.',
                'whatsapp_number.regex' => 'Please enter a valid WhatsApp number (7–15 digits).',

                'country_name.required' => 'Please enter your country.',

                'treatment_history.required' => 'Please describe your condition.',
                'treatment_history.min' => 'Please describe your condition briefly (at least 5 characters).',
            ]
        );
        $type = 0;
        if (isset($request->hospital_id)) {
            $type = 1;
            $hospital = Hospital::where('id', $request->hospital_id)->value('name') ?? '';
        } elseif (isset($request->doctor_id)) {
            $type = 2;
            $hospital = Doctor::where('id', $request->doctor_id)->first()->full_name ?? '';
        } else {
            $type = 0;
            $hospital = 'Home Page';
        }

        // Retrieve site settings
        $siteSetting = SiteSetting::select('site_title', 'email','send_email')->find(1);

        if (! $siteSetting) {
            return back()->withErrors(['site' => 'Site settings not found.'])->withInput();
        }

        // Prepare email data
        $subject = 'Enquiry Form - '.$hospital;
        $url = url()->previous();
        $data = [
            'patient_name' => $validated['patient_name'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'country_name' => $validated['country_name'],
            'treatment_history' => $validated['treatment_history'],
            'type' => $type,
            'hospital' => $hospital,
            'subject' => $subject,
            'profile_link' => $url,
        ];

        try {
            // Send the email
            $recipient = $siteSetting->send_email; // Or use $siteSetting->email if dynamic
            Mail::to($recipient)->send(new EnquiryMail($data));

            // Return thank you view with notification
            return view('frontend.thankyou')->with([
                'message' => 'Thank you for contacting us!',
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            Log::error('Enquiry Mail Error: '.$e->getMessage());

            return back()->withErrors([
                'email' => 'Failed to send your message. Please try again later.',
            ])->withInput();
        }
    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        $doctors = Doctor::where('status', 0)
            ->where(function ($q) use ($query) {
                $q->where('first_name', 'like', '%'.$query.'%')
                    ->orWhere('last_name', 'like', '%'.$query.'%');
            })
            ->with('hospital')
            ->take(5)
            ->get();

        $hospitals = Hospital::where('status', 0)
            ->where('name', 'like', '%'.$query.'%')
            ->take(5)
            ->get();

        $specialties = Specialty::latest()
            ->take(12)
            ->get();

        return response()->json([
            'doctors' => $doctors,
            'hospitals' => $hospitals,
            'specialties' => $specialties,
        ]);
    }
}
