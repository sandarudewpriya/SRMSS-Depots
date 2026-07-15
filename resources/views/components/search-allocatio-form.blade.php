<!-- Search form -->
<section class="find-a-contact">
    <div class="container searchFormContainer" id="searchContainer">
        <form
            action="{{route('allocation.search')}}"
            method="GET"
            class="find-a-contact-form card flex p-medium"
            id="searchForm"
        >
            <div class="find-a-contact-inputs">
                <x-select-depot/>

                <x-select-route/>

            </div>
            <div class="searchformButtons">
                <a href="{{route('allocation')}}" class="btn btn-find-a-contact-reset" style="display: flex">
                    ♻️ Reset
                </a>
                <button class="btn btn-primary btn-find-a-contact-submit" id="searchBtn" style="display: flex">
                    🔍︎ Search
                </button>
            </div>
        </form>
    </div>
</section>
<!--/ Search form -->

