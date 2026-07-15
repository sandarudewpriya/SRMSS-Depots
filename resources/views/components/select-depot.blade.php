<div>
    <select id="depotsSelect" name="depots_id" value="{{request('depots_id')}}">
        <option value="" style="display: block">Depot</option>
        @foreach($depots as $depot)
            <option value="{{$depot->id}}"
                {{request('depots_id') == $depot->id ? 'selected' : ''}}
                @selected($attributes->get('value') == $depot->id)>
                {{$depot->Name}}
            </option>
        @endforeach
    </select>
</div>
