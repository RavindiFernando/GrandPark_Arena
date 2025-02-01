document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("coach-search");
    const checkboxes = document.querySelectorAll("input[name='speciality-filter']");
    const clearFiltersButton = document.getElementById("clear-filters");
    const cards = document.querySelectorAll(".card");

    // Function to filter coaches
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

            // Speciality filtering (if at least one checkbox is checked, match at least one)
            const specialtyMatch = selectedSpecialties.length === 0 || 
                selectedSpecialties.some(spec => coachSpecialties.includes(spec));

            // Show or hide based on filters
            card.style.display = nameMatch && specialtyMatch ? "block" : "none";
        });
    }

    // Event listeners
    searchInput.addEventListener("input", filterCoaches);
    checkboxes.forEach(checkbox => checkbox.addEventListener("change", filterCoaches));
    clearFiltersButton.addEventListener("click", function () {
        searchInput.value = "";
        checkboxes.forEach(checkbox => checkbox.checked = false);
        filterCoaches();
    });

    // Run filter function initially in case some checkboxes are checked
    filterCoaches();
});
