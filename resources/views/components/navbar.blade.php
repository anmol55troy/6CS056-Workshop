<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('students.index') }}">Training Institute</a>

        @auth
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('courses.index') }}">Courses</a>
                <a class="nav-link" href="{{ route('students.index') }}">Students</a>
            </div>
            <div class="navbar-nav ms-auto align-items-center">
                <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Log Out</button>
                </form>
            </div>
        @endauth

        @guest
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('register') }}">Register</a>
                <a class="nav-link" href="{{ route('login') }}">Login</a>
            </div>
        @endguest
    </div>
</nav>
