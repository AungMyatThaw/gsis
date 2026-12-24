// Word-style formatting buttons for the job description textarea.
// The textarea still stores Markdown, so JobVacancy::descriptionHtml()
// keeps rendering it safely into HTML on the public and admin detail pages.
document.querySelectorAll("[data-description-editor]").forEach(function (editor) {
    const textarea = editor.querySelector("textarea");
    const toolbar = editor.querySelector("[data-description-toolbar]");

    if (!textarea || !toolbar) {
        return;
    }

    function notifyChange() {
        textarea.dispatchEvent(new Event("input", { bubbles: true }));
    }

    function focusSelection(start, end) {
        textarea.focus();
        textarea.setSelectionRange(start, end);
    }

    function toggleInline(marker, size) {
        const value = textarea.value;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;

        let left = 0;
        while (start - left - 1 >= 0 && value[start - left - 1] === marker) {
            left++;
        }

        let right = 0;
        while (end + right < value.length && value[end + right] === marker) {
            right++;
        }

        const isActive =
            marker === "*"
                ? left % 2 === 1 && right % 2 === 1
                : left >= size && right >= size;

        if (isActive) {
            textarea.value =
                value.slice(0, start - size) +
                value.slice(start, end) +
                value.slice(end + size);
            focusSelection(start - size, end - size);
        } else {
            const prefix = marker.repeat(size);
            textarea.value =
                value.slice(0, start) +
                prefix +
                value.slice(start, end) +
                prefix +
                value.slice(end);
            focusSelection(start + size, end + size);
        }

        notifyChange();
    }

    function toggleList(type) {
        const value = textarea.value;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;

        const lineStart = value.lastIndexOf("\n", start - 1) + 1;
        let lineEnd = value.indexOf("\n", end);

        if (lineEnd === -1) {
            lineEnd = value.length;
        }

        if (lineEnd > end && end > start && value[end - 1] === "\n") {
            lineEnd = end - 1;
        }

        const lines = value.slice(lineStart, lineEnd).split("\n");
        const bulletPattern = /^\s*- /;
        const orderedPattern = /^\s*\d+\. /;
        const activePattern =
            type === "bullet-list" ? bulletPattern : orderedPattern;
        const filledLines = lines.filter(function (line) {
            return line.trim() !== "";
        });
        const isActive =
            filledLines.length > 0 &&
            filledLines.every(function (line) {
                return activePattern.test(line);
            });

        let number = 1;
        const updated = lines.map(function (line) {
            if (line.trim() === "") {
                return line;
            }

            const content = line.replace(/^\s*(?:- |\d+\. )/, "");

            if (isActive) {
                return content;
            }

            if (type === "bullet-list") {
                return "- " + content;
            }

            return number++ + ". " + content;
        });

        const replacement = updated.join("\n");
        textarea.value =
            value.slice(0, lineStart) + replacement + value.slice(lineEnd);

        const newEnd = lineStart + replacement.length;
        if (start === end) {
            focusSelection(newEnd, newEnd);
        } else {
            focusSelection(lineStart, newEnd);
        }

        notifyChange();
    }

    function insertLink() {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        let text = textarea.value.slice(start, end).trim();

        if (text === "") {
            const enteredText = window.prompt("Link text:", "");
            if (enteredText === null || enteredText.trim() === "") {
                return;
            }
            text = enteredText.trim();
        }

        const enteredUrl = window.prompt("Link URL:", "https://");
        if (enteredUrl === null || enteredUrl.trim() === "") {
            return;
        }

        let url = enteredUrl.trim();
        if (url === "https://" || url === "http://") {
            return;
        }

        if (!/^[a-z][a-z0-9+.-]*:/i.test(url)) {
            url = "https://" + url;
        }

        const link = "[" + text + "](" + url + ")";
        const value = textarea.value;
        textarea.value = value.slice(0, start) + link + value.slice(end);
        focusSelection(start, start + link.length);
        notifyChange();
    }

    // Keep the textarea focused and its selection intact while clicking buttons.
    toolbar.addEventListener("mousedown", function (event) {
        if (event.target.closest("button")) {
            event.preventDefault();
        }
    });

    toolbar.addEventListener("click", function (event) {
        const button = event.target.closest("[data-format]");
        if (!button) {
            return;
        }

        switch (button.dataset.format) {
            case "bold":
                toggleInline("*", 2);
                break;
            case "italic":
                toggleInline("*", 1);
                break;
            case "bullet-list":
                toggleList("bullet-list");
                break;
            case "ordered-list":
                toggleList("ordered-list");
                break;
            case "link":
                insertLink();
                break;
        }
    });

    textarea.addEventListener("keydown", function (event) {
        if (!(event.ctrlKey || event.metaKey) || event.altKey) {
            return;
        }

        const key = event.key.toLowerCase();

        if (key === "b") {
            event.preventDefault();
            toggleInline("*", 2);
        } else if (key === "i") {
            event.preventDefault();
            toggleInline("*", 1);
        }
    });
});
