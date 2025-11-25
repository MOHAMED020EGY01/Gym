addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("search-form");
    const resetButton = document.querySelectorAll('button[type="reset"]');
    const filterButton = document.getElementById("filter");

    checkInitialInputs()
    // Filter Function Toggle
    filterButton.addEventListener("click", function () {
        toggleSearch();
    });

    //Reset Function
    resetButton.forEach((button) => {
        button.addEventListener("click", function () {
            location.href = location.href.split("?")[0];
        });
    });


    function checkInitialInputs() {
        const inputs = form.querySelectorAll("input");

        let hasAnyValue = false;

        inputs.forEach((field) => {

            console.log(`%cForm Search input`,"color: white ;background-color: #0d6e ; padding: 5px; border-radius: 5px" );
            console.log(field);
            if (field.value.trim() !== "") {
                hasAnyValue = true;
            }
        });

        if (hasAnyValue) {
            form.classList.add("show");
            form.classList.remove("search-tool-hide");
        }
    }
    //Toggle Search Function Show & Hide
    function toggleSearch() {
        form.classList.toggle("show");
        form.classList.toggle("search-tool-hide");
    }
});
