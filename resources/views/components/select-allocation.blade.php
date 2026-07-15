<div>
    <select id="allocationSelect" name="allocations_id" value="{{request('allocations_id')}}">
        <option value="" style="display: block">Allocation</option>
        @foreach($allocations as $allocation)
            <option value="{{$allocation->id}}"
                {{request('allocations_id') == $allocation->id ? 'selected' : ''}}
                @selected($attributes->get('value') == $allocation->id)>
                Depot - {{$allocation->depot->Name}} || Route - {{$allocation->route->Route_Number}}-{{$allocation->route->Name}} || Bus - {{$allocation->vehical->Bus_Number}}
                 || Driver - {{$allocation->driver->Name}} || Helper - {{$allocation->helper->Name}}
            </option>
        @endforeach
    </select>
</div>
