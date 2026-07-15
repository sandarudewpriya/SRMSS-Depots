<x-app-layout title="Update Depot">

    <main class="extback1">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Update Depot</h1>
            <br><br>
            <form
                action="{{route('depot.update',$depot->id)}}"
                method="POST"
                enctype="multipart/form-data"
                class="card add-new-contact-form"
            >
                @csrf
                @method('PUT')
                <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group @error('Name') has-error @enderror">
                                    <label>Name</label>
                                    <input type="text" id="" name="Name" value="{{old('Name',$depot->Name)}}">
                                    <p class="error-message">{{$errors->first('Name')}}</p>
                                </div>
                                <div class="form-group @error('Town') has-error @enderror">
                                    <label>Town</label>
                                    <input type="text" id="" name="Town" value="{{old('Town',$depot->Town)}}">
                                    <p class="error-message">{{$errors->first('Town')}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-medium" style="width: 100%">
                        <div class="flex justify-end gap-1">
                            <button type="reset" class="btn btn-default">Reset</button>
                            <button class="btn btn-primary">Update</button>
                        </div>
                    </div>
            </form>

        </div>
    </main>
</x-app-layout>
