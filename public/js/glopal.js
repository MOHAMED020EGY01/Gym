addEventListener("DOMContentLoaded", function () {
    "use strict";
    //****** Language Switcher ******//

    const categorySelect = document.getElementById("categorySelect");
    window.categorySelect.addEventListener("change", function () {
        var selectedLanguage = categorySelect.value;
        var url = window.location.href;

        url = url.replace(/\/(en|ar)\//, "/" + selectedLanguage + "/");

        window.location.href = url;
    });



    //****** Dark Mode Switcher ******//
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
            localStorage.setItem("theme", "dark");
        } else if (idDarkMode === "moon") {
            darkMode.className = "fa-solid fa-sun fa-2xl";
            darkMode.id = "sun";
            html.setAttribute("data-bs-theme", "light");
            document.body.classList.remove("dark-mode");
            localStorage.setItem("theme", "light");
        }
    });



    //****** Alert Message notification  ******//
    const AlertApend = document?.getElementById("AlertApend");

    if (AlertApend) {
        const observer = new MutationObserver(() => {
            const toasts = AlertApend.getElementsByClassName("toast-message");
            Array.from(toasts).forEach((toast) => {
                setTimeout(() => {
                    toast.classList.add("hide");
                }, 3000);
            });
        });
        observer.observe(AlertApend, {
            childList: true,
            subtree: true,
        });
        window.AlertMessage = (message, color = "danger", icon) => {
            AlertApend.insertAdjacentHTML(
                "beforeend",
                `
                    <div id="toastAlertSuccess" class="toast-message bg-${color}">
                        <i class="fa ${icon} m-2"></i>${message}
                        <div class="toast-progress"></div>
                    </div>
                `
            );
        };
    }
});
