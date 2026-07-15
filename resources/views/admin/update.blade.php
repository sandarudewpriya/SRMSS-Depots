<x-app-layout title="Update User">

    <main class="extback1">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Update User</h1>
            <br><br>
            <form
                action="{{route('admin.update',$user->id)}}"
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
                                    <input type="text" id="userCreateName" name="Name" value="{{old('Name',$user->Name)}}">
                                    <p class="error-message">{{$errors->first('Name')}}</p>
                                </div>
                                <div class="form-group @error('Mobile_Number') has-error @enderror">
                                    <label>Mobile Number</label>
                                    <input type="number" id="userCreatePhone" name="Mobile_Number" value="{{old('Mobile_Number',$user->Mobile_Number)}}">
                                    <p class="error-message">{{$errors->first('Mobile_Number')}}</p>
                                </div>
                                <div class="form-group @error('Category') has-error @enderror">
                                    <label>Category</label>
                                    <select id="statusSearch" name="Category" value="{{old('Category')}}">
                                        <option value="">Category</option>
                                        <option value="admin" {{old('Category',$user->Category) == 'admin' ? 'selected' : ''}}>
                                            Admin
                                        </option>
                                        <option value="supervisor" {{old('Category',$user->Category) == 'supervisor' ? 'selected' : ''}}>
                                            Supervisor
                                        </option>
                                        <option value="user" {{old('Category',$user->Category) == 'user' ? 'selected' : ''}}>
                                            User
                                        </option>
                                    </select>
                                    <p class="error-message">{{$errors->first('Category')}}</p>
                                </div>
                                <div class="form-group @error('password') has-error @enderror">
                                    <label>Password</label>
                                    <input type="password" id="userCreatePassword" name="password" value="{{old('password')}}">
                                    <p class="error-message">{{$errors->first('password')}}</p>
                                </div>
                                <div class="form-group @error('depots_id') has-error @enderror">
                                    <label>Depot</label>
                                    <x-select-depot :value="old('depots_id',$user->depots_id)"/>
                                    <p class="error-message">{{$errors->first('depots_id')}}</p>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <br><br>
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
