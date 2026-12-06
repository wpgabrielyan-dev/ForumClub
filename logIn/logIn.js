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
