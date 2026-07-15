<!-- Search form -->
<section class="find-a-contact">
    <div class="container searchFormContainer" id="searchContainer">
        <form
            @auth()
                action="{{route('schedule.search')}}"
            @endauth
            @guest()
                action="{{route('home.search')}}"
            @endguest
            method="GET"
            class="find-a-contact-form card flex p-medium"
            id="searchForm"
        >
            <div class="find-a-contact-inputs">

                <x-select-depot class="searchformitems"/>

                <x-select-route class="searchformitems"/>

                <div>
                    <input type="date" class="searchformitems" id="searchdate" name="Date" value="{{request('Date')}}" />
                </div>

{{--                <div>--}}
{{--                    <input type="text" class="searchformitems" id="search_text" placeholder="Search here" name="search_text" value="{{request('search_text')}}" />--}}
{{--                </div>--}}
            </div>
            <div class="searchformButtons">
                @auth()
                <a href="{{route('schedule')}}" class="btn btn-find-a-contact-reset" style="display: flex">
                    ♻️ Reset
                </a>
                @endauth
                @guest()
                        <a href="{{route('home')}}" class="btn btn-find-a-contact-reset" style="display: flex">
                            ♻️ Reset
                        </a>
                    @endguest
                <button class="btn btn-primary btn-find-a-contact-submit" id="searchBtn" style="display: flex">
                    🔍︎ Search
                </button>
            </div>
        </form>
    </div>
</section>
<!--/ Search form -->

