<!-- Sidenav -->
<aside
    class="max-w-62.5 ease-nav-brand z-990 fixed inset-y-0 my-4 ml-4 block w-full -translate-x-full flex-wrap items-center justify-between overflow-y-auto rounded-2xl border-0 bg-white p-0 antialiased shadow-md transition-transform duration-200 xl:left-0 xl:translate-x-0">
    <!-- Header -->
    <div class="h-19.5">
        <i class="absolute top-0 right-0 hidden p-4 opacity-50 cursor-pointer fas fa-times text-slate-400 xl:hidden"
            sidenav-close></i>
        <a href="{{ route('dashboard') }}" class="nav-link px-4 py-3 text-dark fw-semibold">
            <i class="bi bi-mortarboard-fill me-2"></i> Manajemen Siswa
        </a>

    </div>

    <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent" />

    <!-- Menu Sidebar -->
    <div class="block w-auto max-h-screen overflow-auto h-sidenav grow basis-full p-4">
        <ul class="flex flex-col space-y-2">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center space-x-3 p-2 rounded-lg transition-colors duration-200 
            {{ Request::is('dashboard') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' }}">
                    <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-blue-50 text-blue-600">
                        <i class="bi bi-speedometer2 text-lg"></i>
                    </div>
                    <span class="text-sm">Dashboard</span>
                </a>
            </li>

            <!-- Data Siswa -->
            <li>
                <a href="{{ route('crud') }}"
                    class="flex items-center space-x-3 p-2 rounded-lg transition-colors duration-200 
            {{ Request::is('crud') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-700 hover:bg-green-100 hover:text-green-600' }}">
                    <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-green-50 text-green-600">
                        <i class="bi bi-people-fill text-lg"></i>
                    </div>
                    <span class="text-sm">Data Siswa</span>
                </a>
            </li>
            <!-- Data Kota -->
            <li>
                <a href="{{ route('kota.index') }}"
                    class="flex items-center space-x-3 p-2 rounded-lg transition-colors duration-200
       {{ Request::is('kota') ? 'bg-yellow-100 text-yellow-700 font-semibold' : 'text-gray-700 hover:bg-yellow-100 hover:text-yellow-600' }}">
                    <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-yellow-50 text-yellow-600">
                        <i class="bi bi-building text-lg"></i>
                    </div>
                    <span class="text-sm">Data Kota</span>
                </a>
            </li>

                        <!-- Data Jurusan -->
            <li>
                <a href="{{ route('jurusan.index') }}"
                    class="flex items-center space-x-3 p-2 rounded-lg transition-colors duration-200
       {{ Request::is('jurusan') ? 'bg-yellow-100 text-yellow-700 font-semibold' : 'text-gray-700 hover:bg-yellow-100 hover:text-yellow-600' }}">
                    <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-yellow-50 text-yellow-600">
                        <i class="bi bi-building text-lg"></i>
                    </div>
                    <span class="text-sm">Data Jurusan</span>
                </a>
            </li>

            <!-- Recycle Bin Data siswa -->
            <li>
                <a href="{{ route('siswa.trash') }}"
                    class="flex items-center space-x-3 p-2 rounded-lg transition-colors duration-200 
      {{ Request::is('trash') ? 'bg-red-100 text-red-700 font-semibold' : 'text-gray-700 hover:bg-red-100 hover:text-red-600' }}">
                    <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-red-50 text-red-600">
                        <i class="bi bi-trash-fill text-lg"></i>
                    </div>
                    <span class="text-sm">Recycle Bin</span>
                </a>
            </li>


            <!-- Logout -->
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left flex items-center space-x-3 p-2 rounded-lg transition-colors duration-200 text-red-700 hover:bg-red-100 hover:text-red-800">
                        <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-red-50 text-red-600">
                            <i class="bi bi-box-arrow-right text-lg"></i>
                        </div>
                        <span class="text-sm">Logout</span>
                    </button>
                </form>
            </li>



        </ul>
    </div>
</aside>
<!-- End Sidenav -->




<main class="ease-soft-in-out xl:ml-68.5 relative h-full max-h-screen rounded-xl transition-all duration-200">
    <!-- Navbar -->
    <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mx-6 transition-all shadow-none duration-250 ease-soft-in rounded-2xl lg:flex-nowrap lg:justify-start"
        navbar-main navbar-scroll="true">
        <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
            <nav>
                <!-- breadcrumb -->
                <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
                    <li class="text-sm leading-normal">
                        <a class="opacity-50 text-slate-700" href="javascript:;">Pages</a>
                    </li>

                    @if (Request::is('dashboard'))
                        <li
                            class="text-sm pl-2 capitalize leading-normal text-slate-700 before:float-left before:pr-2 before:text-gray-600 before:content-['/']">
                            Dashboard
                        </li>
                    @elseif (Request::is('crud'))
                        <li
                            class="text-sm pl-2 capitalize leading-normal text-slate-700 before:float-left before:pr-2 before:text-gray-600 before:content-['/']">
                            Data Siswa
                        </li>
                    @elseif (Request::is('profile'))
                        <li
                            class="text-sm pl-2 capitalize leading-normal text-slate-700 before:float-left before:pr-2 before:text-gray-600 before:content-['/']">
                            Profile
                        </li>
                    @elseif (Request::is('kota'))
                        <li
                            class="text-sm pl-2 capitalize leading-normal text-slate-700 before:float-left before:pr-2 before:text-gray-600 before:content-['/']">
                            Data Kota
                        </li>
                    @elseif (Request::is('trash'))
                        <li
                            class="text-sm pl-2 capitalize leading-normal text-slate-700 before:float-left before:pr-2 before:text-gray-600 before:content-['/']">
                            Data Terhapus
                        </li>
                    @else
                        <li
                            class="text-sm pl-2 capitalize leading-normal text-slate-700 before:float-left before:pr-2 before:text-gray-600 before:content-['/']">
                            Halaman Lain
                        </li>
                    @endif
                </ol>

            </nav>
            <!-- online builder btn  -->
            <li class="flex items-center pl-4 xl:hidden">
                <a href="javascript:;" class="block p-0 text-sm transition-all ease-nav-brand text-slate-500"
                    sidenav-trigger>
                    <div class="w-4.5 overflow-hidden">
                        <i class="ease-soft mb-0.75 relative block h-0.5 rounded-sm bg-slate-500 transition-all"></i>
                        <i class="ease-soft mb-0.75 relative block h-0.5 rounded-sm bg-slate-500 transition-all"></i>
                        <i class="ease-soft relative block h-0.5 rounded-sm bg-slate-500 transition-all"></i>
                    </div>
                </a>
            </li>
            <li class="flex items-center px-4">
                <a href="javascript:;" class="p-0 text-sm transition-all ease-nav-brand text-slate-500">
                    <i fixed-plugin-button-nav class="cursor-pointer fa fa-cog"></i>
                    <!-- fixed-plugin-button-nav  -->
                </a>
            </li>

    </nav>

    <!-- end Navbar -->
