<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Page::query();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('is_active', $request->status === 'active');
        }

        $pages = $query->ordered()->paginate(10);

        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:500',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:255',
            'seo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'marketing_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle images
        $seoImagePath = null;
        $marketingImagePath = null;

        if ($request->hasFile('seo_image')) {
            $seoImagePath = $request->file('seo_image')->store('pages/seo', 'public');
            $seoImagePath = Storage::url($seoImagePath);
        }

        if ($request->hasFile('marketing_image')) {
            $marketingImagePath = $request->file('marketing_image')->store('pages/marketing', 'public');
            $marketingImagePath = Storage::url($marketingImagePath);
        }

        // Generate slug if not provided
        $slug = $request->slug ?: Str::slug($request->title);

        // Ensure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Create page
        $page = Page::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'seo_title' => $request->seo_title,
            'seo_description' => $request->seo_description,
            'seo_keywords' => $request->seo_keywords,
            'seo_image' => $seoImagePath,
            'marketing_image' => $marketingImagePath,
            'is_active' => $request->is_active ?? true,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function show(Page $page)
    {
        return redirect()->route('admin.pages.edit', $page);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Page $page)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:500',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:255',
            'seo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'marketing_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'remove_seo_image' => 'nullable|boolean',
            'remove_marketing_image' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle SEO image
        $seoImagePath = $page->seo_image;
        if ($request->hasFile('seo_image')) {
            // Delete old image if it exists
            if ($page->seo_image && strpos($page->seo_image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', 'public/', $page->seo_image);
                Storage::delete($oldPath);
            }

            $path = $request->file('seo_image')->store('pages/seo', 'public');
            $seoImagePath = Storage::url($path);
        } elseif ($request->boolean('remove_seo_image')) {
            // Delete existing image
            if ($page->seo_image && strpos($page->seo_image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', 'public/', $page->seo_image);
                Storage::delete($oldPath);
            }
            $seoImagePath = null;
        }

        // Handle marketing image
        $marketingImagePath = $page->marketing_image;
        if ($request->hasFile('marketing_image')) {
            // Delete old image if it exists
            if ($page->marketing_image && strpos($page->marketing_image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', 'public/', $page->marketing_image);
                Storage::delete($oldPath);
            }

            $path = $request->file('marketing_image')->store('pages/marketing', 'public');
            $marketingImagePath = Storage::url($path);
        } elseif ($request->boolean('remove_marketing_image')) {
            // Delete existing image
            if ($page->marketing_image && strpos($page->marketing_image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', 'public/', $page->marketing_image);
                Storage::delete($oldPath);
            }
            $marketingImagePath = null;
        }

        // Generate slug if not provided
        $slug = $request->slug ?: Str::slug($request->title);

        // Ensure slug is unique (excluding current page)
        $originalSlug = $slug;
        $counter = 1;
        while (Page::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Update page
        $page->update([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'seo_title' => $request->seo_title,
            'seo_description' => $request->seo_description,
            'seo_keywords' => $request->seo_keywords,
            'seo_image' => $seoImagePath,
            'marketing_image' => $marketingImagePath,
            'is_active' => $request->is_active ?? true,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function destroy(Page $page)
    {
        // Delete associated images
        if ($page->seo_image && strpos($page->seo_image, '/storage/') === 0) {
            $path = str_replace('/storage/', 'public/', $page->seo_image);
            Storage::delete($path);
        }

        if ($page->marketing_image && strpos($page->marketing_image, '/storage/') === 0) {
            $path = str_replace('/storage/', 'public/', $page->marketing_image);
            Storage::delete($path);
        }

        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page deleted successfully.');
    }
}