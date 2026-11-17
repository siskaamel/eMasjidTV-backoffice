@extends('Admin.layouts.app')

@section('title', 'Log Aktivitas')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Log Aktivitas
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Riwayat aktivitas yang dilakukan pada sistem admin {{ $masjid->nama }}.
        </p>
    </div>


    {{-- TABLE CARD --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Riwayat Aktivitas
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Menampilkan aktivitas terbaru.
            </p>
        </div>


        @if ($activityLogs->count())

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Waktu
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Pengguna
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Aktivitas
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Keterangan
                            </th>

                        </tr>

                    </thead>


                    <tbody class="bg-white divide-y divide-gray-200">

                        @foreach ($activityLogs as $log)

                            <tr class="hover:bg-gray-50 transition">

                                {{-- WAKTU --}}
                                <td class="px-6 py-4 whitespace-nowrap">

                                    @php
                                        $logTime = $log->created_at->copy()
                                            ->setTimezone($masjid->timezone ?? 'Asia/Jakarta');
                                    @endphp

                                    <div class="text-sm font-medium text-gray-800">
                                        {{ $logTime->format('d M Y') }}
                                    </div>

                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $logTime->format('H:i:s') }}
                                    </div>

                                </td>


                                {{-- USER --}}
                                <td class="px-6 py-4 whitespace-nowrap">

                                    <div class="text-sm font-medium text-gray-800">
                                        {{ $log->user?->name ?? 'Sistem' }}
                                    </div>

                                </td>


                                {{-- ACTIVITY --}}
                                <td class="px-6 py-4 whitespace-nowrap">

                                    @php
                                        $activityClass = match ($log->activity) {
                                            'created' => 'bg-green-100 text-green-700',
                                            'updated' => 'bg-blue-100 text-blue-700',
                                            'deleted' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };

                                        $activityLabel = match ($log->activity) {
                                            'created' => 'Dibuat',
                                            'updated' => 'Diubah',
                                            'deleted' => 'Dihapus',
                                            default => ucfirst($log->activity),
                                        };
                                    @endphp

                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $activityClass }}">
                                        {{ $activityLabel }}
                                    </span>

                                </td>


                                {{-- DETAIL --}}
                                <td class="px-6 py-4">

                                    @php
                                        $details = $log->details ?? [];

                                        $title = $log->activity === 'updated'
                                            ? ($details['new']['title'] ?? $details['old']['title'] ?? '-')
                                            : ($details['title'] ?? '-');
                                    @endphp

                                    <div class="text-sm text-gray-700">

                                        @if ($log->activity === 'created')

                                            Menambahkan pengumuman:
                                            <span class="font-semibold text-gray-800">
                                                {{ $title }}
                                            </span>

                                        @elseif ($log->activity === 'updated')

                                            Memperbarui pengumuman:
                                            <span class="font-semibold text-gray-800">
                                                {{ $title }}
                                            </span>

                                        @elseif ($log->activity === 'deleted')

                                            Menghapus pengumuman:
                                            <span class="font-semibold text-gray-800">
                                                {{ $title }}
                                            </span>

                                        @else

                                            {{ $log->description ?? '-' }}

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $activityLogs->links() }}
            </div>


        @else

            <div class="px-6 py-12 text-center">

                <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center">

                    <i class="fa-solid fa-clock-rotate-left text-gray-400 text-xl"></i>

                </div>

                <h3 class="mt-4 text-sm font-semibold text-gray-800">
                    Belum ada aktivitas
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Aktivitas admin akan muncul di halaman ini.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection