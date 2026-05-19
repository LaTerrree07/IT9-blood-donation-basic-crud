<nav class="bg-[#0F213E] text-white min-h-screen w-64 fixed left-0 top-0 shadow-lg">
    <div class="p-6">
        <h1 class="text-xl font-bold">Blood Donation</h1>
        <p class="text-sm text-blue-200">Management System</p>
    </div>

    <div class="px-4 space-y-2">
        <a href="{{ route('dashboard') }}"
           class="block px-4 py-3 rounded-lg hover:bg-[#16325C] {{ request()->routeIs('dashboard') ? 'bg-[#16325C]' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('blood-donations.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-[#16325C] {{ request()->routeIs('blood-donations.*') ? 'bg-[#16325C]' : '' }}">
            Manage Blood
        </a>

        <a href="{{ route('blood-reports.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-[#16325C] {{ request()->routeIs('blood-reports.*') ? 'bg-[#16325C]' : '' }}">
            Blood Reports
        </a>

        <a href="{{ route('profile.edit') }}"
           class="block px-4 py-3 rounded-lg hover:bg-[#16325C] {{ request()->routeIs('profile.edit') ? 'bg-[#16325C]' : '' }}">
            Profile
        </a>
    </div>

    <div class="absolute bottom-0 w-full p-4 border-t border-[#16325C]">
        <div class="mb-3">
            <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
            <p class="text-xs text-blue-200">{{ Auth::user()->email }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full bg-slate-500 hover:bg-slate-600 text-white py-2 rounded-lg transition">
                Log Out
            </button>
        </form>
    </div>
</nav>