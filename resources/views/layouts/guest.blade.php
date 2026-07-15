@props(['title' => '', 'bodyClass' => ''])

<x-base-layout :$title :$bodyClass>
    <main>
        <div class="container-small page-login">
            <div class="flex" style="gap: 5rem">
                <div class="auth-page-form">
                    <div class="text-center">
                        <a href="/">
                            <img class="guestLogo" width="300px" src="{{asset('/img/Logo.png')}}" alt=""/>
                        </a>
                    </div>

                    @session('success')
                    <div class="my-large">
                        <div class="success-message">
                            {{ session('success') }}
                        </div>
                    </div>
                    @endsession

                    @session('error')
                    <div class="my-large">
                        <div class="unsuccess-message">
                            {{ session('error') }}
                        </div>
                    </div>
                    @endsession

                    {{ $slot }}

                </div>
                <div class="auth-page-image">
                    <img src="{{asset('/img/oldbus.jpg')}}" alt="" class="img-responsive"/>
                </div>
            </div>
        </div>
    </main>

</x-base-layout>
