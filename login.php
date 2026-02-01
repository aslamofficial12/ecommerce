<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-box">
    <img src="images/logo.png" alt="VibeWear Logo" class="login-logo">
    
    <h2>Login</h2>
    <form method="post" action="login_process.php">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        
        <button type="submit">Login</button>
        
      
    </form>
</div>

</body>
</html>
