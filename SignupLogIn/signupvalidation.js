document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("signupForm");
  const nameInput = document.getElementById("name");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");
  const confirmPasswordInput = document.getElementById("confirmPassword");
  const errorMessage = document.getElementById("error_message");

  form.addEventListener("submit", (event) => {
    let errors = [];

    // Validate name
    if (nameInput.value.trim() === "") {
      errors.push("Name is required");
      highlightError(nameInput);
    } else {
      removeHighlight(nameInput);
    }

    // Validate email
    if (emailInput.value.trim() === "") {
      errors.push("Email is required");
      highlightError(emailInput);
    } else if (!isValidEmail(emailInput.value.trim())) {
      errors.push("Invalid email address");
      highlightError(emailInput);
    } else {
      removeHighlight(emailInput);
    }

    // Validate password
    if (passwordInput.value.trim() === "") {
      errors.push("Password is required");
      highlightError(passwordInput);
    } else if (passwordInput.value.trim().length < 8) {
      errors.push("Password must be at least 8 characters long");
      highlightError(passwordInput);
    } else {
      removeHighlight(passwordInput);
    }

    // Validate confirm password
    if (confirmPasswordInput.value.trim() === "") {
      errors.push("Confirm Password is required");
      highlightError(confirmPasswordInput);
    } else if (
      passwordInput.value.trim() !== confirmPasswordInput.value.trim()
    ) {
      errors.push("Passwords do not match");
      highlightError(confirmPasswordInput);
    } else {
      removeHighlight(confirmPasswordInput);
    }

    if (errors.length > 0) {
      event.preventDefault();
      errorMessage.innerText = errors.join(". ");
      errorMessage.style.color = "red";
    } else {
      errorMessage.innerText = "";
    }
  });

  function highlightError(input) {
    input.style.border = "1px solid red";
  }

  function removeHighlight(input) {
    input.style.border = "1px solid #ccc";
  }

  function isValidEmail(email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
  }
});
