export function setupFormValidation() {
  const passwordInput = document.getElementById("password");
  const confirmPasswordInput = document.getElementById("confirmPassword");
  const usernameInput = document.getElementById("username");

  function createStatusSpan(input) {
    if (!input) return null;
    const span = document.createElement("span");
    input.parentNode.appendChild(span);
    return span;
  }

  const passwordStatus = createStatusSpan(passwordInput);
  const confirmStatus = createStatusSpan(confirmPasswordInput);
  const usernameStatus = createStatusSpan(usernameInput);

  function validatePseudo(username) {
    const regex = /^[a-zA-Z0-9À-ÿà-ÿçÇ_-]+$/;
    return regex.test(username);
  }

  function validatePassword(pwd) {
    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/;
    return regex.test(pwd);
  }

  function updateStatusIcon(isValid, element) {
    if (!element) return;
    element.textContent = isValid ? "✓" : "×";
    element.style.marginLeft = "10px";
    element.style.color = isValid ? "green" : "red";
    element.style.fontWeight = "bold";
    element.style.fontSize = "18px";
  }

  function updateStatusIconPseudo(isValid, element) {
    if (!element) return;
    element.textContent = isValid
      ? "✓ Nom d'utilisateur valide"
      : "× Nom d'utilisateur invalide, ne doit contenir que des lettres, des chiffres, des tirets - et underscore _.";
    element.style.marginLeft = "10px";
    element.style.color = isValid ? "green" : "red";
    element.style.fontWeight = "bold";
    element.style.fontSize = "18px";
  }

  if (passwordInput) {
    passwordInput.addEventListener("input", function () {
      const isValid = validatePassword(passwordInput.value);
      updateStatusIcon(isValid, passwordStatus);

      if (confirmPasswordInput && confirmPasswordInput.value !== "") {
        const isConfirmMatch =
          passwordInput.value === confirmPasswordInput.value;
        updateStatusIcon(isConfirmMatch, confirmStatus);
      }
    });
  }

  if (confirmPasswordInput) {
    confirmPasswordInput.addEventListener("input", function () {
      const isMatch =
        passwordInput && passwordInput.value === confirmPasswordInput.value;
      updateStatusIcon(isMatch, confirmStatus);
    });
  }

  if (usernameInput) {
    usernameInput.addEventListener("input", function () {
      const isValid = validatePseudo(usernameInput.value);
      updateStatusIconPseudo(isValid, usernameStatus);
    });
  }
}
