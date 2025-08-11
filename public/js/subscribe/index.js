
window.addEventListener("resize", filterResponsiveTable);
// Filter Responsive Table Function
function filterResponsiveTable() {
    const rightFilter = document.getElementById("right-filter");
    if (window.innerWidth < 768) {
        rightFilter.classList.add("justify-content-between");
        rightFilter.classList.remove("justify-content-end");
    } else {
        rightFilter.classList.remove("justify-content-between");
        rightFilter.classList.add("justify-content-end");
    }
}


// Edit subscriber js

document.getElementById('editSubscriberModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const subscriberId = button.getAttribute('data-id');
    const subscriberName = button.getAttribute('data-name');
    const subscriberPhone = button.getAttribute('data-phone');
    const subscriberGender = button.getAttribute('data-gender');

    const modal = this;
    
    modal.querySelector('#subscriberName').value = subscriberName;
    modal.querySelector('#subscriberPhone').value = subscriberPhone;
    modal.querySelector('#subscriberGender').value = subscriberGender;

    const formEdit = modal.querySelector('form');
    const actionTemplate = formEdit.getAttribute('data-action-template');
    const newAction = actionTemplate.replace('subscriber_id', subscriberId);
    formEdit.setAttribute('action', newAction);
});