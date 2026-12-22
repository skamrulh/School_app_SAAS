<!DOCTYPE html>
<html>
<head>
    <title>One School Gateway - Login</title>
    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 100px auto; }
        input { display: block; width: 100%; margin: 8px 0; padding: 8px; }
        button { padding: 8px 16px; }
    </style>
</head>
<body>
    <h2>Login</h2>
    <form method="POST" action="/users/login">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</body>
</html>