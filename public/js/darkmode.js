document.addEventListener("DOMContentLoaded", function () {
    const toggleDarkMode = document.getElementById("toggleDarkMode");
    const html = document.documentElement;
    const darkMode = toggleDarkMode.children[0];

    const savedTheme = localStorage.getItem("theme");
    if (savedTheme === "dark") {
        html.setAttribute("data-bs-theme", "dark");
        darkMode.className = "fa-solid fa-moon fa-2xl";
        darkMode.id = "moon";
        document.body.classList.add("dark-mode");
    } else {
        html.setAttribute("data-bs-theme", "light");
        darkMode.className = "fa-solid fa-sun fa-2xl";
        darkMode.id = "sun";
        document.body.classList.remove("dark-mode");
    }


    toggleDarkMode.addEventListener("click", function () {
        const idDarkMode = darkMode.id;

        if (idDarkMode === "sun") {
            darkMode.className = "fa-solid fa-moon fa-2xl";
            darkMode.id = "moon";
            html.setAttribute("data-bs-theme", "dark");
            document.body.classList.add("dark-mode");
            localStorage.setItem("theme", "dark"); // حفظ
        } else if (idDarkMode === "moon") {
            darkMode.className = "fa-solid fa-sun fa-2xl";
            darkMode.id = "sun";
            html.setAttribute("data-bs-theme", "light");
            document.body.classList.remove("dark-mode");
            localStorage.setItem("theme", "light"); // حفظ
        }
    });
});
