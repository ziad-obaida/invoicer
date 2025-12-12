<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Invoicing App</a>
        @auth
            <span class="text-white me-3">{{ auth()->user()->name }}</span>
        @endauth
    </div>
</nav>
