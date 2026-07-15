<x-app-layout title="Update Route">

    <main class="extback1">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Update Route</h1>
            <br><br>
            <form
                action="{{route('route.update',$route->id)}}"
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
                                <div class="form-group @error('Route_Number') has-error @enderror">
                                    <label>Route Number</label>
                                    <input type="text" id="" name="Route_Number" value="{{old('Route_Number',$route->Route_Number)}}">
                                    <p class="error-message">{{$errors->first('Route_Number')}}</p>
                                </div>
                                <div class="form-group @error('Name') has-error @enderror">
                                    <label>Name</label>
                                    <input type="text" id="" name="Name" value="{{old('Name',$route->Name)}}">
                                    <p class="error-message">{{$errors->first('Name')}}</p>
                                </div>
                                <div class="form-group @error('Start_Town') has-error @enderror">
                                    <label>Start Town</label>
                                    <input type="text" id="" name="Start_Town" value="{{old('Start_Town',$route->Start_Town)}}">
                                    <p class="error-message">{{$errors->first('Start_Town')}}</p>
                                </div>
                                <div class="form-group @error('End_Town') has-error @enderror">
                                    <label>End Town</label>
                                    <input type="text" id="" name="End_Town" value="{{old('End_Town',$route->End_Town)}}">
                                    <p class="error-message">{{$errors->first('End_Town')}}</p>
                                </div>
                                <div class="form-group @error('Description') has-error @enderror">
                                    <label>Description</label>
                                    <input type="text" id="" name="Description" value="{{old('Description',$route->Description)}}">
                                    <p class="error-message">{{$errors->first('Description')}}</p>
                                </div>
                                <div class="form-group @error('Total_Distance') has-error @enderror">
                                    <label>Total Distance</label>
                                    <input type="number" id="" name="Total_Distance" value="{{old('Total_Distance',$route->Total_Distance)}}">
                                    <p class="error-message">{{$errors->first('Total_Distance')}}</p>
                                </div>
                                <div class="form-group @error('Map_Link') has-error @enderror">
                                    <label>Map Link</label>
                                    <textarea type="text" id="" name="Map_Link" value="{{old('Map_Link',$route->Map_Link)}}">{{old('Map_Link',$route->Map_Link)}}</textarea>
                                    <p class="error-message">{{$errors->first('Map_Link')}}</p>
                                </div>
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
