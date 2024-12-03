document.getElementById("saveSchedule").addEventListener("click", function () {
    const schedule = [];
    const successMessage = document.getElementById('successMessage');

    document.querySelectorAll("#schedule td[data-day]").forEach(function (cell) {
        const day = cell.getAttribute("data-day");
        const time = cell.getAttribute("data-time");
        const ageCategory = cell.textContent.trim();

        if (day && time && ageCategory !== "") {
            schedule.push({ day: day, time: time, age_category: ageCategory });
        }
    });

    fetch('/GPA-FrontEnd/app/controllers/schedulecontroller.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(schedule)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            successMessage.style.display = 'block';
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 3000);
        } else {
            console.error('Error saving schedule:', data);
        }
    })
    .catch(error => {
        console.error('Network error:', error);
    });
});
