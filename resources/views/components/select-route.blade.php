<div>
    <select id="routesSelect" name="routes_id" value="{{request('routes_id')}}">
        <option value="" style="display: block">Route</option>
        @foreach($routes as $route)
            <option value="{{$route->id}}"
                {{request('routes_id') == $route->id ? 'selected' : ''}}
                @selected($attributes->get('value') == $route->id)>
                {{$route->Route_Number}} - {{$route->Name}}
            </option>
        @endforeach
    </select>
</div>
