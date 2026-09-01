<header class="h-20 bg-white border-b px-8 flex items-center justify-between">


    {{-- Judul --}}
    <h1 class="text-3xl font-bold text-gray-800">
        Portal Manajemen
    </h1>




    <div class="flex items-center gap-6">



        {{-- Search --}}
        <div class="relative">


            <input
                type="text"
                placeholder="Cari..."
                class="w-72 rounded-full 
                bg-gray-50
                border border-gray-200
                px-5 py-3
                focus:outline-none
                focus:ring-2
                focus:ring-emerald-500">


            <i class="fa-solid fa-search 
            absolute right-5 top-4 
            text-gray-400"></i>


        </div>




        {{-- Notification --}}
        <button
        class="w-11 h-11 rounded-full 
        bg-gray-50
        flex items-center justify-center
        hover:bg-emerald-50">


            <i class="fa-solid fa-bell 
            text-gray-500 text-lg"></i>


        </button>



        {{-- Help --}}
        <button
        class="w-11 h-11 rounded-full 
        bg-gray-50
        flex items-center justify-center
        hover:bg-emerald-50">


            <i class="fa-solid fa-circle-question
            text-gray-500 text-lg"></i>


        </button>





        {{-- Profile --}}
        <div class="flex items-center gap-3">


            <div class="w-11 h-11 rounded-full 
            bg-emerald-700
            text-white 
            flex items-center justify-center
            font-bold">


                {{ strtoupper(substr(auth()->user()->name,0,1)) }}


            </div>




            <div>


                <p class="font-semibold text-gray-800">


                    {{ auth()->user()->name }}


                </p>



                <p class="text-xs text-gray-500">


                    Administrator


                </p>



            </div>


        </div>



    </div>


</header>