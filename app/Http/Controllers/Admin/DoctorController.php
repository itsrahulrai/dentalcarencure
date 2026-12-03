<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:500'],
            'instagram_url' => ['nullable', 'string', 'max:500'],
            'linkedin_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $imagePath = $request->hasFile('image_file')
            ? $this->uploadImage($request->file('image_file'))
            : 'images/doctor-1.jpg';

        Doctor::create([
            'name' => $data['name'],
            'qualification' => $data['qualification'] ?? null,
            'bio' => $data['bio'] ?? null,
            'image' => $imagePath,
            'phone' => $data['phone'] ?? '+91- 9310999214',
            'email' => $data['email'] ?? 'drmansiarora@gmail.com',
            'facebook_url' => $data['facebook_url'] ?? null,
            'instagram_url' => $data['instagram_url'] ?? null,
            'linkedin_url' => $data['linkedin_url'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => true,
        ]);

        return back()->with('success', 'Doctor added successfully!');
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:500'],
            'instagram_url' => ['nullable', 'string', 'max:500'],
            'linkedin_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $imagePath = $doctor->image;
        if ($request->hasFile('image_file')) {
            $this->deleteLocalFile($doctor->image);
            $imagePath = $this->uploadImage($request->file('image_file'));
        }

        $doctor->update([
            'name' => $data['name'],
            'qualification' => $data['qualification'] ?? null,
            'bio' => $data['bio'] ?? null,
            'image' => $imagePath,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'facebook_url' => $data['facebook_url'] ?? null,
            'instagram_url' => $data['instagram_url'] ?? null,
            'linkedin_url' => $data['linkedin_url'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Doctor updated successfully!');
    }

    public function toggle(Doctor $doctor)
    {
        $doctor->update(['is_active' => !$doctor->is_active]);

        return back()->with('success', $doctor->is_active ? 'Doctor enabled on website.' : 'Doctor hidden from website.');
    }

    public function destroy(Doctor $doctor)
    {
        $this->deleteLocalFile($doctor->image);
        $doctor->delete();

        return back()->with('success', 'Doctor deleted.');
    }

    protected function uploadImage($file): string
    {
        $dir = public_path('uploads/doctors');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/doctors/' . $filename;
    }

    protected function deleteLocalFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/doctors/')) {
            $fullPath = public_path($path);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}
