<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Page</title>
        <style>
            * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            }
            body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #ffffff;
            }
            .login-container {
            background: #f0f7f7;
            padding: 40px 35px 30px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: 1px solid #ffd700;
            width: 600px;
            text-align: center;
            }
            h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 0.3px;
            }
            .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
            font-family: 'Inter', sans-serif;
            }
            .login-form {
            text-align: left;
            }
            label {
            font-size: 14px;
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            }
            .password-field {
            position: relative;
            display: flex;
            align-items: center;
            }
            input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 14px;
            transition: border-color 0.2s;
            font-family: 'Inter', sans-serif;
            line-height: 1.2;
            box-sizing: border-box;
            }
            input:focus {
            border-color: #daa520;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.25);
            }
            .toggle-password {
            position: absolute;
            right: 12px;
            cursor: pointer;
            user-select: none;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            }
            .toggle-password svg {
            pointer-events: none;
            margin-bottom: 15px;
            }
            .login-btn {
            width: 100%;
            background: #daa520;
            color: #1a1a1a;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
            margin: 12px 0;
            }
            .login-btn:hover {
            background: #c99a1e;
            }
            .incorrect-input p {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            color:#dc3545;
            text-align: left;
            margin-bottom: 12px;
            }
            .register-text {
            margin-top: 12px;
            font-size: 14px;
            color: #666;
            font-family: 'Inter', sans-serif;
            }
            .register-text a {
            color: #daa520;
            text-decoration: none;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            }
            .register-text a:hover {
            text-decoration: underline;
            color: #ffd700;
            }
        </style>
    </head>
    <body>
        <!-- Login Page title -->
        <div class="login-container">
            <h1>Welcome Back</h1>
            <p class="subtitle">Enter your email and password to access your account</p>
            <form name="loginInfo" action="home.html" onsubmit="return loginVerification()" method="post" class="login-form">
                <!-- Email section-->
                <label for="email">Email</label>
                <input name="email" type="email" id="email" placeholder="name@make-it-all.co.uk" required autocomplete="email">
                <!-- Password section-->
                <label for="password">Password</label>
                <div class="password-field">
                    <input name="password" type="password" id="password" required autocomplete="current-password">
                    <span class="toggle-password" id="togglePassword">
                        <!-- Draws an image of an open eye -->
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#777" stroke-width="2">
                            <path d="M1.5 12s4.5-7.5 10.5-7.5S22.5 12 22.5 12s-4.5 7.5-10.5 7.5S1.5 12 1.5 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <!-- Draws an image of an eye with a diagonal line across -->
                        <svg id ="eyeClosed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#777" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1.5 12s4.5-7.5 10.5-7.5S22.5 12 22.5 12s-4.5 7.5-10.5 7.5S1.5 12 1.5 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M3 3l18 18" />
                        </svg>
                    </span>
                </div>
                <!-- Login button -->
                <button type="submit" class="login-btn">Log In</button>
            </form>
            <div id="incorrectInput" class="incorrect-input">
                <p>&#x2757;Wrong email or password</p>
            </div>
            <!-- Registration section -->
            <p class="register-text">Don’t Have An Account? <a href="RegistrationPage.php">Register Now</a></p>
        </div>
        <script src="LoginScript.js"></script>
    </body>
</html>