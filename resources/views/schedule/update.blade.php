<x-app-layout title="Update Schedule">

    <main class="extback1">
        <div class="containerOld">
            <br><br>
            <h1 class="contact-details-page-title">Update Schedule</h1>
            <br><br>
            <form
                action="{{route('schedule.update',$schedule->id)}}"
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
                                <div class="form-group @error('Date') has-error @enderror">
                                    <label>Date</label>
                                    <input type="date" id="userAddDate" name="Date" value="{{old('Date',$schedule->Date)}}">
                                    <p class="error-message">{{$errors->first('Date')}}</p>
                                </div>
                                <div class="form-group @error('Time') has-error @enderror">
                                    <label>Time</label>
                                    <input type="time" id="userAddTime" name="Time" value="{{old('Time',$schedule->Time)}}">
                                    <p class="error-message">{{$errors->first('Time')}}</p>
                                </div>

                                <div class="form-group @error('Status') has-error @enderror">
                                    <label>Status</label>
                                    <select id="statusSearch" name="Status" value="{{old('Status')}}">
                                        <option value="">Status</option>
                                        <option value="on-time"
                                            {{old('Status', $schedule->Status) == 'on-time' ? 'selected' : ''}}>
                                            On-Time
                                        </option>
                                        <option value="delayed"
                                            {{old('Status', $schedule->Status) == 'delayed' ? 'selected' : ''}}>
                                            Delayed
                                        </option>
                                        <option value="completed"
                                            {{old('Status', $schedule->Status) == 'completed' ? 'selected' : ''}}>
                                            Completed
                                        </option>
                                        <option value="cancel"
                                            {{old('Status', $schedule->Status) == 'cancel' ? 'selected' : ''}}>
                                            Cancel
                                        </option>
                                    </select>
                                    <p class="error-message">{{$errors->first('status')}}</p>
                                </div>
                                <div class="form-group @error('allocations_id') has-error @enderror">
                                    <label>Allocation</label>
                                    <x-select-allocation :value="old('allocations_id',$schedule->allocation->id)"/>
                                    <p class="error-message">{{$errors->first('allocations_id')}}</p>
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
