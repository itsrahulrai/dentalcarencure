<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PatientSpeak;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientSpeakController extends Controller
{
    public function index()
    {
        $videos = PatientSpeak::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.patient-speaks.index', compact('videos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'video_file' => ['required', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $path = $this->uploadVideo($request->file('video_file'));

        PatientSpeak::create([
            'title' => $data['title'] ?: 'Patient Testimonial',
            'video_path' => $path,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => true,
        ]);

        return back()->with('success', 'Patient Speaks video added successfully!');
    }

    public function update(Request $request, PatientSpeak $patientSpeak)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $path = $patientSpeak->video_path;
        if ($request->hasFile('video_file')) {
            $this->deleteLocalFile($patientSpeak->video_path);
            $path = $this->uploadVideo($request->file('video_file'));
        }

        $patientSpeak->update([
            'title' => $data['title'] ?: 'Patient Testimonial',
            'video_path' => $path,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Patient Speaks video updated successfully!');
    }

    public function toggle(PatientSpeak $patientSpeak)
    {
        $patientSpeak->update(['is_active' => !$patientSpeak->is_active]);

        return back()->with('success', $patientSpeak->is_active ? 'Video enabled on homepage.' : 'Video hidden from homepage.');
    }

    public function destroy(PatientSpeak $patientSpeak)
    {
        $this->deleteLocalFile($patientSpeak->video_path);
        $patientSpeak->delete();

        return back()->with('success', 'Patient Speaks video deleted.');
    }

    protected function uploadVideo($file): string
    {
        $dir = public_path('uploads/patient-speaks');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/patient-speaks/' . $filename;
    }

    protected function deleteLocalFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/patient-speaks/')) {
            $fullPath = public_path($path);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}
