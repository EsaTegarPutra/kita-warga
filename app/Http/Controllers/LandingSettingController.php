<?php

namespace App\Http\Controllers;

use App\Models\BaganLanding;
use App\Models\BannerLanding;
use App\Models\EventLanding;
use App\Models\GalleryLanding;
use App\Models\GeneralLanding;
use App\Models\ProfileLanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class LandingSettingController extends Controller
{
    public function index(Request $request)
    {
        $generalLanding = GeneralLanding::first();
        $profileLanding = ProfileLanding::first();
        $banners = BannerLanding::orderBy('id', 'desc')->get();
        $galleries = GalleryLanding::orderBy('id', 'desc')->get();
        $bagans = BaganLanding::orderBy('id', 'desc')->get();
        $events = EventLanding::orderBy('id', 'desc')->get();

        $banner = null;
        $gallery = null;
        $bagan = null;
        $event = null;

        // kalau klik edit
        if ($request->filled('edit_banner')) {
            $banner = BannerLanding::find($request->edit_banner);
        }
        if ($request->filled('edit_gallery')) {
            $gallery = GalleryLanding::find($request->edit_gallery);
        }
        if ($request->filled('edit_bagan')) {
            $bagan = BaganLanding::find($request->edit_bagan);
        }
        if ($request->filled('edit_event')) {
            $event = EventLanding::find($request->edit_event);
        }
        return view('admin.setting.index', compact('generalLanding', 'profileLanding', 'banners', 'galleries', 'bagans', 'events', 'banner', 'gallery', 'bagan', 'event'));
    }

    public function updateGeneralLanding(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'area_code' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'phone_number' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'start_day' => 'nullable|string|max:20',
            'end_day' => 'nullable|string|max:20',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'facebook' => 'nullable|string',
            'instagram' => 'nullable|string',
            'youtube' => 'nullable|string',
            'tiktok' => 'nullable|string',
            'twitter' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'leader_name' => 'nullable|string|max:255',
            'leader_position' => 'nullable|string|max:255',
            'leader_greeting' => 'nullable|string',
            'leader_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',

            // System
            'maintenance_mode' => 'nullable',

        ]);

        $generalLanding = GeneralLanding::first();

        if (!$generalLanding) {
            $generalLanding = new GeneralLanding();
            $generalLanding->created_by = Auth::id();
        } else {
            $generalLanding->updated_by = Auth::id();
        }

        // Upload leader_photo kalau ada
        if ($request->hasFile('leader_photo')) {
            if ($generalLanding->leader_photo) {
                Storage::disk('public')->delete($generalLanding->leader_photo);
            }
            $validated['leader_photo'] = $request->file('leader_photo')->store('general-landing', 'public');
        }

        // ===== UPLOAD LOGO + UPDATE FAVICON =====
        if ($request->hasFile('logo')) {

            if ($generalLanding->logo) {
                Storage::disk('public')->delete($generalLanding->logo);
            }

            $logoPath = $request->file('logo')->store('general-landing', 'public');
            $validated['logo'] = $logoPath;

            // ===== BUAT FAVICON =====
            $manager = new ImageManager(new Driver());

            $image = $manager->read(storage_path('app/public/' . $logoPath));

            $image->resize(64, 64)
                ->save(public_path('favicon.png'));
        }

        // Checkbox handling (penting!)
        $validated['maintenance_mode'] = $request->has('maintenance_mode');

        $generalLanding->fill($validated);
        $generalLanding->save();

        return redirect()
            ->route('admin.setting.setting_page', ['tab' => 'general'])
            ->with('success', 'Informasi Umum & favicon berhasil diperbarui');
    }

    public function updateProfileLanding(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history_description' => 'nullable|string',
            'history_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $profileLanding = ProfileLanding::first();

        if (!$profileLanding) {
            $profileLanding = new ProfileLanding();
            $profileLanding->created_by = Auth::id();
        } else {
            $profileLanding->updated_by = Auth::id();
        }

        if ($request->hasFile('history_picture')) {
            if ($profileLanding->history_picture) {
                Storage::disk('public')->delete($profileLanding->history_picture);
            }
            $validated['history_picture'] = $request->file('history_picture')->store('profile-landing', 'public');
        }

        $profileLanding->fill($validated);
        $profileLanding->save();

        return redirect()
            ->route('admin.setting.setting_page', ['tab' => 'profile'])
            ->with('success', 'Profil berhasil diperbarui');
    }

    public function storeBanner(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('picture')->store('banners', 'public');

        BannerLanding::create([
            'title' => $request->title,
            'picture' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'banner'])->with('success', 'Banner berhasil ditambahkan');
    }

    public function updateBanner(Request $request, $id)
    {
        $banner = BannerLanding::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            Storage::disk('public')->delete($banner->picture);
            $banner->picture = $request->file('picture')->store('banners', 'public');
        }

        $banner->title = $request->title;
        $banner->updated_by = Auth::id();
        $banner->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'banner'])->with('success', 'Banner berhasil diperbarui');
    }

    public function destroyBanner($id)
    {
        $banner = BannerLanding::findOrFail($id);

        Storage::disk('public')->delete($banner->picture);
        $banner->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'banner'])->with('success', 'Banner berhasil dihapus');
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('picture')->store('galleries', 'public');

        GalleryLanding::create([
            'title' => $request->title,
            'picture' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'gallery'])->with('success', 'Gallery berhasil ditambahkan');
    }

    public function updateGallery(Request $request, $id)
    {
        $gallery = GalleryLanding::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            Storage::disk('public')->delete($gallery->picture);
            $gallery->picture = $request->file('picture')->store('galleries', 'public');
        }

        $gallery->title = $request->title;
        $gallery->updated_by = Auth::id();
        $gallery->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'gallery'])->with('success', 'Gallery berhasil diperbarui');
    }

    public function destroyGallery($id)
    {
        $gallery = GalleryLanding::findOrFail($id);

        Storage::disk('public')->delete($gallery->picture);
        $gallery->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'gallery'])->with('success', 'Gallery berhasil dihapus');
    }

    public function storeBagan(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('picture')->store('bagans', 'public');

        BaganLanding::create([
            'title' => $request->title,
            'picture' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'profile'])->with('success', 'Bagan berhasil ditambahkan');
    }

    public function updateBagan(Request $request, $id)
    {
        $bagan = BaganLanding::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            Storage::disk('public')->delete($bagan->picture);
            $bagan->picture = $request->file('picture')->store('galleries', 'public');
        }

        $bagan->title = $request->title;
        $bagan->updated_by = Auth::id();
        $bagan->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'profile'])->with('success', 'Bagan berhasil diperbarui');
    }

    public function destroyBagan($id)
    {
        $bagan = BaganLanding::findOrFail($id);

        Storage::disk('public')->delete($bagan->picture);
        $bagan->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'profile'])->with('success', 'Bagan berhasil dihapus');
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required',
            'description' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('poster')->store('events', 'public');

        EventLanding::create([
            'title' => $request->title,
            'date' => $request->date,
            'description' => $request->description,
            'poster' => $path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.setting.setting_page', ['tab' => 'event'])->with('success', 'Event berhasil ditambahkan');
    }

    public function updateEvent(Request $request, $id)
    {
        $event = EventLanding::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required',
            'description' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            Storage::disk('public')->delete($event->poster);
            $event->poster = $request->file('poster')->store('events', 'public');
        }

        $event->title = $request->title;
        $event->date = $request->date;
        $event->description = $request->description;
        $event->updated_by = Auth::id();
        $event->save();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'event'])->with('success', 'Event berhasil diperbarui');
    }

    public function destroyEvent($id)
    {
        $event = EventLanding::findOrFail($id);

        Storage::disk('public')->delete($event->poster);
        $event->delete();

        return redirect()->route('admin.setting.setting_page', ['tab' => 'event'])->with('success', 'Event berhasil dihapus');
    }
}
