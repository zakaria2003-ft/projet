<h2>Register</h2>

<form method="POST" action="/admin/register">
    @csrf

    <input type="text" name="username" placeholder="Username"><br><br>

    <input type="password" name="password" placeholder="Password"><br><br>

    <select name="role">
        <option value="admin">Admin</option>
        <option value="enseignant">Enseignant</option>
    </select><br><br>

    <button type="submit">Register</button>
</form>

<a href="/admin/login">Login</a>