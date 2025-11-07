addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("search-form");
    const resetButton = document.querySelectorAll('button[type="reset"]');
    const filterButton = document.getElementById("filter");
    
    // Filter Function Toggle
    filterButton.addEventListener("click", function () {
        toggleSearch()
    });

    //Reset Function
    resetButton.forEach((button) => {
        button.addEventListener("click", function () {
            location.href = location.href.split("?")[0];
        });
    });

    //Toggle Search Function Show & Hide
    function toggleSearch() {
        form.classList.toggle("show");
        form.classList.toggle("search-tool-hide");
    }
});
