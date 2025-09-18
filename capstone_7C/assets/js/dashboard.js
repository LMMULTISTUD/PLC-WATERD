$(document).ready(function () {
  let selectedUserId = null;
  let selectedAction = null;

  // ===============================
  // ✅ Approve / Decline User Logic
  // ===============================
  $(".approve-btn, .decline-btn").click(function () {
    const card = $(this).closest(".request-card");
    selectedUserId = card.data("id");
    selectedAction = $(this).hasClass("approve-btn") ? "approve" : "decline";

    const message =
      selectedAction === "approve"
        ? "Are you sure you want to approve this user?"
        : "Are you sure you want to decline this user?";

    $("#confirmPopup p").text(message);
    $("#confirmPopup").addClass("active");
  });

  // ✅ Confirm Yes
  $("#confirmYes").click(function () {
    if (!selectedUserId || !selectedAction) return;

    $.post(
      "../includes/handle_approval.php",
      { id: selectedUserId, action: selectedAction },
      function () {
        $("#confirmPopup").removeClass("active");
        $(`.request-card[data-id="${selectedUserId}"]`).fadeOut();
      }
    ).fail(function () {
      $("#confirmPopup").removeClass("active");
    });
  });

  // ❌ Confirm No
  $("#confirmNo").click(function () {
    $("#confirmPopup").removeClass("active");
    selectedUserId = null;
    selectedAction = null;
  });

  // ===============================
  // 🔔 Clear All Notifications
  // ===============================
  $("#clearNotifications").on("click", function () {
    $("#clearNotifPopup").addClass("active"); // ✅ Show styled popup
  });

  // ✅ Confirm Clear
  $("#clearNotifYes").click(function () {
    $.ajax({
      url: "../includes/clear_notif.php",
      type: "POST",
      dataType: "json",
      success: function (res) {
        if (res.status === "success") {
          $("#notification-list").html("<p>No notifications.</p>");
        } else {
          alert("Error: " + res.message);
        }
        $("#clearNotifPopup").removeClass("active");
      },
      error: function (xhr) {
        alert("Something went wrong.\n" + xhr.responseText);
        $("#clearNotifPopup").removeClass("active");
      }
    });
  });

  // ❌ Cancel Clear
  $("#clearNotifNo").click(function () {
    $("#clearNotifPopup").removeClass("active");
  });
});
