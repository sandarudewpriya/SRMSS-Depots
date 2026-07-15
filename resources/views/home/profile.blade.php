<x-app-layout title="My Account">

    <main>
        <div class="container-small">
            <h1 class="car-details-page-title">My Profile</h1>
            <ul>
                <li class="user-propic-li"><strong>Name -</strong> {{$user->Name}}</li>
                <li class="user-propic-li"><strong>Uesr Category -</strong> {{$user->Category}}</li>
                <li class="user-propic-li"><strong>Mobile Number - </strong>{{$user->Mobile_Number}}</li>

                <li class="user-propic-li"><strong>Depot -</strong> {{$user->depotUser->Name}}</li>

                <img src="{{asset('/img/profilePic.jpg')}}" width="200px" style="border-radius: 10px">
            </ul>
        </div>
    </main>
</x-app-layout>
