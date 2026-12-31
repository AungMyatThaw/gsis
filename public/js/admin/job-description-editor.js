// Rich-text (WYSIWYG) job description editor using Quill 2.
document.addEventListener("DOMContentLoaded", function () {
    document
        .querySelectorAll("[data-description-editor]")
        .forEach(function (container) {
            const editorEl = container.querySelector("[data-quill-editor]");
            const hiddenInput = container.querySelector(
                "[data-description-input]",
            );

            if (
                !editorEl ||
                !hiddenInput ||
                typeof window.Quill !== "function"
            ) {
                return;
            }

            const quill = new window.Quill(editorEl, {
                theme: "snow",
                placeholder: "Write the job description here...",
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ["bold", "italic", "underline", "strike"],
                        [{ list: "ordered" }, { list: "bullet" }],
                        ["blockquote", "link"],
                        ["clean"],
                    ],
                },
            });

            function setEditorHtml(html) {
                if (!html || html.trim() === "") {
                    quill.setContents([], "silent");
                    return;
                }

                const delta = quill.clipboard.convert({ html: html });
                quill.setContents(delta, "silent");
            }

            function syncHiddenInput(shouldNotify) {
                if (quill.getText().trim() === "") {
                    hiddenInput.value = "";
                } else {
                    hiddenInput.value = quill.getSemanticHTML();
                }

                if (shouldNotify) {
                    hiddenInput.dispatchEvent(
                        new Event("input", { bubbles: true }),
                    );
                }
            }

            // Fill editor from old input or existing value.
            setEditorHtml(hiddenInput.value);
            syncHiddenInput();

            quill.on("text-change", function () {
                syncHiddenInput(true);
            });

            // modal.js notifies us when the Edit modal fills the hidden input.
            hiddenInput.addEventListener("description:fill", function () {
                setEditorHtml(hiddenInput.value);
                syncHiddenInput();
            });

            const form = container.closest("form");
            if (form) {
                form.addEventListener("submit", syncHiddenInput);
            }
        });
});
