document
    .querySelectorAll("select[data-auto-submit]")
    .forEach(function (select) {
        select.addEventListener("change", function () {
            if (typeof window.showPageLoader === "function") {
                window.showPageLoader();
            }
            select.form.submit();
        });
    });
