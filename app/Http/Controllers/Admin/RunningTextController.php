<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RunningText;
use App\Events\ContentUpdate;
use Illuminate\Http\Request;

class RunningTextController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $masjidId = $user->masjid_id;

        $runningTexts = RunningText::where('masjid_id', $masjidId)
            ->orderBy('order_number')
            ->latest()
            ->get();

        return view('Admin.runningtext.index', compact('runningTexts'));
    }

    public function create()
    {
        return view('Admin.runningtext.create');
    }

    public function edit($id)
    {
        $runningText = RunningText::findOrFail($id);

        return view('Admin.runningtext.edit', compact('runningText'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'text' => [
                'required',
                'string',
            ],

            'order_number' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ], [
            'text.required' => 'Isi teks berjalan wajib diisi.',
        ]);

        RunningText::create([
            'masjid_id' => $request->user()->masjid_id,

            'text' => $request->text,

            'order_number' => $request->order_number ?? 1,

            'is_active' => $request->has('is_active')
                ? 1
                : 0,

            'created_by' => $request->user()->id,
        ]);

        event(new ContentUpdate($request->user()->masjid_id));

        return redirect()
            ->route('admin.running-text.index')
            ->with(
                'success',
                'Teks berjalan berhasil ditambahkan.'
            );
    }

    public function update(Request $request, $id)
    {
        $runningText = RunningText::findOrFail($id);

        $request->validate([
            'text' => [
                'required',
                'string',
            ],

            'order_number' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ], [
            'text.required' => 'Isi teks berjalan wajib diisi.',
        ]);

        $runningText->text = $request->text;

        $runningText->order_number = $request->order_number ?? 1;

        $runningText->is_active = $request->has('is_active')
            ? 1
            : 0;

        $runningText->save();

        event(new ContentUpdate($request->user()->masjid_id));

        return redirect()
            ->route('admin.running-text.index')
            ->with(
                'success',
                'Teks berjalan berhasil diperbarui.'
            );
    }

    public function destroy($id)
    {
        $runningText = RunningText::findOrFail($id);

        $masjidId = $runningText->masjid_id;

        $runningText->delete();

        event(new ContentUpdate($masjidId));

        return redirect()
            ->route('admin.running-text.index')
            ->with(
                'success',
                'Teks berjalan berhasil dihapus.'
            );
    }
}