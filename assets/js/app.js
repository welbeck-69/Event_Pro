const searchInput = document.querySelector(".search-input");

function togglePassword(button) {
  const field = button.closest(".password-field");
  const input = field ? field.querySelector("input") : null;

  if (!input) {
    return;
  }

  const isHidden = input.getAttribute("type") === "password";
  input.setAttribute("type", isHidden ? "text" : "password");
  button.classList.toggle("is-visible", isHidden);
  button.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
}

if (searchInput) {
  searchInput.addEventListener("input", function () {
    const query = this.value.toLowerCase();
    document.querySelectorAll("tbody tr").forEach(function (row) {
      row.style.display = row.innerText.toLowerCase().includes(query) ? "" : "none";
    });
  });
}

document.addEventListener("click", function (event) {
  const button = event.target.closest(".password-toggle");

  if (!button) {
    return;
  }

  const field = button.closest(".password-field");
  const input = field ? field.querySelector("input") : null;

  if (!input) {
    return;
  }

  const isHidden = input.getAttribute("type") === "password";
  input.setAttribute("type", isHidden ? "text" : "password");
  button.classList.toggle("is-visible", isHidden);
  button.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");

});
