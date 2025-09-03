document.addEventListener("DOMContentLoaded", () => {
  // Form validation
  const validateForm = (formElement) => {
    const email = formElement.querySelector('input[type="email"]');
    const password = formElement.querySelector('input[type="password"]');
    const name = formElement.querySelector('input[name="name"]');
    const confirmPassword = formElement.querySelector(
      'input[name="confirm_password"]'
    );

    let isValid = true;
    const errors = [];

    // Email validation
    if (email && !email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
      errors.push("Please enter a valid email address");
      email.classList.add("error");
      isValid = false;
    }

    // Password validation (at least 8 characters, 1 uppercase, 1 lowercase, 1 number)
    if (password && password.value.length < 8) {
      errors.push("Password must be at least 8 characters long");
      password.classList.add("error");
      isValid = false;
    }

    // Name validation (only for register form)
    if (name && name.value.trim().length < 2) {
      errors.push("Please enter your full name");
      name.classList.add("error");
      isValid = false;
    }

    // Confirm password validation (only for register form)
    if (confirmPassword && confirmPassword.value !== password.value) {
      errors.push("Passwords do not match");
      confirmPassword.classList.add("error");
      isValid = false;
    }

    // Display errors if any
    const errorContainer =
      formElement.querySelector(".alert-error") ||
      document.createElement("div");
    if (!isValid) {
      errorContainer.className = "alert alert-error";
      errorContainer.innerHTML = `
                <i class="fas fa-exclamation-circle"></i>
                <span>${errors.join("<br>")}</span>
            `;
      if (!formElement.querySelector(".alert-error")) {
        formElement.insertBefore(errorContainer, formElement.firstChild);
      }
    } else if (formElement.querySelector(".alert-error")) {
      formElement.querySelector(".alert-error").remove();
    }

    return isValid;
  };

  // Add form validation to both forms
  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", (e) => {
      if (!validateForm(form)) {
        e.preventDefault();
      }
    });

    // Clear error styling on input
    form.querySelectorAll("input").forEach((input) => {
      input.addEventListener("input", () => {
        input.classList.remove("error");
      });
    });
  });
});
