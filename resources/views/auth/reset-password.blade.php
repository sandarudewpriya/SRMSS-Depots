<x-guest-layout title="Rest Password" bodyClass="page-login">
    <h1 class="auth-page-title">Reset Password</h1>

    <form action="{{route('password.reset')}}" method="post">
        @csrf

        <div class="form-group @error('Mobile_Number') has-error @enderror">
            <input type="number" placeholder="Mobile Number" name="Mobile_Number" value="{{ request('Mobile_Number') }}"/>
            <div class="error-message">
                {{ $errors->first('Mobile_Number') }}
            </div>
        </div>

        <div class="form-group @error('old_password') has-error @enderror">
            <input type="password" placeholder="Old Password" name="old_password"/>
            <div class="error-message">
                {{ $errors->first('old_password') }}
            </div>
        </div>

        <div class="form-group @error('new_password') has-error @enderror">
            <input type="password" placeholder="New Password" name="new_password"/>
            <div class="error-message">
                {{ $errors->first('new_password') }}
            </div>
        </div>

        <div class="form-group">
            <input type="password" placeholder="Repeat New Password" name="new_password_confirmation"/>
        </div>

        <button class="btn btn-primary btn-login w-full">
            Reset Password
        </button>
    </form>
</x-guest-layout>
