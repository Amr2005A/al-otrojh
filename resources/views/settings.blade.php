<h2>تغيير كلمة السر</h2>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form action="{{ route('settings.update') }}" method="POST">
    @csrf
    <input type="password" name="new_password" placeholder="كلمة السر الجديدة" required>
    <button type="submit">تحديث</button>
</form>
