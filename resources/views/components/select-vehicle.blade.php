<div>
    <select id="busSelect" name="vehicals_id" value="{{request('vehicals_id')}}">
        <option value="" style="display: block">Bus</option>
        @if($buses->isEmpty())
            <option value="" style="display: block">All buses allocated</option>
        @else
            @foreach($buses as $bus)
                <option value="{{$bus->id}}"
                    {{request('vehicals_id') == $bus->id ? 'selected' : ''}}
                    @selected($attributes->get('value') == $bus->id)>
                    {{$bus->Bus_Number}} - LicenceEx - {{$bus->Licence_Update}}
                </option>
            @endforeach
        @endif
    </select>
</div>
