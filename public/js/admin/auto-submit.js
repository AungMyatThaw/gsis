document
    .querySelectorAll("select[data-auto-submit]")
    .forEach(function (select) {
        select.addEventListener("change", function () {
            select.form.submit();
        });
    });
