function confirmDeletion() {
  document.querySelector(".popup-container.delete").classList.add("active");
}

function cancelDeletion() {
  document.querySelector(".popup-container.delete").classList.remove("active");
}

function proceedDeletion() {
  window.location.href = "../settings/delete_acc.php";
}

// =======================
// DELETE USER
// =======================
let deleteUserId = null;

function confirmUserDeletion(id, event) {
  if (event) event.preventDefault(); // stop <a href="#"> from reloading page
  deleteUserId = id;
  document.querySelector(".popup-container.delete-user").classList.add("active");
}

function cancelUserDeletion() {
  document.querySelector(".popup-container.delete-user").classList.remove("active");
  deleteUserId = null;
}

// =======================
// UTIL: get tbody
// =======================
function getAdminTbody() {
  const inScroll = document.querySelector(".table-scroll table tbody");
  if (inScroll) return inScroll;
  return document.querySelector("#adminTable tbody");
}

// =======================
// SORT ADMIN TABLE (A → Z by Name)
// =======================
function sortAdminTable() {
  const tbody = getAdminTbody();
  if (!tbody) return;

  const rows = Array.from(tbody.querySelectorAll("tr:not(.no-data)"));
  if (rows.length <= 1) return;

  const collator = new Intl.Collator(undefined, { sensitivity: "base" });

  rows.sort((a, b) => {
    const aName = (a.cells[0]?.textContent || "").trim();
    const bName = (b.cells[0]?.textContent || "").trim();
    return collator.compare(aName, bName);
  });

  const frag = document.createDocumentFragment();
  rows.forEach(row => frag.appendChild(row));
  tbody.appendChild(frag);
}

// =======================
// SHOW NO DATA ROW
// =======================
function showNoDataRow(tbody) {
  let noDataRow = tbody.querySelector(".no-data");
  if (!noDataRow) {
    noDataRow = document.createElement("tr");
    noDataRow.className = "no-data";
    const td = document.createElement("td");
    td.colSpan = tbody.querySelector("tr")?.cells.length || 1;
    td.textContent = "No existing user";
    noDataRow.appendChild(td);
    tbody.appendChild(noDataRow);
  }
  noDataRow.style.display = "";
}

function hideNoDataRow(tbody) {
  const noDataRow = tbody.querySelector(".no-data");
  if (noDataRow) noDataRow.style.display = "none";
}

// =======================
// SEARCH ADMIN TABLE
// =======================
function filterAdminTable(query) {
  const tbody = getAdminTbody();
  if (!tbody) return;

  const rows = Array.from(tbody.querySelectorAll("tr:not(.no-data)"));
  query = query.toLowerCase();

  let visibleCount = 0;
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    if (text.includes(query)) {
      row.style.display = "";
      visibleCount++;
    } else {
      row.style.display = "none";
    }
  });

  if (visibleCount === 0) {
    showNoDataRow(tbody);
  } else {
    hideNoDataRow(tbody);
  }
}

// =======================
// INIT
// =======================
document.addEventListener("DOMContentLoaded", () => {
  const tbody = getAdminTbody();

  // Wire delete user confirm button safely
  const confirmBtn = document.getElementById("confirmDeleteUser");
  if (confirmBtn) {
    confirmBtn.addEventListener("click", () => {
      if (deleteUserId) {
        window.location.href = "../settings/delete_user.php?id=" + deleteUserId;
      }
    });
  }

  // Wire search input
  const searchInput = document.getElementById("searchInput");
  if (searchInput) {
    searchInput.addEventListener("keyup", e => {
      filterAdminTable(e.target.value);
    });
  }

  // Initial sort
  sortAdminTable();

  // === Initial check for empty table ===
  const rows = Array.from(tbody.querySelectorAll("tr:not(.no-data)"));
  if (rows.length === 0) {
    showNoDataRow(tbody);
  }
});
