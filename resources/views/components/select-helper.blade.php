<div>
    <select id="helperSelect" name="helpers_id" value="{{request('helpers_id')}}">
        <option value="" style="display: block">Helper</option>
        @if($helpers->isEmpty())
            <option value="" style="display: block">All helpers allocated</option>
        @else
            @foreach($helpers as $helper)
                <option value="{{$helper->id}}"
                    {{request('helpers_id') == $helper->id ? 'selected' : ''}}
                    @selected($attributes->get('value') == $helper->id)>
                    {{$helper->Name}} - LicenceEx - {{$helper->Mobile_Number}}
                </option>
            @endforeach
        @endif
    </select>
</div>
