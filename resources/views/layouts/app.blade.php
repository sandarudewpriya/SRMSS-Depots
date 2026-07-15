@props(['title' => '', 'bodyClass' => null])

<x-base-layout :$title>

    @auth()
        @if(\Illuminate\Support\Facades\Route::currentRouteName() !== 'home')
            <x-header-main/>
        @endif
    @endauth

    @session('success')
    <div class="containerOld my-large">
        <div class="success-message">
            {{ session('success') }}
        </div>
    </div>
    @endsession

    @session('error')
    <div class="containerOld my-large">
        <div class="unsuccess-message">
            {{ session('error') }}
        </div>
    </div>
    @endsession

    {{$slot}}

    <br><br>
    @if(\Illuminate\Support\Facades\Route::currentRouteName() !== 'home')
        <footer class="footer text-center text-lg-start">
            <!-- Copyright -->
            <div class="text-center">
                © 2026 Sandaru Fernando & Thilangana Dilshan & Gaurawa Hiran
            </div>

        </footer>
    @endif

</x-base-layout>
