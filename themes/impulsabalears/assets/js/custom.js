$(document).ready(function() {
    const code = new URL(location.href).searchParams.get('reset');
    const modal = $('.c-modal[data-toggle-class-item="password"]');
    const form = $('.c-modal[data-toggle-class-item="password"] form');
    if (code) {
        modal.addClass('is-active');
        form.submit(function (e) {
            e.preventDefault();
            let uri = new URL(location.href).toString();
            if (uri.indexOf("?") > 0) {
                var clean_uri = uri.substring(0, uri.indexOf("?"));
                window.history.replaceState({}, document.title, clean_uri);
            }
            setTimeout(function(){ // Delay for Chrome
                window.location.href = clean_uri;
            }, 3000);
        })
    }
});
