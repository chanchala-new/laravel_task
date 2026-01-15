<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>Seller Login</h1>
    <form id="sellerLoginForm">
        <input type="email" id="email" placeholder="Email" required><br><br>
        <input type="password" id="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
       <p id="message"></p>

    <script>
        const form = document.getElementById('sellerLoginForm');
        const message = document.getElementById('message');

         form.addEventListener('submit',async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
             const res = await fetch('/api/seller/login', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({email, password})
            });
             const data = await res.json();
             if(res.ok){
                localStorage.setItem('access_token', data.access_token);
                localStorage.setItem('role', data.role);
                localStorage.setItem('name', data.name);
                localStorage.setItem('email', data.name);
                message.innerText = "Login successful! Redirecting...";
                window.location.href = "/add-seller";
            } else {
                message.innerText = data.message;
            }
         

        });
        </script>
</body>
</html>

