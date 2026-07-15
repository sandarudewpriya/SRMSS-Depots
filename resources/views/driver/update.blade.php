<x-app-layout title="Update Driver">

    <main class="extback1">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Update Driver</h1>
            <br><br>
            <form
                action="{{route('driver.update',$driver->id)}}"
                method="POST"
                enctype="multipart/form-data"
                class="card add-new-contact-form">
                @csrf
                @method('PUT')
                <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group @error('Name') has-error @enderror">
                                    <label>Name</label>
                                    <input type="text" id="" name="Name" value="{{old('Name',$driver->Name)}}">
                                    <p class="error-message">{{$errors->first('Name')}}</p>
                                </div>
                                <div class="form-group @error('Mobile_Number') has-error @enderror">
                                    <label>Mobile Number</label>
                                    <input type="text" id="" name="Mobile_Number" value="{{old('Mobile_Number',$driver->Mobile_Number)}}">
                                    <p class="error-message">{{$errors->first('Mobile_Number')}}</p>
                                </div>
                                <div class="form-group @error('Licence_Number') has-error @enderror">
                                    <label>Licence Number</label>
                                    <input type="text" id="" name="Licence_Number" value="{{old('Licence_Number',$driver->Licence_Number)}}">
                                    <p class="error-message">{{$errors->first('Licence_Number')}}</p>
                                </div>
                                <div class="form-group @error('Licence_ExDate') has-error @enderror">
                                    <label>Licence ExDate</label>
                                    <input type="date" id="userAddDate" name="Licence_ExDate" value="{{old('Licence_ExDate',$driver->Licence_ExDate)}}">
                                    <p class="error-message">{{$errors->first('Licence_ExDate')}}</p>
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
