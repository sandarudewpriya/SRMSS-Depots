<header class="navbar">
    <div class="container-header navbar-content">
        <a href="{{route('schedule')}}" class="logo-wrapper">
            <img src="{{asset('img/Logo.png')}}" alt="Logo"/>
        </a>
        <button id="#btn-navbar-toggle" class="btn btn-default btn-navbar-toggle">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                style="width: 24px"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
                />
            </svg>
        </button>
        <div class="navbar-auth">

            <div>
                <a href="{{route('schedule.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add Schedule
                </a>
            </div>
            <div>
                <a href="{{route('route.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add Route
                </a>
            </div>

            <div>
                <a href="{{route('vehicle.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add Vehicle
                </a>
            </div>

            <div>
                <a href="{{route('driver.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add Driver
                </a>
            </div>

            <div>
                <a href="{{route('helper.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add Helper
                </a>
            </div>

            <div>
                <a href="{{route('allocation.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add Allocation
                </a>
            </div>

            @if($uCat != 'user')

            <div>
                <a href="{{route('depot.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add Depot
                </a>
            </div>

            @endif

            @if($uCat == 'admin')
            <div>
                <a href="{{route('admin.create')}}" class="btn btn-add-new-contact">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 18px; margin-right: 4px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>

                    Add User
                </a>
            </div>
            @endif

            <div class="navbar-menu" tabindex="-1">
                <a href="javascript:void(0)" class="navbar-menu-handler">
                                        Welcome, {{ \Illuminate\Support\Facades\Auth::user()->Name}}

                    <img class="userProPic" src="{{asset('/img/profilePic.jpg')}}">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        style="width: 20px"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m19.5 8.25-7.5 7.5-7.5-7.5"
                        />
                    </svg>
                </a>
                <ul class="submenu" id="hsubmenu">
                    <li>
                        <form action="{{route('logout')}}" method="post">
                            @csrf
                            <button>⏻ Logout</button>
                        </form>
                    </li>
                    <li>
                        <a href="/">🏠 Index Page</a>
                    </li>
                    <li>
                        <a href="{{route('profile',$uID)}}">❇️ My Profile</a>
                    </li>
                    <li>
                        <a href="{{route('vehicle')}}">🚌 Vehicle</a>
                    </li>
                    <li>
                        <a href="{{route('driver')}}">👮🚌 Driver</a>
                    </li>
                    <li>
                        <a href="{{route('helper')}}">👮 Helper</a>
                    </li>
                    <li>
                        <a href="{{route('route')}}">📍🗺️ Route</a>
                    </li>
                    <li>
                        <a href="{{route('allocation')}}">🔗 Allocation</a>
                    </li>
                    @if($uCat != 'user')
                    <li>
                        <a href="{{route('depot')}}">🏬 Depot</a>
                    </li>
                    @endif
                    @if($uCat == 'admin')
                    <li>
                        <a href="{{route('admin')}}">⛊ Admin</a>
                    </li>
                    @endif

                </ul>
            </div>
        </div>
    </div>
</header>

<section class="mobileView">

    <ul class="off-screen-menu">
        <li>
            <form action="{{route('logout')}}" method="post">
                @csrf
                <button>⏻ Logout</button>
            </form>
        </li>
        <li>
            <a href="/">🏠 Index Page</a>
        </li>
        <li>
            <a href="#">❇️ My Profile</a>
        </li>
        <li>
            <a href="{{route('driver')}}">👮🚌 Driver</a>
        </li>
        <li>
            <a href="{{route('helper')}}">👮 Helper</a>
        </li>
        <li>
            <a href="{{route('route')}}">📍🗺️ Route</a>
        </li>
        @if($uCat != 'user')
            <li>
                <a href="{{route('depot')}}">🏬 Depot</a>
            </li>
        @endif
        @if($uCat == 'admin')
            <li>
                <a href="{{route('admin')}}">⛊ Admin</a>
            </li>
        @endif
    </ul>

</section>
