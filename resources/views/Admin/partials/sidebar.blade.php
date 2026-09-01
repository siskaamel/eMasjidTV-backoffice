<aside class="w-72 bg-white border-r flex flex-col hidden md:flex">


<div class="p-6 border-b">


<div class="flex items-center gap-3">


<div class="w-14 h-14 rounded-xl
    bg-emerald-50
    flex items-center justify-center
    overflow-hidden
    border border-emerald-100">

    @if(auth()->user()->masjid && auth()->user()->masjid->logo)

        <img
            src="{{ asset('storage/' . auth()->user()->masjid->logo) }}"
            alt="Logo Masjid"
            class="w-full h-full object-cover"
        >

    @else

        <i class="fa-solid fa-mosque
            text-2xl text-emerald-700">
        </i>

    @endif

</div>


<div>

<h2 class="font-bold text-gray-800">

{{ auth()->user()->masjid->nama ?? 'Masjid Al-Huda' }}

</h2>


<p class="text-sm text-gray-500">

Portal Admin

</p>


</div>


</div>


</div>




<nav class="p-5 space-y-2">


<a href="{{ route('admin.dashboard') }}"
class="flex items-center gap-3 px-4 py-3 rounded-xl
{{request()->routeIs('admin.dashboard')
    ? 'bg-emerald-50 text-emerald-700 font-semibold'
    : 'text-gray-600 hover:bg-gray-100'}}">


<i class="fa-solid fa-house"></i>

Beranda

</a>



<a href="{{route('admin.kelola-tv.index')}}"
class="flex items-center gap-3 px-4 py-3 rounded-xl
{{ request()->routeIs('admin.kelola-tv.index')
    ? 'bg-emerald-50 text-emerald-700 font-semibold'
    : 'text-gray-600 hover:bg-gray-100' }}">


<i class="fa-solid fa-tv"></i>

Kelola TV

</a>




<a href="{{route('admin.pengumuman.index')}}"
class="flex items-center gap-3 px-4 py-3 rounded-xl
{{ request()->routeIs('admin.pengumuman.index')
    ? 'bg-emerald-50 text-emerald-700 font-semibold'
    : 'text-gray-600 hover:bg-gray-100' }}">


<i class="fa-solid fa-bullhorn"></i>

Pengumuman

</a>




<a href="{{ route('admin.settings.index')}}"
class="flex items-center gap-3 px-4 py-3 rounded-xl
{{ request()->routeIs('admin.settings.index')
    ? 'bg-emerald-50 text-emerald-700 font-semibold'
    : 'text-gray-600 hover:bg-gray-100' }}">

<i class="fa-solid fa-gear"></i>

Pengaturan

</a>



</nav>



<div class="p-5 border-t">

<form action="{{ route('logout') }}" method="POST">

    @csrf

    <button
        type="submit"
        class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl transition">

        <i class="fa-solid fa-right-from-bracket"></i>

        Keluar

    </button>

</form>

</div>



</aside>