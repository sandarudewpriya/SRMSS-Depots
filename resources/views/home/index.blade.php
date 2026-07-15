<x-app-layout title="Home">
    <nav>
        {{--        @auth()--}}
        {{--        <div class="logo">--}}
        {{--            <a href="#"><img class="bLogo" src="{{asset('/img/Logo.png')}}"></a>--}}
        {{--        </div>--}}
        {{--        @endauth--}}
        <div class="menu-icon">
            <span></span>
        </div>
    </nav>

    <div id="video-container">
        <div class="video-overlay"></div>
        <div class="video-content">
            <div class="inner">

            </div>
        </div>
{{--        <video autoplay="" loop="" muted>--}}
{{--            <source src="{{asset('img/video.mp4')}}" type="video/mp4" />--}}
{{--        </video>--}}
        <img src="img/Background.png" id="homeDesktop">

        <img src="img/BackgroundMobile.png" id="homeMobile">
    </div>

    <section class="overlay-menu">
        <div class="container-home">
            <div class="row">
                <div class="main-menu-home">
                    <ul>
                        @guest()
                            <li>
                                <a href="{{route('login')}}" class="btn btn-login flex items-center">
                                    <svg
                                        style="width: 18px; fill: currentColor; margin-right: 4px"
                                        viewBox="0 0 1024 1024"
                                        version="1.1"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M426.666667 736V597.333333H128v-170.666666h298.666667V288L650.666667 512 426.666667 736M341.333333 85.333333h384a85.333333 85.333333 0 0 1 85.333334 85.333334v682.666666a85.333333 85.333333 0 0 1-85.333334 85.333334H341.333333a85.333333 85.333333 0 0 1-85.333333-85.333334v-170.666666h85.333333v170.666666h384V170.666667H341.333333v170.666666H256V170.666667a85.333333 85.333333 0 0 1 85.333333-85.333334z"
                                            fill=""
                                        />
                                    </svg>
                                    Login
                                </a>
                            </li>
                        @endguest
                        @auth()
                            <li>
                                <form  action="{{route('logout')}}" method="post">
                                    @csrf
                                    <button class="btn-logout btn-login">⏻ Logout</button>
                                </form>
                            </li>
                            <li>
                                <a class="btn btn-login" href="{{route('schedule')}}">📅 Bus Schedule</a>
                            </li>
                        @endauth
                        <li>

                        </li>
                            <img class="loginBack" src="{{asset("img/bus.webp")}}">
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div>
            <h1>Bus Schedule</h1>
        </div>
        <x-search-form/>
        <br>
        <x-table-bus-time-table :$timetables/>
    </section>

</x-app-layout>
