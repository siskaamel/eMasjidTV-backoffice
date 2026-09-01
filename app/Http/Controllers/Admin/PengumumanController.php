<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengumumanController extends Controller
{
    // Menampilkan daftar konten/pengumuman milik masjid yang sedang login
    public function index(Request $request)
    {
        $user = $request->user();
        $masjidId = $user->masjid_id;

        $pengumuman = Content::where('masjid_id', $masjidId)
            ->latest()
            ->get();

        return view('Admin.pengumuman.index', compact('pengumuman'));
    }

    public function create()
    {
        return view('Admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => ['nullable', 'string', 'max:255'],
            'media_title'  => ['nullable', 'string', 'max:255'],
            'type'         => ['required', 'in:quote,image,video,audio'],
            'content_text' => ['nullable', 'required_if:type,quote', 'string'],
            'file_path'    => ['nullable', 'required_if:type,image,video,audio', 'file', 'mimes:jpg,jpeg,png,gif,mp4,mov,avi,mp3,wav,aac,mpeg', 'max:51200'], 
        ], [
            'file_path.max' => 'Ukuran file terlalu besar! Maksimal ukuran yang diizinkan adalah 50 MB.',
            'file_path.mimes' => 'Format file tidak didukung. Harap upload file gambar, video, atau audio yang valid.'
        ]);

        // 1. Ambil judul murni berdasarkan jenis konten yang diinputkan admin
        $title = null;
        if ($request->type === 'quote') {
            $title = $request->title;
        } else {
            $title = $request->media_title;
        }

        // 2. Jika admin sama sekali tidak mengisi judul, berikan teks cadangan default
        if (empty($title)) {
            switch ($request->type) {
                case 'image': 
                    $title = 'Gambar / Poster Slideshow'; 
                    break;
                case 'video': 
                    $title = 'Video Kajian Slideshow'; 
                    break;
                case 'audio': 
                    $title = 'Audio Murottal Slideshow'; 
                    break;
                default: 
                    $title = 'Pengumuman Masjid'; 
                    break;
            }
        }

        $filePath = null;
        if ($request->hasFile('file_path')) {
            $filePath = $request->file('file_path')->store('contents', 'public');
        }

        Content::create([
            'masjid_id'    => $request->user()->masjid_id,
            'title'        => $title,
            'type'         => $request->type,
            'content_text' => $request->type === 'quote' ? $request->content_text : null,
            'file_path'    => $filePath,
            'is_active'    => $request->has('is_active') ? 1 : 0,
            'created_by'   => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Konten berhasil ditambahkan ke slideshow TV.');
    }

    // Menghapus data dari database
    public function destroy($id)
    {
        $content = Content::findOrFail($id);

        if ($content->file_path && Storage::disk('public')->exists($content->file_path)) {
            Storage::disk('public')->delete($content->file_path);
        }

        $content->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Konten berhasil dihapus.');
    }
}