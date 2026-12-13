<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeController extends Controller
{
    // Upload or replace Resume PDF
    public function store(Request $request)
    {
        $request->validate([
            'resume' => 'required|mimes:pdf|max:10240',
        ]);

        $file = $request->file('resume');

        // Store the new PDF
        $path = $file->store('resumes', 'public');

        // Get existing resume
        $resume = Resume::first();

        if ($resume) {
            // Delete old PDF after successful upload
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

        return back()->with('success', 'Resume PDF uploaded successfully!');
    }

    // Delete Resume PDF
    public function destroy()
    {
        $resume = Resume::first();

        if ($resume) {
            Storage::disk('public')->delete($resume->file_path);
            $resume->delete();
        }

        return back()->with('success', 'Resume PDF deleted successfully!');
    }
}