<x-app-layout title="Create Depot">

    <main class="extback2">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Add new Depot</h1>
            <br><br>
            <form
                action="{{route('depot.store')}}"
                method="POST"
                enctype="multipart/form-data"
                class="card add-new-contact-form"
            >
                @csrf
                <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group @error('Name') has-error @enderror">
                                    <label>Name</label>
                                    <input type="text" id="" name="Name" value="{{old('Name')}}">
                                    <p class="error-message">{{$errors->first('Name')}}</p>
                                </div>
                                <div class="form-group @error('Town') has-error @enderror">
                                    <label>Town</label>
                                    <input type="text" id="" name="Town" value="{{old('Town')}}">
                                    <p class="error-message">{{$errors->first('Town')}}</p>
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
