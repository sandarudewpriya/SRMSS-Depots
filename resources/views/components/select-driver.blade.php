<div>
    <select id="driverSelect" name="drivers_id" value="{{request('drivers_id')}}">
        <option value="" style="display: block">Driver</option>
        @if($drivers->isEmpty())
            <option value="" style="display: block">All drivers allocated</option>
        @else
            @foreach($drivers as $driver)
                <option value="{{$driver->id}}"
                    {{request('drivers_id') == $driver->id ? 'selected' : ''}}
                    @selected($attributes->get('value') == $driver->id)>
                    {{$driver->Name}} - Mobile - {{$driver->Mobile_Number}}
                </option>
            @endforeach
        @endif
    </select>
</div>
