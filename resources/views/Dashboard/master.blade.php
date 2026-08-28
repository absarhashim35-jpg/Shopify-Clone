<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kallakar</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('Dashboard_Assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('Dashboard_Assets/css/responsive.css') }}">

</head>

<body>
    <div class="shell">

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-mark">
                    <i class="fa-solid fa-wave-square"></i>
                </div>
                <span class="brand-name">Kala<span>ar</span></span>

                <button class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Close sidebar">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-group-label">Main</div>

                <a class="nav-link-custom" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <div class="nav-group-label" style="margin-top:10px"></div>
                <div class="nav-group-label" style="margin-top:10px">Content Management</div>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-images"></i> Sliders
                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>

                    <div class="nav-sub open">
                        <a class="nav-sublink @yield('Add_Slide')" href="{{ route('Add_Slide') }}">
                            <i class="bi bi-plus-circle"></i> Add Slider
                        </a>

                        <a class="nav-sublink @yield('Slider')" href="{{ route('Slider') }}">
                            <i class="bi bi-images"></i> Manage Sliders
                        </a>
                    </div>
                </details>
                <div class="nav-group-label" style="margin-top:10px">Music Management</div>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-tags"></i> Genres

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub open">
                        <a class="nav-sublink @yield('Add_Genre')" href="{{ route('Add_Genre') }}"><i
                                class="bi bi-plus-circle"></i> Insert Genre</a>
                        <a class="nav-sublink " @yield('Genre') href="{{ route('Genre') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Genre</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-language"></i> lanuages

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Add_Language') href="{{ route('Add_Language') }}"><i
                                class="bi bi-plus-circle"></i> Insert Lanuage</a>
                        <a class="nav-sublink" @yield('Language') href="{{ route('Language') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Lanuage</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-music"></i> Music

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Add_Music') href="{{ route('Add_Music') }}"><i
                                class="bi bi-plus-circle"></i> Insert Music</a>
                        <a class="nav-sublink " @yield('Music') href="{{ route('Music') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Music</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-video"></i> Video

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Add_video') href="{{ route('Add_Video') }}"><i
                                class="bi bi-plus-circle"></i> Insert Video</a>
                        <a class="nav-sublink " @yield('Video') href="{{ route('Video') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Video</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-compact-disc"></i> Album

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Add_Album') href="{{ route('Add_Album') }}"><i
                                class="bi bi-plus-circle"></i> Insert Album</a>
                        <a class="nav-sublink " @yield('Album') href="{{ route('Album') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Album</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-microphone"></i> Artist

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Add_Artist') href="{{ route('Add_Artist') }}"><i
                                class="bi bi-plus-circle"></i> Insert Artist</a>
                        <a class="nav-sublink" @yield('Artist') href="{{ route('Artist') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Artist</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-user"></i> User

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Add_User') href="{{ route('Add_User') }}"><i
                                class="bi bi-plus-circle"></i> Insert Users</a>
                        <a class="nav-sublink " @yield('User') href="{{ route('User') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Users</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-calendar-days"></i>Year

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Add_Year') href="{{ route('Add_Year') }}"><i
                                class="bi bi-plus-circle"></i> Insert Year</a>
                        <a class="nav-sublink  " @yield('Year') href="{{ route('Year') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Year</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-star"></i> Rating

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink" @yield('Rating') href="{{ route('Rating') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Rating</a>
                    </div>
                </details>
                <details class="nav-dropdown">
                    <summary>
                        <i class="fa-solid fa-comment-dots"></i> Review

                        <i class="bi bi-chevron-down chevron"></i>
                    </summary>
                    <div class="nav-sub">
                        <a class="nav-sublink " @yield('Review') href="{{ route('Review') }}"><i
                                class="bi bi-arrow-down-circle"></i> Fetch Review</a>
                    </div>
                </details>
            </nav>

            <div class="sidebar-footer">
                <div class="user-row">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->fullname ?? 'A', 0, 1)) }}</div>
                    <div class="user-meta">
                        <div class="user-name">{{ auth()->user()->fullname ?? 'Admin' }}</div>
                        <div class="user-email">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin-top:10px">
                    @csrf
                    <button type="submit" class="nav-sublink"
                        style="width:100%; text-align:left; background:none; border:none; cursor:pointer;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="sidebar-overlay"></div>

        <div class="content">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="burger-btn"><i class="bi bi-list"></i></button>
                    <div>
                        <div class="page-title">Dashboard</div>
                        <div class="breadcrumb-mini">
                            <span>Kalakar</span>
                        </div>
                    </div>
                </div>
                <div class="topbar-right">
                    <div id="chnage_theme" class="icon-btn"><i class="bi bi-sun-fill"></i></div>
                    <div class="user-avatar">A</div>
                </div>
            </header>

            @yield('body')

        </div>
</body>

<script src="{{ asset('Dashboard_Assets/js/theme-change.js') }}"></script>

</html>
