<x-app-layout title="Create Allocation">

    <main class="extback2">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Add new Allocation</h1>
            <br><br>
            <form
                action="{{route('allocation.store')}}"
                method="POST"
                enctype="multipart/form-data"
                class="card add-new-contact-form"
            >
                @csrf
                <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group @error('depots_id') has-error @enderror">
                                    <label>Depot</label>
                                    <x-select-depot/>
                                    <p class="error-message">{{$errors->first('depots_id')}}</p>
                                </div>
                                <div class="form-group @error('routes_id') has-error @enderror">
                                    <label>Route</label>
                                    <x-select-route/>
                                    <p class="error-message">{{$errors->first('routes_id')}}</p>
                                </div>
                                <div class="form-group @error('vehicals_id') has-error @enderror">
                                    <label>Bus</label>
                                    <x-select-vehicle/>
                                    <p class="error-message">{{$errors->first('vehicals_id')}}</p>
                                </div>
                                <div class="form-group @error('drivers_id') has-error @enderror">
                                    <label>Driver</label>
                                    <x-select-driver/>
                                    <p class="error-message">{{$errors->first('drivers_id')}}</p>
                                </div>
                                <div class="form-group @error('helpers_id') has-error @enderror">
                                    <label>Helper</label>
                                    <x-select-helper/>
                                    <p class="error-message">{{$errors->first('helpers_id')}}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="p-medium" style="width: 100%">
                    <div class="flex justify-end gap-1">
                        <button type="reset" class="btn btn-default">Reset</button>
                        <button class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>

        </div>
    </main>
</x-app-layout>
