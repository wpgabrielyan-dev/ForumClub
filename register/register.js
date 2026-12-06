const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const eyeIcon = document.getElementById("eyeIcon");

togglePassword.addEventListener("click", function () {
  if (password.type === "password") {
    password.type = "text";
    eyeIcon.src = "./image/eye-closed.svg";
    eyeIcon.alt = "Hide password";
  } else {
    password.type = "password";
    eyeIcon.src = "./image/eye.svg";
    eyeIcon.alt = "Show password";
  }
});
const registerForm = document.getElementById("registerForm");

registerForm.addEventListener("submit", function (event) {
  const passwordLength = password.value.length;

  if (passwordLength < 8 || passwordLength > 72) {
    event.preventDefault();

    alert("Password must be between 8 and 72 characters long.");

    password.focus();
  }
});
