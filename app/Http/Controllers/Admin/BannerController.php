<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()->orderBy('sort_order')->latest()->paginate(20);

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request, true);
        $data['image_path'] = $request->file('image')->store('banners', 'public');
        Banner::query()->create($data);

        return redirect()->route('admin.banners.index')->with('status', 'Banner created.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validateData($request, false);
        if ($request->hasFile('image')) {
            if (! empty($banner->image_path)) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $data['image_path'] = $request->file('image')->store('banners', 'public');
        }
        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('status', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        if (! empty($banner->image_path)) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('status', 'Banner removed.');
    }

    private function validateData(Request $request, bool $requireImage): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'link_url' => [
                'nullable',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }
                    if (! is_string($value)) {
                        $fail('The :attribute must be a string, URL, or path starting with /.');

                        return;
                    }
                    if (str_starts_with($value, '/')) {
                        return;
                    }
                    if (filter_var($value, FILTER_VALIDATE_URL)) {
                        return;
                    }
                    $fail('The :attribute must be a valid URL or an absolute path starting with /.');
                },
            ],
            'sort_order' => 'integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'boolean',
            'image' => ($requireImage ? 'required' : 'nullable').'|image|max:4096',
        ];
        $data = $request->validate($rules);
        $data['is_active'] = $request->boolean('is_active', true);
        unset($data['image']);

        return $data;
    }
}
