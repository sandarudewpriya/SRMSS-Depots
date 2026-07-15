<x-guest-layout title="Login" bodyClass="page-login">
    <h1 class="auth-page-title">Login</h1>

    <form action="{{route('login.store')}}" method="post">
        @csrf
        {{--        @dump($errors->all())--}}
        <div class="form-group @error('Mobile_Number') has-error @enderror">
            <input type="number" placeholder="Your Mobile Number" name="Mobile_Number"
                   value="{{old('Mobile_Number')}}"/>
            <div class="error-message">{{ $errors->first('Mobile_Number') }}</div>
        </div>
        <div class="form-group @error('password') has-error @enderror">
            <input type="password" placeholder="Your Password" name="password"/>
            <div class="error-message">{{ $errors->first('password') }}</div>
        </div>
        <div class="text-right mb-medium">
            <a href="{{route('password')}}" class="auth-page-password-reset">
                Forgot Password or Reset?
            </a>
        </div>

        <button class="btn btn-primary btn-login w-full">Login</button>
    </form>
</x-guest-layout>
