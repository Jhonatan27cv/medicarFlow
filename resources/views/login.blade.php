<div>
    <form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="username" name="username" required />
    <input type="password" name="password" required />
    <button type="submit">Login</button>
</form>
</div>
