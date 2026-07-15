<x-app-layout title="Update Vehicle">

    <main class="extback1">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Update Vehicle</h1>
            <br><br>
            <form
                action="{{route('vehicle.update',$vehicle->id)}}"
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
                                <div class="form-group @error('Bus_Number') has-error @enderror">
                                    <label>Bus Number</label>
                                    <input type="text" id="" name="Bus_Number" value="{{old('Bus_Number',$vehicle->Bus_Number)}}">
                                    <p class="error-message">{{$errors->first('Bus_Number')}}</p>
                                </div>
                                <div class="form-group @error('Seating_Capacity') has-error @enderror">
                                    <label>Seating Capacity</label>
                                    <input type="number" id="" name="Seating_Capacity" value="{{old('Seating_Capacity',$vehicle->Seating_Capacity)}}">
                                    <p class="error-message">{{$errors->first('Seating_Capacity')}}</p>
                                </div>
                                <div class="form-group @error('Service_Date') has-error @enderror">
                                    <label>Service Date</label>
                                    <input type="date" id="" name="Service_Date" value="{{old('Service_Date',$vehicle->Service_Date)}}">
                                    <p class="error-message">{{$errors->first('Service_Date')}}</p>
                                </div>
                                <div class="form-group @error('Service_Mileage') has-error @enderror">
                                    <label>Service Mileage</label>
                                    <input type="number" id="userAddDate" name="Service_Mileage" value="{{old('Service_Mileage',$vehicle->Service_Mileage)}}">
                                    <p class="error-message">{{$errors->first('Service_Mileage')}}</p>
                                </div>
                                <div class="form-group @error('Licence_Update') has-error @enderror">
                                    <label>Licence Update</label>
                                    <input type="date" id="" name="Licence_Update" value="{{old('Licence_Update',$vehicle->Licence_Update)}}">
                                    <p class="error-message">{{$errors->first('Licence_Update')}}</p>
                                </div>
                                <div class="form-group @error('KM_Per_Litter') has-error @enderror">
                                    <label>KM_Per Litter</label>
                                    <input type="number" id="userAddDate" name="KM_Per_Litter" value="{{old('KM_Per_Litter',$vehicle->KM_Per_Litter)}}">
                                    <p class="error-message">{{$errors->first('KM_Per_Litter')}}</p>
                                </div>
                                <div class="form-group @error('Engin_Capacity') has-error @enderror">
                                    <label>Engin Capacity</label>
                                    <input type="number" id="userAddDate" name="Engin_Capacity" value="{{old('Engin_Capacity',$vehicle->Engin_Capacity)}}">
                                    <p class="error-message">{{$errors->first('Engin_Capacity')}}</p>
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
