<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'seo' => SeoSetting::forPage('home'),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'seo' => SeoSetting::forPage('about', [
                'meta_title' => "About Us | " . config('site.name'),
            ]),
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'seo' => SeoSetting::forPage('services', [
                'meta_title' => "Our Services | " . config('site.name'),
            ]),
        ]);
    }

    public function service(string $slug)
    {
        $services = config('site.services');
        abort_unless(isset($services[$slug]), 404);
        $service = $services[$slug];

        return view('pages.service', [
            'slug'    => $slug,
            'service' => $service,
            'seo'     => SeoSetting::forPage('service.' . $slug, [
                'meta_title'       => $service['title'] . ' for Women in Erode | ' . config('site.short_name'),
                'meta_description' => $service['short'],
            ]),
        ]);
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'seo' => SeoSetting::forPage('gallery', [
                'meta_title' => "Gallery – Our Facility | " . config('site.name'),
            ]),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'seo' => SeoSetting::forPage('contact', [
                'meta_title' => "Contact Us | " . config('site.name'),
            ]),
        ]);
    }

    public function storeEnquiry(Request $request)
    {
        // Simple honeypot – bots fill hidden fields
        if (filled($request->input('website'))) {
            return back()->with('enquiry_success', 'Thank you! We will contact you shortly.');
        }

        $data = $request->validate([
            'name'         => 'required|string|max:120',
            'phone'        => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'email'        => 'nullable|email|max:150',
            'service'      => 'nullable|string|max:120',
            'relationship' => 'nullable|string|max:50',
            'message'      => 'nullable|string|max:2000',
            'source'       => 'nullable|string|max:30',
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $data['source']     = $data['source'] ?? 'contact';
        $data['status']     = 'new';
        $data['ip_address'] = $request->ip();

        Enquiry::create($data);

        return back()
            ->with('enquiry_success', 'Thank you, ' . e($data['name']) . '! Your enquiry has been received. Our team will call you shortly. All details are kept strictly confidential.')
            ->withFragment('enquiry');
    }

    public function sitemap()
    {
        $urls = [
            route('home'), route('about'), route('services'), route('gallery'), route('contact'),
        ];
        foreach (array_keys(config('site.services')) as $slug) {
            $urls[] = route('service.show', $slug);
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
