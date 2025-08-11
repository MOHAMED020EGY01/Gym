
//EDIT MODEL
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editStandardSubscriptionModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const lessons = button.getAttribute('data-lessons');
        const duration = button.getAttribute('data-duration');
        const durationUnit = button.getAttribute('data-duration_unit');
        const price = button.getAttribute('data-price');
        const route = button.getAttribute('data-route');

        console.log(route);


        document.getElementById('edit-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-lessons').value = lessons;
        document.getElementById('edit-duration').value = duration;
        document.getElementById('edit-duration-unit').value = durationUnit;
        document.getElementById('edit-price').value = price;

        const form = document.getElementById('editStandardSubscriptionForm');
        form.action = route;
    });
});


// update Duration Values

function updateDurationValues() {
    let unit = document.getElementById("standardSubscriptionDuration_unit").value;
    let valueSelect = document.getElementById("standardSubscriptionDuration");

    valueSelect.innerHTML = "";

    let maxValues = {
        day: 45,
        week: 52,
        month: 24,
        year: 5
    };

    let count = maxValues[unit] || 0;

    for (let i = 1; i <= count; i++) {
        let option = document.createElement("option");
        option.value = i;
        option.textContent = i;
        valueSelect.appendChild(option);
    }
}

document.addEventListener("DOMContentLoaded", updateDurationValues);