<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        .logo { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 20px; }
        /* Your specific button color #4167B1 */
        .btn { display: block; width: 100%; background-color: #4167B1; text-align: center; padding: 15px 0; text-decoration: none; border-radius: 50px; font-weight: bold; font-size: 16px; margin: 20px 0; }
        .footer { margin-top: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">DevBlog</div>
        
        <p>Hi,</p>
        
        <p>You are receiving this email because we received a password reset request for your account.</p>
        
        <p>Click the button below to reset your password:</p>
        
        <a href="{{ route('password.reset', $token) }}?email={{ $email }}" class="btn" style="color: white;">Reset Password</a>
        
        <p>This password reset link will expire in 60 minutes.</p>
        
        <p>If you did not request a password reset, no further action is required.</p>
        
        <p class="footer">Thanks,<br>The DevBlog Team</p>
    </div>
</body>
</html>