<!DOCTYPE html>
<html>
<head>
    <title>Thank You for Contacting Amka Mama Vision</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #E63946, #C53030);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 0 0 10px 10px;
        }
        .greeting {
            font-size: 1.2em;
            margin-bottom: 20px;
        }
        .message {
            margin-bottom: 30px;
        }
        .signature {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #E63946;
        }
        .social-links {
            margin-top: 20px;
            text-align: center;
        }
        .social-link {
            display: inline-block;
            margin: 0 10px;
            color: #E63946;
            text-decoration: none;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #888;
            font-size: 0.9em;
        }
        .contact-info {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Thank You for Contacting Us!</h2>
    </div>
    
    <div class="content">
        <div class="greeting">
            <strong>Hello {{ $name }},</strong>
        </div>
        
        <div class="message">
            <p>Thank you for reaching out to Amka Mama Vision. We have received your message and appreciate you taking the time to contact us.</p>
            
            <p>Our team will review your inquiry and get back to you within <strong>24-48 hours</strong> during business days (Monday-Friday, 8am-5pm EAT).</p>
            
            <p>If your matter is urgent, please feel free to call us directly at:</p>
            
            <div class="contact-info">
                <p><strong>📞 Phone:</strong> +254 700 000 000<br>
                <strong>📧 Email:</strong> info@amkamamavision.org<br>
                <strong>📍 Office:</strong> Mombasa Road, Nairobi, Kenya</p>
            </div>
        </div>
        
        <p>While you wait for our response, you can:</p>
        <ul>
            <li>Visit our website to learn more about our programs</li>
            <li>Follow us on social media for updates and stories</li>
            <li>Read about the impact we're creating together</li>
        </ul>
        
        <div class="social-links">
            <a href="#" class="social-link">Facebook</a> |
            <a href="#" class="social-link">Twitter</a> |
            <a href="#" class="social-link">Instagram</a> |
            <a href="#" class="social-link">LinkedIn</a>
        </div>
        
        <div class="signature">
            <p>With gratitude,<br>
            <strong>The Amka Mama Vision Team</strong><br>
            <em>Empowering women to arise and lead</em></p>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} Amka Mama Vision. All rights reserved.<br>
        Mombasa Road, Nairobi, Kenya | Registered Kenyan NGO</p>
    </div>
</body>
</html>