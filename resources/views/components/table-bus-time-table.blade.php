@props(['timetables'])
<div class="container small my-5">

    <div class="table-responsive table-container">
        <table id="dtBasicExample" class="table responsive my-table" style="min-width:800px;">
            <thead>
            <tr>
                <th>Depot</th>
                <th>Date</th>
                <th class="text-center">Time</th>
                <th>Status</th>
                <th>Route Number</th>
                <th class="extMobile">Route</th>
                <th>Bus Number</th>
                <th>Map</th>
            </tr>
            </thead>
            <tbody>
            @forelse($timetables as $timetable)
                <tr class="listitem">
                    <td class="td-extention">{{$timetable->allocation->depot->Name}}</td>
                    <td class="td-name text-uppercase" title="Name">
                        <div class="tbl-btn d-sm-none text-primary cursor-pointer d-flex align-items-center h-100"><i class="fa fa-chevron-circle-down" aria-hidden="true">
                            </i></div><a class="hyperlink" href="#">{{$timetable->Date}}</a>
                    </td>
                    <td class="td-extention" title="Extension">{{$timetable->Time}}</td>
                    <td class="td-direct_number" title="Direct_Number"><a href="#">{{$timetable->Status}}</a></td>
                    <td class="td-phone-number" title="Phone_Number"><a href="#">{{$timetable->allocation->route->Route_Number}}</a></td>
                    <td class="td-email extMobile" title="Email"><a href="#">{{$timetable->allocation->route->Name}}</a></td>
                    <td class="td-designation" title="Designation">{{$timetable->allocation->vehical->Bus_Number}}</td>
                    <td class="" title="Email"><a target="_blank" href="{{$timetable->allocation->route->Map_Link}}"><img class="mapIcon" src="{{asset('img/map.png')}}"></a></td>

                </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-large">
                            We didn't have any Bus Schedule for the searched criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

