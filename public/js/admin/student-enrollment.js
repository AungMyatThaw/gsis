// // Inline dropdowns in the student table.
// // Changing Academic Year or Class PATCHes the enrollment for that student.
// document.querySelectorAll('.enrollment-select').forEach(function (select) {
//     select.addEventListener('change', function () {
//         const row = this.closest('tr');
//         const url = this.dataset.route;
//         const yearSelect = row.querySelector('select[name="academic_year_id"]');
//         const classSelect = row.querySelector('select[name="class_id"]');

//         const formData = new FormData();
//         formData.append('_method', 'PATCH');
//         formData.append('academic_year_id', yearSelect.value);
//         formData.append('class_id', classSelect.value);

//         fetch(url, {
//             method: 'POST',
//             headers: {
//                 'X-Requested-With': 'XMLHttpRequest',
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
//             },
//             body: formData,
//         })
//         .then(function (response) {
//             return response.json();
//         })
//         .then(function (data) {
//             if (data.success) {
//                 select.classList.add('updated');
//                 setTimeout(function () { select.classList.remove('updated'); }, 600);
//             }
//         })
//         .catch(function () {
//             alert('Failed to update enrollment. Please try again.');
//         });
//     });
// });

// Toggle password visibility for table cells and form fields
document.querySelectorAll(".btn-toggle-pw").forEach(function (btn) {
    btn.addEventListener("click", function () {
        const icon = this.querySelector("i");

        // --- Form field toggle (inside .app-password-input) ---
        const wrapper = this.closest(".app-password-input");
        if (wrapper) {
            const input = wrapper.querySelector("input");
            const isPassword = input.type === "password";
            input.type = isPassword ? "text" : "password";
            icon.classList.toggle("ti-eye", isPassword);
            icon.classList.toggle("ti-eye-closed", !isPassword);
            return;
        }

        // --- Table cell toggle (uses data-password) ---
        const text = this.previousElementSibling;
        if (!text) return;

        const isHidden = text.textContent === "••••••••";
        text.classList.remove("is-expanded");

        if (isHidden) {
            text.textContent = this.dataset.password || "";
            icon.classList.replace("ti-eye-closed", "ti-eye");
        } else {
            text.textContent = "••••••••";
            icon.classList.replace("ti-eye", "ti-eye-closed");
        }
    });
});

// Filter enrollment class dropdown based on the student's current class.
// Academic years are not restricted — any existing year can be chosen.
// Class: keep placeholder + options with id greater than or equal to current
// (fixed grades are added in ascending order, so id order = grade order).
// function filterEnrollmentDropdowns(form) {
//     const currentClassInput = form.querySelector('[name="current_class_id"]');
//     const classSelect = form.querySelector('select[name="class_id"]');

//     if (!currentClassInput || !classSelect) {
//         return;
//     }

//     const currentClassId = parseInt(currentClassInput.value, 10) || 0;

//     Array.from(classSelect.options).forEach(function (option) {
//         if (option.value === "") {
//             return; // keep the placeholder
//         }
//         const id = parseInt(option.value, 10);
//         option.disabled = !(id >= currentClassId);
//     });
// }

// Map data-fill keys to display-only span IDs (spans have no `name` attr,
// so modal.js cannot fill them automatically).
const ygSpanMap = {
    student_name: "student-yg-name-display",
    current_year_name: "student-yg-current-year-display",
    current_class_name: "student-yg-current-class-display",
};

// Fill display-only spans from data-fill when the assign modal opens.
function fillYgDisplaySpans(form, values) {
    Object.keys(ygSpanMap).forEach(function (key) {
        const span = form.querySelector("#" + ygSpanMap[key]);
        if (span && values[key] !== undefined && values[key] !== null) {
            span.textContent = values[key] === "" ? "-" : values[key];
        }
    });
}

// Run filtering + span filling after modal.js has filled the form from data-fill.
document
    .querySelectorAll('[data-modal-open="student-year-grade-modal"]')
    .forEach(function (btn) {
        btn.addEventListener("click", function () {
            const dialog = document.getElementById(btn.dataset.modalOpen);
            const form = dialog.querySelector("form");
            if (!form || !btn.dataset.fill) {
                return;
            }

            const values = JSON.parse(btn.dataset.fill);
            fillYgDisplaySpans(form, values);
            // filterEnrollmentDropdowns(form);
        });
    });
