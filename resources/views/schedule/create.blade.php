<x-app-layout title="Create Schedule">

    <main class="extback2">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Add new Schedule</h1>
            <br><br>
            <form
                action="{{route('schedule.store')}}"
                method="POST"
                enctype="multipart/form-data"
                class="card add-new-contact-form"
            >
                @csrf
                <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group @error('Date') has-error @enderror">
                                    <label>Date</label>
                                    <input type="date" id="userAddDate" name="Date" value="{{old('Date')}}">
                                    <p class="error-message">{{$errors->first('Date')}}</p>
                                </div>
                                <div class="form-group @error('Time') has-error @enderror">
                                    <label>Time</label>
                                    <input type="time" id="userAddTime" name="Time" value="{{old('Time')}}">
                                    <p class="error-message">{{$errors->first('Time')}}</p>
                                </div>

                                <div class="form-group @error('Status') has-error @enderror">
                                    <label>Status</label>
                                    <select id="statusSearch" name="Status" value="{{request('Status')}}">
                                        <option value="">Status</option>
                                        <option value="on-time">
                                            On-Time
                                        </option>
                                        <option value="delayed">
                                            Delayed
                                        </option>
                                        <option value="completed">
                                            Completed
                                        </option>
                                        <option value="cancel">
                                            Cancel
                                        </option>
                                    </select>
                                    <p class="error-message">{{$errors->first('status')}}</p>
                                </div>
                                <div class="form-group @error('allocations_id') has-error @enderror">
                                    <label>Allocation</label>
                                    <x-select-allocation/>
                                    <p class="error-message">{{$errors->first('allocations_id')}}</p>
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
