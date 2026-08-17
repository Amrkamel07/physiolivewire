<div class="flex-1 px-4 py-6 space-y-2">
    {{-- Only show these links if the user is logged in --}}
    @auth
        <a href="{{ route('dashboard') }}" class="flex items-center p-3 rounded-xl hover:bg-blue-800 transition {{ request()->routeIs('dashboard') ? 'bg-blue-800' : '' }}">
            <span class="ml-3 font-bold">Dashboard</span>
        </a>

        @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <a href="/appointments" class="flex items-center p-3 rounded-xl hover:bg-blue-800 transition">
                <span class="ml-3 font-bold">Appointments</span>
            </a>
            <a href="/patients" class="flex items-center p-3 rounded-xl hover:bg-blue-800 transition">
                <span class="ml-3 font-bold">Patients</span>
            </a>
            <a href="{{ route('clinical.settings') }}" class="flex items-center p-3 rounded-xl hover:bg-blue-800 transition {{ request()->routeIs('clinical.settings') ? 'bg-blue-800' : '' }}">
                <span class="ml-3 font-bold">Clinical Settings</span>
            </a>
        @endif

        @if(auth()->user()->isAdmin())
            <a href="/equipment" class="flex items-center p-3 rounded-xl hover:bg-blue-800 transition">
                <span class="ml-3 font-bold">Equipment</span>
            </a>
        @endif
    @endauth
</div>
