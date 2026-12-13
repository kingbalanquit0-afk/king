<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Resume;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    // RESUME: Upload or replace
    public function resumeStore(Request $request)
    {
        $request->validate([
            'resume' => 'required|file|mimes:pdf,png,jpg,jpeg,webp,doc,docx|max:10240',
        ]);

        $file = $request->file('resume');
        $path = $file->store('resumes', 'public');

        $resume = Resume::first();

        if ($resume) {
            Storage::disk('public')->delete($resume->file_path);

            $resume->update([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        } else {
            Resume::create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        return back()->with('success', 'Resume uploaded successfully!');
    }

    // RESUME: Download original file
    public function resumeDownload()
    {
        $resume = Resume::first();

        if (!$resume || !Storage::disk('public')->exists($resume->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $resume->file_path,
            $resume->original_name
        );
    }

    // RESUME: Delete
    public function resumeDestroy()
    {
        $resume = Resume::first();

        if ($resume) {
            Storage::disk('public')->delete($resume->file_path);
            $resume->delete();
        }

        return back()->with('success', 'Resume deleted successfully!');
    }

    // CERTIFICATES: Upload multiple images
    public function certificateStore(Request $request)
    {
        $request->validate([
            'certificates' => 'required|array|min:1',
            'certificates.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        foreach ($request->file('certificates') as $file) {
            $path = $file->store('certificates', 'public');

            Certificate::create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        return back()->with('success', 'Certificates uploaded successfully!');
    }

    // CERTIFICATES: Delete
    public function certificateDestroy(Certificate $certificate)
    {
        Storage::disk('public')->delete($certificate->file_path);
        $certificate->delete();

        return back()->with('success', 'Certificate deleted successfully!');
    }

    // HOME PAGE: Upload or replace profile picture
    public function profileImageStore(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('profile_image');
        $setting = SiteSetting::firstOrCreate([]);

        if ($setting->profile_image_path) {
            Storage::disk('public')->delete($setting->profile_image_path);
        }

        $path = $file->store('profile', 'public');

        $setting->update([
            'profile_image_path' => $path,
        ]);

        return back()->with('success', 'Home page picture updated successfully!');
    }

    // HOME PAGE: Remove profile picture
    public function profileImageDestroy()
    {
        $setting = SiteSetting::first();

        if ($setting && $setting->profile_image_path) {
            Storage::disk('public')->delete($setting->profile_image_path);

            $setting->update([
                'profile_image_path' => null,
            ]);
        }

        return back()->with('success', 'Home page picture removed successfully!');
    }
}