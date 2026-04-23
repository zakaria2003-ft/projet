<h2>Login</h2>

@if(session('msg'))
<p style="color:red">{{ session('msg') }}</p>
@endif

<form method="POST" action="/admin/login">
    @csrf

    <input type="text" name="username" placeholder="Username"><br><br>

    <input type="password" name="password" placeholder="Password"><br><br>

    <select name="role">
        <option value="admin">Admin</option>
        <option value="enseignant">Enseignant</option>
    </select><br><br>

    <button type="submit">Login</button>
</form>

<a href="/admin/register">Create account</a>