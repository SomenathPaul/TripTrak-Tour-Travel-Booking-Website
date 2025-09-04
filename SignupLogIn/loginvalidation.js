document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");

  // Form submission event
  form.addEventListener("submit", (event) => {
    let errors = [];

    // Validate email
    if (emailInput.value.trim() === "") {
      errors.push("Email is required");
      highlightError(emailInput);
    } else if (!isValidEmail(emailInput.value.trim())) {
      errors.push("Invalid email format");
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

    // Show error message and prevent submission if there are errors
    if (errors.length > 0) {
      event.preventDefault();
      displayErrorMessage(errors.join(". "));
    } else {
      clearErrorMessage();
    }
  });

  // Helper functions
  function highlightError(input) {
    input.style.border = "1px solid red";
  }

  function removeHighlight(input) {
    input.style.border = "1px solid #ccc";
  }

  function displayErrorMessage(message) {
    let errorElement = document.querySelector(
      '.form-container p[style="color:red;"]'
    );
    if (!errorElement) {
      errorElement = document.createElement("p");
      errorElement.style.color = "red";
      form.parentElement.insertBefore(errorElement, form);
    }
    errorElement.textContent = message;
  }

  function clearErrorMessage() {
    const errorElement = document.querySelector(
      '.form-container p[style="color:red;"]'
    );
    if (errorElement) {
      errorElement.remove();
    }
  }

  function isValidEmail(email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
  }
});
