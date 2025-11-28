<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        .btn { display: block; width: 100%; background-color: #4167B1; text-align: center; padding: 15px 0; text-decoration: none; border-radius: 50px; font-weight: bold; font-size: 16px; margin: 20px 0; }
        .footer { margin-top: 20px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h2>DevBlog</h2>
        
        <p>Hi {{ $user->name }},</p>
        
        <p>Thanks for signing up to DevBlog, great to have you!</p>
        
        <p>Please verify your email address by clicking the link below.</p>
        
        <a href="{{ route('verify.email', $user->verification_token) }}" class="btn" style="color: white;">Verify Email</a>
        
        <p class="footer">Thanks!</p>
    </div>
</body>
</html>