<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'CKCM Network')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('system_images/ckcm.png') }}">
    @vite(['resources/css/default.css', 'resources/css/darkmode.css', 'resources/js/app.js', 'resources/js/darkmode.js', 'resources/js/ui-manager.js'])
</head>
<body>
    <div class="layout-main-container">
        <div class="layout-main-box">
            <div class="sidebar-main-container">
                <div class="logo-header-container">
                    <img class="logo-image" src="{{ asset('system_images/icon.png') }}" alt="LOGO">
                    <h2 class="logo">CKCM Network</h2>
                    <span>v1.2025.1</span>
                </div>
                <div class="user-main-container">
                    <div class="profile-container" onclick="toggleProfileModification()">
                        <img class="user-image" src="{{ asset('system_images/user.png') }}" alt="LOGO">
                        <div class="user">
                            <h3 class="user-header">
                                {{ Auth::user()->name ?? 'Registrar Name' }}
                            </h3>
                            <span class="id-s-header">
                                ID#: {{ Auth::user()->studentID ?? '000000' }}
                            </span>
                        </div>
                    </div>
                    <div class="profile-modification-container">
                        <div class="profile-box-container">
                            <div class="profile-header">
                                <div class="profile-avatar">
                                    <img src="{{ asset('system_images/user.png') }}" alt="Profile" class="profile-avatar-img">
                                    <div class="profile-status-indicator online"></div>
                                </div>
                                <div class="profile-info">
                                    <h4>{{ Auth::user()->name ?? 'User Name' }}</h4>
                                    <p class="profile-role">{{ ucfirst(Auth::user()->role ?? 'User') }}</p>
                                </div>
                            </div>
                            <div class="modification-box">
                                <span>Signed in as</span>
                                <p class="profile-email">{{ Auth::user()->email ?? '@email' }}</p>
                            </div>
                            <div class="profile-stats">
                                <div class="stat-item">
                                    <span class="stat-label">ID</span>
                                    <span class="stat-value">{{ Auth::user()->studentID ?? '000000' }}</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Status</span>
                                    <span class="stat-value active">Active</span>
                                </div>
                            </div>
                            <div class="userLinks">
                                @if(Auth::check() && Auth::user()->role === 'student')
                                    <a href="{{ url('/setting') }}" class="profile-link">
                                        <div class="box profile-modification-box">
                                            <img src="{{ asset('icons/user.png') }}" alt="Settings" class="link-icon">
                                            <span>Profile Settings</span>
                                        </div>
                                    </a>
                                @endif

                                @if(Auth::check() && in_array(Auth::user()->role, ['admin', 'instructor', 'dean', 'registrar']))
                                    <a href="{{ url('/dashboard') }}" class="profile-link">
                                        <div class="box dashboard-box">
                                            <img src="{{ asset('icons/home.png') }}" alt="Dashboard" class="link-icon">
                                            <span>Dashboard</span>
                                        </div>
                                    </a>
                                @endif

                                <div class="profile-divider"></div>
                                
                                <div class="box logout-box">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" name="submit" class="logout-btn">
                                            <img src="{{ asset('icons/exit.png') }}" alt="Sign Out" class="link-icon">
                                            <span>Sign Out</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overview">
                        <a href="{{ route('index') }}" class="{{ Request::is('/') ? 'active' : '' }}">
                            <div class="overview-box">
                                <img src="{{ asset('icons/home.png') }}" alt="Home" class="nav-image"><span class="sidebar-text">School Overview</span>
                            </div>
                        </a>
                    </div>
                    <div class="manage-container">
                        <span class="manageHeader">Manage</span>

                        <div class="manage-link-container">
                        
                        @if (Auth::check() && str_contains(Auth::user()->role, 'student'))
                            <div class="manage-links">
                                <a href="{{ route('my_grades') }}" class="{{ Request::is('my_grades') ? 'active' : '' }}">
                                    <img src="{{ asset('icons/test.png') }}" alt="Grades" class="nav-image"><span class="sidebar-text">My Grades</span>
                                </a>
                            </div>
                        @endif
                        
                              @if (Auth::check() && str_contains(Auth::user()->role, 'instructor') || str_contains(Auth::user()->role, 'admin'))
                            <div class="manage-links">
                                <a href="{{ route('instructor.my_class') }}" class="{{ Request::is('my_class') ? 'active' : '' }}">
                                    <img src="{{ asset('icons/open-book.png') }}" alt="Classes" class="nav-image"><span class="sidebar-text">My Classes</span>
                                </a>
                            </div>
                         @endif
                         
                            @if (
                                Auth::check() &&
                                (
                                    str_contains(Auth::user()->role, 'dean') ||
                                    str_contains(Auth::user()->role, 'admin') ||
                                    str_contains(Auth::user()->role, 'instructor') 
                                )
                            )
                                <div class="manage-links">
                                    <a href="{{ route('instructor.grading&score') }}"
                                    class="{{ Request::is('grading&score') ? 'active' : '' }}">
                                        <img src="{{ asset('icons/score.png') }}" alt="Grading & Scores" class="nav-image"><span class="sidebar-text">Grading & Scores</span>
                                    </a>
                                </div>
                            @endif


                      @if (
                            Auth::check() &&
                            (
                                str_contains(Auth::user()->role, 'dean') ||
                                str_contains(Auth::user()->role, 'admin') ||
                                str_contains(Auth::user()->role, 'instructor') 
                            )
                        )
                            <div class="manage-links">
                                <a href="{{ route('instructor.student_grades') }}"
                                class="{{ Request::is('student_grades') ? 'active' : '' }}">
                                    <img src="{{ asset('icons/grades.png') }}" alt="Student Grades" class="nav-image"><span class="sidebar-text">Student Grades</span>
                                </a>
                            </div>
                        @endif


                          @if (Auth::check() && (
                                    in_array('dean', explode(',', Auth::user()->role)) || 
                                    in_array('registrar', explode(',', Auth::user()->role))
                                ))
                                <div class="manage-links">
                                    <a href="{{ url('/classes') }}">
                                        <img src="{{ asset('icons/books.png') }}" alt="All Classes" class="nav-image"><span class="sidebar-text">All Classes</span>
                                    </a>
                                </div>
                            @endif


                        @if (
                            Auth::check() &&
                            (
                                str_contains(Auth::user()->role, 'dean') ||
                                str_contains(Auth::user()->role, 'admin') ||
                                str_contains(Auth::user()->role, 'instructor') 
                            )
                        )
                            <div class="manage-links">
                                <a href="{{ url('/my_class_archive') }}"
                                class="{{ Request::is('my_class_archive') ? 'active' : '' }}">
                                    <img src="{{ asset('icons/archive.png') }}" alt="My Class Archived" class="nav-image"><span class="sidebar-text">My Class Archived</span>
                                </a>
                            </div>
                        @endif


                               @if(Auth::check() && Auth::user()->role === 'registrar')
                                <div class="manage-links">
                                    <a href="{{ url('/academic_grades_archive') }}">
                                        <img src="{{ asset('icons/archive2.png') }}" alt="Academic Grades Archived" class="nav-image"><span class="sidebar-text">Academic Grades Archived</span>
                                    </a>
                                </div>
                            @endif

                        @if(auth()->user()->role === 'dean' || auth()->user()->role === 'registrar')
                                <div class="manage-links">
                                    <a href="{{ url('/student_grades_archive') }}">
                                        <img src="{{ asset('icons/archive2.png') }}" alt="Student Grades Archived" class="nav-image"><span class="sidebar-text">Student Grades Archived</span>
                                    </a>
                                </div>
                            @endif



                             @if (Auth::check() && str_contains(Auth::user()->role, 'admin'))
                            <span class="manageHeader">Settings</span>

                            <div class="manage-links">
                                <a href="{{ url('/program') }}">
                                    <img src="{{ asset('icons/course.png') }}" alt="Course" class="nav-image"><span class="sidebar-text">Programs</span>
                                </a>
                            </div>

                            <div class="manage-links">
                                <a href="{{ url('/curricula') }}">
                                    <img src="{{ asset('icons/course.png') }}" alt="Course" class="nav-image"><span class="sidebar-text">Curricula</span>
                                </a>
                            </div>

                            <div class="manage-links">
                                <a href="{{ url('/courses') }}">
                                    <img src="{{ asset('icons/course.png') }}" alt="Course" class="nav-image"><span class="sidebar-text">Courses</span>
                                </a>
                            </div>
                            @endif
                            @if (Auth::check() && str_contains(Auth::user()->role, 'admin'))
                            <div class="manage-links">
                                <a href="{{ url('/departments') }}">
                                    <img src="{{ asset('icons/department.png') }}" alt="Departments" class="nav-image"><span class="sidebar-text">Departments</span>
                                </a>
                            </div>
                             @endif
                            @if (Auth::check() && str_contains(Auth::user()->role, 'admin'))
                            <div class="manage-links">
                                <a href="{{ url('/users') }}">
                                    <img src="{{ asset('icons/users.png') }}" alt="Users" class="nav-image"><span class="sidebar-text">Users</span>
                                </a>
                            </div>
                             @endif
                            
                               @if (Auth::check() && str_contains(Auth::user()->role, 'admin'))
                            <div class="manage-links">
                                <a href="{{ url('/students') }}">
                                    <img src="{{ asset('icons/users.png') }}" alt="Students Account" class="nav-image"><span class="sidebar-text">Students Account</span>
                                </a>
                            </div>
                             @endif
                        </div>

                    </div>
                </div>
            </div>

            <div class="rightbar-main-container">
                <div class="right-main-box">
                    <div class="navbar">
                        <div class="menu">
                            <img src="{{ asset('icons/bars-sort.png') }}" alt="Menu" class="menu-image" id="SideBarToggle">

                        </div>
                        <div class="z-notif">
                            <img src="{{ asset('icons/zoom.png') }}" alt="Fullscreen" class="zoom-image" id="ZoomToggle">
                            <img src="{{ asset('icons/bell.png') }}" alt="Notification" class="notif-image">
                            <img src="{{ asset('icons/sun.png') }}" alt="DarkMode" class="darkmode-image" id="darkModeToggle">
                        </div>
                    </div>
                    <div class="notif-box-container">
                        <div class="notif-box"></div>
                    </div>
                    <!-- Your page content below -->
                     @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

    const toggleBtn = document.getElementById("SideBarToggle");
    const sidebar = document.querySelector(".sidebar-main-container");

    toggleBtn.addEventListener("click", function () {
        sidebar.classList.toggle("mobile-active");
    });

});

document.addEventListener("DOMContentLoaded", function () {

    const toggleBtn = document.getElementById("SideBarToggle");
    const sidebar = document.querySelector(".sidebar-main-container");

    toggleBtn.addEventListener("click", function () {

        if (window.innerWidth <= 600) {
            sidebar.classList.toggle("expanded-mobile");
        }

    });

});
    </script>
</body>
</html>