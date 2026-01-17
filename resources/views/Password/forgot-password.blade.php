<form method="POST" action="{{ route('forgot.checkEmail') }}">
    @csrf

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">

    @error('email')
        <div>{{ $message }}</div>
    @enderror

    <button type="submit">Continue</button>
</form>
