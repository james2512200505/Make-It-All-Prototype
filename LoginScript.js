const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');
const confirmationPasswordInput = document.getElementById('confirmationPassword');
const emailInput = document.getElementById('email');
const eyeOpen = document.getElementById('eyeOpen');
const eyeClosed = document.getElementById('eyeClosed');
const incorrectInput = document.getElementById('incorrectInput');
const unconfirmedInput = document.getElementById('unconfirmedInput');

function worker(UserId, Name, Email, Password, UserType) { // hard-coded worker object
  this.UserId = UserId;
  this.Name = Name;
  this.Email = Email;
  this.Password = Password;
  this.UserType = UserType;
}

const hardcodedUsers = []; // hard coded roles
hardcodedUsers[0] = new worker("0039", "Barry Benson", "barryb@make-it-all.co.uk", "Password12!", "Employee"); 
hardcodedUsers[1] = new worker("0013", "Vanessa Bloome", "vannesab@make-it-all.co.uk", "OrangeYam4?", "Team Leader");
hardcodedUsers[2] = new worker("0005", "Adam Flayman", "adamf@make-it-all.co.uk", "Hon£yTr33", "Manager");

window.addEventListener('DOMContentLoaded', () => {
  eyeOpen.style.display = 'none'; // ensures open eye symbol doesn't display initially
  eyeClosed.style.display = 'block'; // closed eye symbol displays initially
  incorrectInput.style.display = 'none';
  if (window.location.pathname.endsWith('RegistrationPage.php')) { // if registration page is active, ensure default settings match
    unconfirmedInput.style.display = 'none';
    passwordInput.addEventListener("input", passwordValidation);
  }
});

togglePassword.addEventListener('click', () => {
  const isHidden = passwordInput.getAttribute('type') === 'password'; // boolean isHidden becomes 1 when password is hidden and 0 otherwise
  passwordInput.setAttribute('type', isHidden ? 'text' : 'password'); // toggles between visible and hidden text
  eyeOpen.style.display = isHidden ? 'block' : 'none'; // toggles between hidden and closed eyes
  eyeClosed.style.display = isHidden ? 'none' : 'block';
});

function passwordValidation() {
  const password = passwordInput.value;
  const validations = {
    character: password.length >= 8 && password.length <= 20, // checks password is correct length
    uppercase: /[A-Z]/.test(password), // checks password contains uppercase
    lowercase: /[a-z]/.test(password), // checks password contains lowercase
    number: /\d/.test(password), // checks password contains number
    special: /[`!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~]/.test(password), // checks password contains special character
    space: !password.includes(" ") // checks password contains no spaces
  };
  let allValid = true; // remains true if all password validations are true
  for (const [validation, isValid] of Object.entries(validations)) {
    const li = document.getElementById(`PW${validation}`); // links all Ids to li variable
    const symbol = li.querySelector(".pw-symbol"); // links current Id to symbol
    li.style.color = isValid ? "green" : "red"; // changes color based on validation
    symbol.innerHTML = isValid ? "&#10004;" : "&#10006;"; // changes symbol based on validation
    if (!isValid) allValid = false;
  }
  return allValid;
}

function loginVerification() {
  let email = emailInput.value; // copy email and password info when form is submitted
  let password = passwordInput.value;
  if (/^[A-Za-z0-9._%+-]+@make-it-all\.co\.uk$/i.test(email)) { // regex to confirm that the email format matches
    for (let i=0;i<hardcodedUsers.length;i++) { // confirms that the entered email and password matches one of the hard coded users
      if (email == hardcodedUsers[i].Email && password == hardcodedUsers[i].Password) {
        return true;
      }
    }
    incorrectInput.style.display = 'block'; // error message if login is incorrect
    return false;
  }
  else {
    incorrectInput.style.display = 'block';
    return false;
  }
}

function registrationVerification() {
  const email = emailInput.value;
  const password = passwordInput.value;
  const confirmPassword = confirmationPasswordInput.value;
  const isEmailValid = /^[A-Za-z0-9._%+-]+@make-it-all\.co\.uk$/i.test(email); // regex to ensure email ends in correct format
  const isPasswordConfirmed = password === confirmPassword; // ensures passwords match
  const isPasswordStrong = passwordValidation(); // ensures password is strong
  let isEmailUnique = true;
  for (let i=0; i<hardcodedUsers.length;i++) { // checks to see if the email is unique to this worker
    if (email.toLowerCase() === hardcodedUsers[i].Email.toLowerCase()) {
      isEmailUnique = false;
      break;
    }
  }
  incorrectInput.style.display = (isEmailValid && isEmailUnique) ? 'none' : 'block'; // displays email error message if incorrect format
  unconfirmedInput.style.display = isPasswordConfirmed ? 'none' : 'block'; // displays password error message if it doesn't match confirmation password
  return isEmailValid && isEmailUnique && isPasswordConfirmed && isPasswordStrong; // only register if all conditions are met
}