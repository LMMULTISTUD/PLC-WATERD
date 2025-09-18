document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('filter_date');
    const bottlesCount = document.getElementById('bottles-count');
    const gallonsCount = document.getElementById('gallons-count');
    const earnings = document.getElementById('earnings');
    const peakDay = document.getElementById('peakday');

    function fetchData(date) {
        fetch(`../includes/fetch_weekly_totals.php?filter_date=${date}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) return;
                bottlesCount.textContent = data.total_bottles;
                gallonsCount.textContent = data.total_gallons;
                earnings.textContent = `₱${data.total_earnings}`;
                peakDay.textContent = data.peak_day;
            });
    }

    function loadRecords(date) {
        $.ajax({
            url: '../includes/fetch_records.php',
            method: 'GET',
            data: { filter_date: date },
            success: function (data) {
                $('#records-body').html(data);
            }
        });
    }

    if (dateInput) {
        fetchData(dateInput.value);
        loadRecords(dateInput.value);
        dateInput.addEventListener('change', () => {
            fetchData(dateInput.value);
            loadRecords(dateInput.value);
        });
    }

    // ===== Custom Confirmation Popup =====
    const form = document.getElementById("yearlyForm");
    const deleteBtn = document.getElementById("deleteBtn");
    const downloadBtn = document.getElementById("downloadBtn");

    const popup = document.getElementById("confirmPopup");
    const popupMessage = document.getElementById("popupMessage");
    const confirmYes = document.getElementById("confirmYes");
    const confirmNo = document.getElementById("confirmNo");

    let actionType = null;

    function showPopup(message, type) {
        popupMessage.textContent = message;
        popup.classList.add("active");
        actionType = type;
    }

    if (deleteBtn) {
        deleteBtn.addEventListener("click", (e) => {
            e.preventDefault();
            showPopup("Are you sure you want to delete all records for this year?", "delete"); // ✅ add type
        });
    }

    if (downloadBtn) {
        downloadBtn.addEventListener("click", (e) => {
            e.preventDefault();
            showPopup("Do you want to download all records for this year?", "download");
        });
    }

    confirmYes.addEventListener("click", () => {
        popup.classList.remove("active");

        if (actionType === "delete") {
            // Add hidden input so PHP sees delete_by_year
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "delete_by_year";
            input.value = "1";
            form.appendChild(input);
        } else if (actionType === "download") {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "download_year";
            input.value = "1";
            form.appendChild(input);
        }

        form.submit(); // ✅ submit directly
    });

    confirmNo.addEventListener("click", () => {
        popup.classList.remove("active");
        actionType = null;
    });
});
