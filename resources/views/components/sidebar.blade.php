
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col
           border-r border-gray-100 bg-white
           transition-transform duration-300
           lg:translate-x-0"
>

    {{-- Logo --}}
    <div class="flex h-20 items-center gap-3 px-7">

        <div class="flex h-20 w-20 items-center justify-center
                    rounded-xl  text-white">
            <img src="{{ asset ('osd.png')}}" alt="" srcset="">
        </div>

    </div>

    <nav class="flex-1 space-y-7 overflow-y-auto px-5 pb-6">

        {{-- Overview --}}
        <div>
            <p class="mb-3 px-3 text-[11px] font-semibold
                      uppercase tracking-widest text-gray-400">
                Overview
            </p>
            
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <span>▦</span>
                {{ __('Dashboard') }}
            </x-nav-link>
        </div>


        {{-- Master Data --}}
        <div
            x-data="{
                open: {{ request()->routeIs('departements.*', 'divisions.*', 'bagian.*', 'work-area.*', 'positions.*', 'employees.*', 'karyawan-nonaktif') ? 'true' : 'false' }}
            }"
        >
            <button
                @click="open = !open"
                class="mb-2 flex w-full items-center justify-between
                    px-3 text-[11px] font-semibold uppercase
                    tracking-widest text-gray-400"
            >
                <span>Master Data</span>

                <svg
                    class="h-4 w-4 transition-transform duration-200"
                    :class="open ? 'rotate-180' : ''"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="open" x-collapse class="space-y-1">

                <x-nav-link
                    :href="route('departements.index')"
                    :active="request()->routeIs('departements.*', 'divisions.*', 'bagian.*')"
                >
                    <span>▦</span>
                    {{ __('Struktur Organisasi') }}
                </x-nav-link>

                <x-nav-link
                    :href="route('work-area.index')"
                    :active="request()->routeIs('work-area.*')"
                >
                    <span>▦</span>
                    {{ __('Area Kerja') }}
                </x-nav-link>

                <x-nav-link
                    :href="route('positions.index')"
                    :active="request()->routeIs('positions.*')"
                >
                    <span>▦</span>
                    {{ __('Jabatan') }}
                </x-nav-link>

                <x-nav-link
                    :href="route('employees.index')"
                    :active="request()->routeIs('employees.*')"
                >
                    <span>▦</span>
                    {{ __('Pegawai Aktif') }}
                </x-nav-link>
                
                <x-nav-link
                    :href="route('karyawan-nonaktif')"
                    :active="request()->routeIs('karyawan-nonaktif')"
                >
                    <span>▦</span>
                    {{ __('Pegawai Non Aktif') }}
                </x-nav-link>

            </div>
        </div>


    </nav>

    {{-- Sidebar Footer --}}
    <div class="border-t border-gray-100 p-5">

        <div class="rounded-xl bg-emerald-50 p-4">
            <p class="text-sm font-semibold text-emerald-900">
                Need assistance?
            </p>

            <p class="mt-1 text-xs text-emerald-700">
                Contact our support team.
            </p>

            <a href="#"
               class="mt-3 inline-block text-xs font-semibold
                      text-emerald-700">
                Get Help →
            </a>
        </div>

    </div>

</aside>
