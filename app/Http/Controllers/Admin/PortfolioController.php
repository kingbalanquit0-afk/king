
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
        $disk = Storage::disk('s3');

        $path = $file->store('resumes', 's3');

        if (!$path) {
            return back()->withErrors([
                'resume' => 'Resume upload failed. Please try again.'
            ]);
        }

        $resume = Resume::first();

        if ($resume) {
            $oldPath = $resume->file_path;

            $resume->update([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);

            if ($oldPath) {
                $disk->delete($oldPath);
            }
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
        $disk = Storage::disk('s3');

        if (!$resume || !$disk->exists($resume->file_path)) {
            abort(404);
        }

        return $disk->download(
            $resume->file_path,
            $resume->original_name
        );
    }

    // RESUME: Delete
    public function resumeDestroy()
    {
        $resume = Resume::first();

        if ($resume) {
            Storage::disk('s3')->delete($resume->file_path);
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

        $disk = Storage::disk('s3');

        foreach ($request->file('certificates') as $file) {
            $originalName = $file->getClientOriginalName();

            $path = $file->store('certificates', 's3');

            if (!$path) {
                return back()->withErrors([
                    'certificates' => 'A certificate upload failed. Please try again.'
                ]);
            }

            $certificate = Certificate::where(
                'original_name',
                $originalName
            )->first();

            if ($certificate) {
                $oldPath = $certificate->file_path;

                $certificate->update([
                    'file_path' => $path,
                    'original_name' => $originalName,
                ]);

                if ($oldPath) {
                    $disk->delete($oldPath);
                }
            } else {
                Certificate::create([
                    'file_path' => $path,
                    'original_name' => $originalName,
                ]);
            }
        }

        return back()->with('success', 'Certificates uploaded successfully!');
    }

    // CERTIFICATES: Delete
    public function certificateDestroy(Certificate $certificate)
    {
        Storage::disk('s3')->delete($certificate->file_path);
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

        $path = $file->store('profile', 's3');

        if (!$path) {
            return back()->withErrors([
                'profile_image' => 'Profile picture upload failed. Please try again.'
            ]);
        }

        $oldPath = $setting->profile_image_path;

        $setting->update([
            'profile_image_path' => $path,
        ]);

        if ($oldPath) {
            Storage::disk('s3')->delete($oldPath);
        }

        return back()->with('success', 'Home page picture updated successfully!');
    }

    // HOME PAGE: Remove profile picture
    public function profileImageDestroy()
    {
        $setting = SiteSetting::first();

        if ($setting && $setting->profile_image_path) {
            Storage::disk('s3')->delete($setting->profile_image_path);

            $setting->update([
                'profile_image_path' => null,
            ]);
        }

        return back()->with('success', 'Home page picture removed successfully!');
    }
}
