<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCC IT Portal</title>
    <link rel="manifest" href="/manifest.json">
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        header { background: #003366; color: white; padding: 1rem; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        .container { max-width: 1000px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; }
        .fab { position: fixed; bottom: 20px; right: 20px; background: #003366; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 24px; }
.btn { display: inline-block; padding: 8px 16px; background: #003366; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
input, textarea, select { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
.error { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
    <header>
         <nav>
            <a href="/">Home</a>
            <a href="/staff">Staff</a>
            <a href="/courses">Courses</a>
            <a href="/admissions">Admissions</a>
            <a href="/social">Social</a>
            <a href="/contact">Contact</a>
            @auth
                <a href="/admin/courses">Admin</a>
                <form method="POST" action="/logout" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:white; cursor:pointer;">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
            @endauth
        </nav>
    </header>
    <div class="container">
                @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif
        @yield('content')
            <a href="mailto:hod@ucc.edu.jm" class="fab">✉</a>
    </div>
  <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js').then(function(registration) {
                console.log('SW registered');
            }).catch(function(registrationError) {
                console.log('SW registration failed');
            });
        });
    }
</script>
</body>
</html>
