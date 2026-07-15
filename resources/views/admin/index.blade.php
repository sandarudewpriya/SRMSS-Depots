<x-app-layout title="Admin Page">
    <main>
        <br><br>
        <section>
            <div class="container">
                <h1 class="hero-slider-title"><strong>Depots - ඩිපෝ </strong><small>Admin Page</small><img height="200px" width="200px" src="{{asset('/img/Logo.png')}}"></h1>
                <br>

                <!-- Search form -->
                <section class="find-a-contact adminSearchForm">
                    <div class="container">
                        <form
                            action="{{route('admin.search')}}"
                            method="GET"
                            class="find-a-contact-form card flex p-medium"
                        >
                            <div class="find-a-contact-inputs">

                                {{--                                Category--}}
                                <div>
                                    <select id="status" name="category">
                                        <option value="">Category</option>
                                        <option value="admin">
                                            Admin
                                        </option>
                                        <option value="supervisor">
                                            Supervisor
                                        </option>
                                        <option value="user">
                                            User
                                        </option>
                                    </select>
                                </div>

                                {{--                                Search Text--}}
                                <div>
                                    <input type="text" class="searchformitems" placeholder="Search here" name="search_text" />
                                </div>

                            </div>
                            <div class="searchformButtons">
                                <a href="{{route('admin')}}" type="reset" class="btn" style="display: flex">
                                    ♻️ Reset
                                </a>
                                <button class="btn btn-primary" style="display: flex">
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
                <!--/ Search form -->
            </div>
            <br><br>
            <div class="user-items-listing">
                @foreach($users as $user)
                    <x-user :$user/>
                @endforeach
            </div>

        </section>
    </main>
</x-app-layout>
