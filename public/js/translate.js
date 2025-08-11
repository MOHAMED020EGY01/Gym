function changeLanguage(select) {
    var selectedLanguage = select.value;
    var url = window.location.href;

    url = url.replace(/\/(en|ar)\//, '/' + selectedLanguage + '/');

    window.location.href = url;
}