<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Services\AudioWaveformService;
use App\Services\ActivityLogService;
use App\Events\ContentUpdate;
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
            ->orderBy('order_number')
            ->get();

        return view('Admin.pengumuman.index', compact('pengumuman'));
    }

    public function create()
    {
        return view('Admin.pengumuman.create');
    }

    public function edit($id)
    {
        $pengumuman = Content::findOrFail($id);

        return view('Admin.pengumuman.edit', compact('pengumuman'));
    }

    public function store(
        Request $request,
        AudioWaveformService $waveformService
    ) {
        /*
         * Validasi teks dan URL berdasarkan tipe konten.
         */
        $contentTextRules = ['nullable', 'string'];

        if ($request->type === 'quote') {
            $contentTextRules = ['required', 'string'];
        }

        if (in_array($request->type, ['youtube', 'stream'], true)) {
            $contentTextRules = ['required', 'url', 'max:2048'];
        }

        $request->validate([
            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'type' => [
                'required',
                'in:quote,image,video,audio,youtube,stream'
            ],

            'content_text' => $contentTextRules,

            'duration' => [
                'nullable',
                'integer',
                'min:1',
                'max:300'
            ],

            'order_number' => [
                'nullable',
                'integer',
                'min:1'
            ],

            'file_path' => [
                'nullable',
                'required_if:type,image,video,audio',
                'file',
                'mimes:jpg,jpeg,png,gif,mp4,mov,avi,mp3,wav,aac,mpeg',
                'max:102400'
            ],
        ], [
            'title.required' =>
                'Judul konten wajib diisi.',

            'type.in' =>
                'Jenis konten tidak valid.',

            'content_text.required' =>
                'Teks atau URL konten wajib diisi.',

            'content_text.url' =>
                'URL YouTube atau Live Streaming tidak valid.',

            'duration.integer' =>
                'Durasi harus berupa angka.',

            'order_number.integer' =>
                'Urutan tampil harus berupa angka.',

            'file_path.required_if' =>
                'File konten wajib diunggah.',

            'file_path.max' =>
                'Ukuran file terlalu besar! Maksimal ukuran yang diizinkan adalah 100 MB.',

            'file_path.mimes' =>
                'Format file tidak didukung. Harap upload file gambar, video, atau audio yang valid.'
        ]);

        $filePath = null;
        $waveform = null;

        /*
         * Upload file.
         */
        if ($request->hasFile('file_path')) {

            $filePath = $request
                ->file('file_path')
                ->store('contents', 'public');

            /*
             * Generate waveform hanya untuk audio.
             */
            if ($request->type === 'audio') {

                $absolutePath = Storage::disk('public')
                    ->path($filePath);

                $waveform = $waveformService->generate(
                    $absolutePath,
                    80
                );
            }
        }

        $masjidId = $request->user()->masjid_id;

        /*
         * Tentukan urutan.
         */
        $lastOrder = Content::where('masjid_id', $masjidId)
            ->max('order_number');

        $nextOrder = ($lastOrder ?? 0) + 1;

        $requestedOrder = $request->filled('order_number')
            ? (int) $request->order_number
            : null;

        if ($requestedOrder !== null && $requestedOrder < $nextOrder) {

            /*
             * Sisipkan pada posisi yang dipilih.
             */
            Content::where('masjid_id', $masjidId)
                ->where('order_number', '>=', $requestedOrder)
                ->increment('order_number');

            $orderNumber = $requestedOrder;
        } else {

            /*
             * Jika kosong atau terlalu besar,
             * masukkan ke urutan terakhir.
             */
            $orderNumber = $nextOrder;
        }

        /*
         * Simpan content.
         * URL YouTube dan stream disimpan di content_text.
         */
        $content = Content::create([
            'masjid_id' => $masjidId,
            'title' => $request->title,
            'type' => $request->type,

            'content_text' => in_array(
                $request->type,
                ['quote', 'youtube', 'stream'],
                true
            ) ? $request->content_text : null,

            'file_path' => $filePath,

            'waveform' => $waveform,

            'duration' => $request->duration ?? 10,

            'order_number' => $orderNumber,

            'is_active' => $request->has('is_active')
                ? 1
                : 0,

            'created_by' => $request->user()->id,
        ]);

        /*
         * Catat aktivitas.
         */
        ActivityLogService::log(
            'created',
            'Menambahkan pengumuman/konten baru.',
            [
                'content_id' => $content->id,
                'title' => $content->title,
                'type' => $content->type,
                'order_number' => $content->order_number,
                'is_active' => (bool) $content->is_active,
            ],
            $masjidId,
            $request
        );

        event(new ContentUpdate($masjidId));

        return redirect()
            ->route('admin.pengumuman.index')
            ->with(
                'success',
                'Konten berhasil ditambahkan ke slideshow TV.'
            );
    }

    public function update(
        Request $request,
        $id,
        AudioWaveformService $waveformService
    ) {
        $pengumuman = Content::findOrFail($id);

        /*
         * Simpan data lama untuk Activity Log.
         */
        $oldData = [
            'title' => $pengumuman->title,
            'type' => $pengumuman->type,
            'content_text' => $pengumuman->content_text,
            'order_number' => $pengumuman->order_number,
            'is_active' => (bool) $pengumuman->is_active,
            'has_file' => !empty($pengumuman->file_path),
        ];

        /*
         * Validasi teks dan URL berdasarkan tipe konten.
         */
        $contentTextRules = ['nullable', 'string'];

        if ($request->type === 'quote') {
            $contentTextRules = ['required', 'string'];
        }

        if (in_array($request->type, ['youtube', 'stream'], true)) {
            $contentTextRules = ['required', 'url', 'max:2048'];
        }

        $request->validate([
            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'type' => [
                'required',
                'in:quote,image,video,audio,youtube,stream'
            ],

            'content_text' => $contentTextRules,

            'duration' => [
                'nullable',
                'integer',
                'min:1',
                'max:300'
            ],

            'order_number' => [
                'nullable',
                'integer',
                'min:1'
            ],

            'file_path' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,gif,mp4,mov,avi,mp3,wav,aac,mpeg',
                'max:102400'
            ],
        ], [
            'title.required' =>
                'Judul konten wajib diisi.',

            'type.in' =>
                'Jenis konten tidak valid.',

            'content_text.required' =>
                'Teks atau URL konten wajib diisi.',

            'content_text.url' =>
                'URL YouTube atau Live Streaming tidak valid.',

            'duration.integer' =>
                'Durasi harus berupa angka.',

            'order_number.integer' =>
                'Urutan tampil harus berupa angka.',

            'file_path.max' =>
                'Ukuran file terlalu besar! Maksimal ukuran yang diizinkan adalah 100 MB.',

            'file_path.mimes' =>
                'Format file tidak didukung.',
        ]);

        /*
         * Jika tipe diubah menjadi quote, youtube, atau stream,
         * hapus file lama karena tipe tersebut tidak menggunakan upload.
         */
        if (
            in_array($request->type, ['quote', 'youtube', 'stream'], true)
            && $pengumuman->file_path
        ) {
            if (Storage::disk('public')->exists($pengumuman->file_path)) {
                Storage::disk('public')->delete($pengumuman->file_path);
            }

            $pengumuman->file_path = null;
            $pengumuman->waveform = null;
        }

        /*
         * Jika upload file baru.
         */
        if ($request->hasFile('file_path')) {

            if (
                $pengumuman->file_path &&
                Storage::disk('public')->exists(
                    $pengumuman->file_path
                )
            ) {
                Storage::disk('public')->delete(
                    $pengumuman->file_path
                );
            }

            $filePath = $request
                ->file('file_path')
                ->store('contents', 'public');

            $pengumuman->file_path = $filePath;

            if ($request->type === 'audio') {

                $absolutePath = Storage::disk('public')
                    ->path($filePath);

                $pengumuman->waveform =
                    $waveformService->generate(
                        $absolutePath,
                        80
                    );
            } else {

                $pengumuman->waveform = null;
            }
        } else {

            if ($request->type !== 'audio') {
                $pengumuman->waveform = null;
            }
        }

        $masjidId = $request->user()->masjid_id;

        /*
         * Update urutan tampil.
         */
        if ($request->filled('order_number')) {

            $oldOrder = $pengumuman->order_number;

            $maxOrder = Content::where('masjid_id', $masjidId)
                ->max('order_number');

            $newOrder = (int) $request->order_number;

            if ($maxOrder !== null && $newOrder > $maxOrder) {
                $newOrder = $maxOrder;
            }

            if ($newOrder < 1) {
                $newOrder = 1;
            }

            if ($newOrder !== $oldOrder) {

                if ($newOrder > $oldOrder) {

                    Content::where('masjid_id', $masjidId)
                        ->where('id', '!=', $pengumuman->id)
                        ->whereBetween(
                            'order_number',
                            [$oldOrder + 1, $newOrder]
                        )
                        ->decrement('order_number');

                } else {

                    Content::where('masjid_id', $masjidId)
                        ->where('id', '!=', $pengumuman->id)
                        ->whereBetween(
                            'order_number',
                            [$newOrder, $oldOrder - 1]
                        )
                        ->increment('order_number');
                }

                $pengumuman->order_number = $newOrder;
            }
        }

        /*
         * Update informasi content.
         */
        $pengumuman->title = $request->title;

        $pengumuman->type = $request->type;

        $pengumuman->content_text = in_array(
            $request->type,
            ['quote', 'youtube', 'stream'],
            true
        )
            ? $request->content_text
            : null;

        $pengumuman->duration =
            $request->duration ?? 10;

        $pengumuman->is_active =
            $request->has('is_active')
                ? 1
                : 0;

        $pengumuman->save();

        /*
         * Catat aktivitas.
         */
        ActivityLogService::log(
            'updated',
            'Memperbarui pengumuman/konten.',
            [
                'content_id' => $pengumuman->id,
                'old' => $oldData,

                'new' => [
                    'title' => $pengumuman->title,
                    'type' => $pengumuman->type,
                    'content_text' => $pengumuman->content_text,
                    'order_number' => $pengumuman->order_number,
                    'is_active' => (bool) $pengumuman->is_active,
                    'has_file' => !empty($pengumuman->file_path),
                ],

                'file_updated' =>
                    $request->hasFile('file_path'),
            ],
            $masjidId,
            $request
        );

        event(new ContentUpdate($masjidId));

        return redirect()
            ->route('admin.pengumuman.index')
            ->with(
                'success',
                'Konten berhasil diperbarui.'
            );
    }

    // Pindahkan konten ke urutan lebih atas
    public function moveUp(Request $request, $id)
    {
        $current = Content::findOrFail($id);

        $masjidId = $request->user()->masjid_id;

        $previous = Content::where('masjid_id', $masjidId)
            ->where(
                'order_number',
                '<',
                $current->order_number
            )
            ->orderBy('order_number', 'desc')
            ->first();

        if ($previous) {

            $tempOrder = $current->order_number;

            $current->order_number =
                $previous->order_number;

            $previous->order_number =
                $tempOrder;

            $current->save();
            $previous->save();

            ActivityLogService::log(
                'updated',
                'Mengubah urutan pengumuman/konten.',
                [
                    'content_id' => $current->id,
                    'from_order' => $tempOrder,
                    'to_order' => $current->order_number,
                    'swapped_with' => $previous->id,
                ],
                $masjidId,
                $request
            );

            event(new ContentUpdate($masjidId));
        }

        return redirect()
            ->route('admin.pengumuman.index');
    }

    // Pindahkan konten ke urutan lebih bawah
    public function moveDown(Request $request, $id)
    {
        $current = Content::findOrFail($id);

        $masjidId = $request->user()->masjid_id;

        $next = Content::where('masjid_id', $masjidId)
            ->where(
                'order_number',
                '>',
                $current->order_number
            )
            ->orderBy('order_number', 'asc')
            ->first();

        if ($next) {

            $tempOrder = $current->order_number;

            $current->order_number =
                $next->order_number;

            $next->order_number =
                $tempOrder;

            $current->save();
            $next->save();

            ActivityLogService::log(
                'updated',
                'Mengubah urutan pengumuman/konten.',
                [
                    'content_id' => $current->id,
                    'from_order' => $tempOrder,
                    'to_order' => $current->order_number,
                    'swapped_with' => $next->id,
                ],
                $masjidId,
                $request
            );

            event(new ContentUpdate($masjidId));
        }

        return redirect()
            ->route('admin.pengumuman.index');
    }

    // Menghapus data dari database
    public function destroy(Request $request, $id)
    {
        $content = Content::findOrFail($id);

        $deletedData = [
            'content_id' => $content->id,
            'title' => $content->title,
            'type' => $content->type,
            'order_number' => $content->order_number,
            'is_active' => (bool) $content->is_active,
            'has_file' => !empty($content->file_path),
        ];

        if (
            $content->file_path &&
            Storage::disk('public')->exists(
                $content->file_path
            )
        ) {
            Storage::disk('public')->delete(
                $content->file_path
            );
        }

        $content->delete();

        ActivityLogService::log(
            'deleted',
            'Menghapus pengumuman/konten.',
            $deletedData,
            $request->user()->masjid_id,
            $request
        );

        event(new ContentUpdate(
            $request->user()->masjid_id
        ));

        return redirect()
            ->route('admin.pengumuman.index')
            ->with(
                'success',
                'Konten berhasil dihapus.'
            );
    }
}
