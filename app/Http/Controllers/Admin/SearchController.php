<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $masjid = $user->masjid;

        if (!$masjid) {
            abort(404, 'Masjid tidak ditemukan.');
        }

        $keyword = trim($request->input('q', ''));

        $contents = collect();

        /*
        |--------------------------------------------------------------------------
        | SEARCH CONTENT / PENGUMUMAN
        |--------------------------------------------------------------------------
        */

        if ($keyword !== '') {

            $contents = Content::where('masjid_id', $masjid->id)
                ->where(function ($query) use ($keyword) {

                    $query->where('title', 'like', "%{$keyword}%")
                        ->orWhere('content_text', 'like', "%{$keyword}%")
                        ->orWhere('type', 'like', "%{$keyword}%");

                })
                ->latest()
                ->limit(20)
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | MENU PORTAL
        |--------------------------------------------------------------------------
        |
        | Menu tetap ikut dicari supaya kata seperti
        | "TV", "pengumuman", "pengaturan", dll
        | bisa langsung menuju halaman.
        |
        */

        $menus = collect([
            [
                'name' => 'Dashboard',
                'description' => 'Halaman utama admin',
                'icon' => 'fa-house',
                'url' => route('admin.dashboard'),
            ],

            [
                'name' => 'Kelola TV',
                'description' => 'Kelola perangkat dan tampilan TV',
                'icon' => 'fa-tv',
                'url' => route('admin.kelola-tv.index'),
            ],

            [
                'name' => 'Pengumuman',
                'description' => 'Kelola konten dan pengumuman masjid',
                'icon' => 'fa-bullhorn',
                'url' => route('admin.pengumuman.index'),
            ],

            [
                'name' => 'Pengaturan',
                'description' => 'Pengaturan data masjid',
                'icon' => 'fa-gear',
                'url' => route('admin.settings.index'),
            ],
        ]);

        if ($keyword !== '') {

            $keywordLower = strtolower($keyword);

            $menus = $menus->filter(function ($menu) use ($keywordLower) {

                return str_contains(
                    strtolower($menu['name']),
                    $keywordLower
                )
                ||
                str_contains(
                    strtolower($menu['description']),
                    $keywordLower
                );

            })->values();

        } else {

            $menus = collect();

        }

        return view('Admin.search.index', compact(
            'keyword',
            'contents',
            'menus'
        ));
    }
}