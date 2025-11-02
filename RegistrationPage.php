<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Page</title>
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
            .name-registration, .password-registration {
            display: flex;
            gap: 0px 20px;
            }
            .name-box, .password-box {
            flex-direction: column;
            width:100%;
            }
            .password-include {
            text-align: left;
            font-size: 12px;
            margin-left: 8px;
            }
            .password-include p {
            font-family: 'Inter', sans-serif;
            margin-bottom: 12px;
            }
            .password-include li {
            font-family: 'Inter', sans-serif;
            color:#dc3545;
            margin-left: 14px;
            }
        </style>
    </head>
    <body>
        <!-- Registration Page title -->
        <div class="login-container">
        <h1>Create an Account</h1>
        <p class="subtitle">Enter your details to create an account</p>
        <!-- Name registration section -->
        <form name="loginInfo" action="LoginPage.php" onsubmit="return registrationVerification()">
            <div class="name-registration">
                <div class="name-box">
                    <label for="registrationFName">First Name</label>
                    <input type="text" id="registrationFName" required autocomplete="given-name">
                </div>
                <div class="name-box">
                    <label for="registrationLName">Last Name</label>
                    <input type="text" id="registrationLName" required autocomplete="family-name">
                </div>
            </div>
            <!-- Email registration section -->
            <label for="email">Email</label>
            <input id="email" type="email" placeholder="name@make-it-all.co.uk" required autocomplete="email">
            <div id="incorrectInput" class="incorrect-input">
                <p>&#x2757;Email must end @make-it-all.co.uk or be unique</p>
            </div>
            <!-- Password registration section -->
            <div class="password-registration">
                <div class="password-box">
                    <label for="password">Password</label>
                    <div class="password-field">
                        <input id="password" type="password" required autocomplete="new-password">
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
                </div>
                <div class="password-box">
                    <label for="confirmationPassword">Confirm Password</label>
                    <div class="password-field">
                        <input type="password" id="confirmationPassword" required autocomplete="new-password">
                    </div>
                </div>
            </div>
            <div id="unconfirmedInput" class="incorrect-input">
                <p>&#x2757;Passwords do not match</p>
            </div>
            <div class="password-include">
                <p>Password must include:</p>
                <ul id="passwordList">
                    <li id="PWcharacter"><span class="pw-symbol">&#10006;</span> 8–20 characters</li>
                    <li id="PWuppercase"><span class="pw-symbol">&#10006;</span> At least one uppercase letter</li>
                    <li id="PWlowercase"><span class="pw-symbol">&#10006;</span> At least one lowercase letter</li>
                    <li id="PWnumber"><span class="pw-symbol">&#10006;</span> At least one number</li>
                    <li id="PWspecial"><span class="pw-symbol">&#10006;</span> At least one special character</li>
                    <li id="PWspace"><span class="pw-symbol">&#10006;</span> No spaces</li>
                </ul>
            </div>
            <button type="submit" class="login-btn">Register</button>
        </form>
        <script src="LoginScript.js"></script>
    </body>
</html>