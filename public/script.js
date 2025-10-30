// ====== Main JS for Rent Collection System ======

// Auto-hide flash messages after 3 seconds
document.addEventListener("DOMContentLoaded", () => {
  const flash = document.querySelector(".alert");
  if (flash) {
    setTimeout(() => flash.remove(), 3000);
  }
});

// Confirm delete action (if you add delete buttons later)
function confirmDelete(message = "Are you sure you want to delete this item?") {
  return confirm(message);
}

// Example: highlight active navbar link
const currentPage = window.location.pathname.split("/").pop();
document.querySelectorAll(".navbar-nav .nav-link").forEach(link => {
  if (link.getAttribute("href") === currentPage) {
    link.classList.add("active");
  }
});
