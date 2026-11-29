<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        $this->ensurePages();
        $pages = SeoSetting::orderBy('id')->get();

        return view('admin.seo.index', compact('pages'));
    }

    public function edit(SeoSetting $seo)
    {
        return view('admin.seo.edit', ['page' => $seo]);
    }

    public function update(Request $request, SeoSetting $seo)
    {
        $data = $request->validate([
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords'    => 'nullable|string|max:500',
            'canonical_url'    => 'nullable|url|max:255',
            'robots'           => 'required|string|max:50',
            'schema_json'      => 'nullable|string|max:10000',
            'og_image_file'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_og_image'  => 'nullable|boolean',
        ]);

        if (filled($data['schema_json'] ?? null)) {
            json_decode($data['schema_json']);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['schema_json' => 'Schema must be valid JSON.']);
            }
        }

        if ($request->boolean('remove_og_image')) {
            $data['og_image'] = null;
        }

        if ($request->hasFile('og_image_file')) {
            $dir = public_path('uploads/seo');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('og_image_file');
            $name = $seo->page_key . '-' . time() . '.' . $file->getClientOriginalExtension();
            $name = preg_replace('/[^a-z0-9.\-]/i', '-', $name);
            $file->move($dir, $name);
            $data['og_image'] = 'uploads/seo/' . $name;
        }

        unset($data['og_image_file'], $data['remove_og_image']);
        $seo->update($data);

        return redirect()->route('admin.seo.index')->with('success', 'SEO updated for "' . $seo->page_name . '".');
    }

    /**
     * Make sure every public page has an SEO row.
     */
    protected function ensurePages(): void
    {
        $pages = [
            'home'     => 'Home',
            'about'    => 'About Us',
            'services' => 'Services',
            'gallery'  => 'Gallery',
            'contact'  => 'Contact Us',
        ];
        foreach (config('site.services') as $slug => $s) {
            $pages['service.' . $slug] = 'Service – ' . $s['title'];
        }

        foreach ($pages as $key => $name) {
            SeoSetting::firstOrCreate(['page_key' => $key], ['page_name' => $name, 'robots' => 'index, follow']);
        }
    }
}
