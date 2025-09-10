<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #F7D1F8, #FCD9D2, #FEEFCB);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            max-width: 500px; /* Increased from 400px to 500px */
            padding: 30px; /* Increased padding */
            background: ;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .btn-login {
            background-color: #621E80;
            color: #fff;
            border: none;
        }
        .btn-login:hover {
            background-color: #E88F4A;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2 class="text-center mb-4">Admin Login</h2>
        <form action="process_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <button type="submit" name="login" class="btn btn-block btn-login">Login</button>
            </div>
        </form>
    </div>
</body>
</html>
