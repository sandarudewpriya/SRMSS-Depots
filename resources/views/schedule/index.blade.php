<x-app-layout title="Bus Schedule">

    <br>

    <main class="tableback">
        <section>
            <div class="container">
                <h1 class="hero-slider-title"><strong>Depots - ඩිපෝ</strong><img height="200px" width="200px" src="{{asset('/img/Logo.png')}}"></h1>
            </div>
            <h3 class="my-large p-medium">Manage Bus Schedule <small><a href="{{route('schedule.pdf')}}">Export PDF</a></small></h3>
            <x-search-form/>
            <div class="card p-medium">
                <div class="table-responsive tableback">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>ID#</th>
                            <th>Depot</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Route Number</th>
                            <th class="extMobile">Route</th>
                            <th>Bus Number</th>
                            <th>Driver</th>
                            <th>Helper</th>
                            <th>Map</th>
                            <th>Assign User</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($schedules as $schedule)
                        <tr>
                            <td>
                                {{$schedule->id}}
                            </td>
                            <td>
                                {{$schedule->allocation->depot->Name}}
                            </td>
                            <td>
                                {{$schedule->Date}}
                            </td>
                            <td>
                                {{$schedule->Time}}
                            </td>
                            <td>
                                {{$schedule->Status}}
                            </td>
                            <td>
                                {{$schedule->allocation->route->Route_Number}}
                            </td>
                            <td>
                                {{$schedule->allocation->route->Name}}
                            </td>
                            <td>
                                {{$schedule->allocation->vehical->Bus_Number}}
                            </td>
                            <td>
                                {{$schedule->allocation->driver->Name}} <br>
                                Mobile - {{$schedule->allocation->driver->Mobile_Number}} <br>
                                Licence ExDate - {{$schedule->allocation->driver->Licence_ExDate}}
                            </td>
                            <td>
                                {{$schedule->allocation->helper->Name}} <br>
                                Mobile - {{$schedule->allocation->helper->Mobile_Number}}
                            </td>
                            <td>
                                <a target="_blank" href="{{$schedule->allocation->route->Map_Link}}"><img class="mapIcon" src="{{asset('img/map.png')}}"></a>
                            </td>
                            <td>
                                {{$schedule->allocation->user->Name}}
                            </td>
                            <td class="">
                                <a
                                    href="{{route('schedule.edit',$schedule->id)}}"
                                    class="btn btn-edit inline-flex items-center"
                                    style="display: inline-block"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke-width="1.5"
                                        stroke="currentColor"
                                        style="width: 12px; margin-right: 5px"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"
                                        />
                                    </svg>

                                    edit
                                </a>

                                <form action="{{route('schedule.delete',$schedule->id)}}"
                                      method="POST" class="inline-flex"
                                      style="display: inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you sure you want to delete Schedule: {{$schedule->allocation->route->Route_Number}} - {{$schedule->Date}} - {{$schedule->Time}}?')"
                                            class="btn btn-delete inline-flex items-center">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            style="width: 12px; margin-right: 5px"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                                            />
                                        </svg>

                                        delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-large">
                                                                    You didn't have any Bus Schedule yet.
                            </td>
                        </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


        </section>
    </main>
</x-app-layout>
