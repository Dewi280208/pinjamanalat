<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top p-3">
    <div class="container-fluid">
        <span class="navbar-text fw-semibold">
            Selamat Datang di Panel Admin
        </span>
        
        <div class="ms-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>