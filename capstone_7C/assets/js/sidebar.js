const body = document.querySelector("body"),
      sidebar = document.querySelector(".sidebar"),
      closedToggle = document.querySelector(".menu-toggle.menu-closed"),
      openToggle = document.querySelector(".menu-toggle.menu-open"),
      overlay = document.querySelector(".overlay");

// ✅ Get current normalized path
const currentPath = window.location.pathname.replace(/\/$/, "");

// ✅ Highlight active sidebar link
document.querySelectorAll(".sidebar li a").forEach(link => {
  const linkPath = link.pathname.replace(/\/$/, "");

  // Dashboard (works when on /pages/dashboard.php)
  if (linkPath.endsWith("dashboard.php") && currentPath.endsWith("dashboard.php")) {
    link.classList.add("active");
  }

  // Settings → mark active for ANY file inside /settings/
  else if (
    linkPath.endsWith("settings.php") &&
    currentPath.includes("/pages/settings/")
  ) {
    link.classList.add("active");
  }

  // Normal exact match
  else if (currentPath === linkPath) {
    link.classList.add("active");
  }
});

// ✅ Handle both toggles
function toggleSidebar() {
  const isActive = sidebar.classList.toggle("active");
  overlay.classList.toggle("active");
  body.classList.toggle("sidebar-active", isActive);
}

closedToggle.addEventListener("click", toggleSidebar);
openToggle.addEventListener("click", toggleSidebar);

overlay.addEventListener("click", () => {
  sidebar.classList.remove("active");
  overlay.classList.remove("active");
  body.classList.remove("sidebar-active");
});
