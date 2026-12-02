<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard</title>
        <link rel="stylesheet" href="/css/style.css">
    </head>
    <body>
        <div class="container">
            <h1>Welcome, {{ Auth::user()->name }}</h1>
            <p>This is your dashboard</p>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </div>
    </body>
</html>