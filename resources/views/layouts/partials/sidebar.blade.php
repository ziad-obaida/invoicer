<div class="glass-card p-3 mt-4">
    <h5 class="text-white">Menu</h5>
    <ul class="nav flex-column">
        @auth
            @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link text-white">Users</a>
                </li>
            @endif
        @endauth
        <li class="nav-item"><a href="{{ route('clients.index') }}" class="nav-link text-white">Clients</a></li>
        <li class="nav-item"><a href="{{ route('invoices.index') }}" class="nav-link text-white">Invoices</a></li>
        <li class="nav-item mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100">Logout</button>
            </form>
        </li>
    </ul>
</div>
