document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("coach-search");
    const checkboxes = document.querySelectorAll("input[name='speciality-filter']");
    const clearFiltersButton = document.getElementById("clear-filters");
    const cards = document.querySelectorAll(".card");

    function filterCoaches() {
        const searchValue = searchInput.value.trim().toLowerCase();
        const selectedSpecialties = Array.from(checkboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value.toLowerCase());

        cards.forEach(card => {
            const coachName = card.dataset.name.toLowerCase();
            const coachSpecialties = card.dataset.specialty.toLowerCase().split(", ");  // Convert to array

            // Name filtering
            const nameMatch = coachName.includes(searchValue);

            const specialtyMatch = selectedSpecialties.length === 0 || 
                selectedSpecialties.some(spec => coachSpecialties.includes(spec));

            card.style.display = nameMatch && specialtyMatch ? "block" : "none";
        });
    }

    searchInput.addEventListener("input", filterCoaches);
    checkboxes.forEach(checkbox => checkbox.addEventListener("change", filterCoaches));
    clearFiltersButton.addEventListener("click", function () {
        searchInput.value = "";
        checkboxes.forEach(checkbox => checkbox.checked = false);
        filterCoaches();
    });

    filterCoaches();
});
