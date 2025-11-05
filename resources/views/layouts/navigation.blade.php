<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <strong>MUJAER</strong>
        </a>

        <!-- Hamburger Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" href="{{ route('departments.index') }}">Departments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('study_programs.*') ? 'active' : '' }}" href="{{ route('study_programs.index') }}">Study Programs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lecturers.*') ? 'active' : '' }}" href="{{ route('lecturers.index') }}">Lecturers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('course_offerings.*') ? 'active' : '' }}" href="{{ route('course_offerings.index') }}">Course Offerings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pdf_materials.*') ? 'active' : '' }}" href="{{ route('pdf_materials.index') }}">PDF Materials</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
