document.getElementById("saveSchedule").addEventListener("click", function () {
    const schedule = [];

    document.querySelectorAll("#schedule td").forEach(function (cell) {
        const day = cell.getAttribute("data-day");
        const time = cell.getAttribute("data-time");
        const ageCategory = cell.textContent.trim();

        if (ageCategory !== "") {
            schedule.push({ day: day, time: time, age_category: ageCategory });
        }
    });

    // Send the data to the server via AJAX
    fetch('../../../../app/controllers/schedulecontroller.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(schedule)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Schedule saved successfully');
        } else {
            alert('Error saving schedule');
        }
    });
});
