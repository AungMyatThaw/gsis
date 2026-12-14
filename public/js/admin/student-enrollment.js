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
            icon.classList.toggle("fa-eye", !isPassword);
            icon.classList.toggle("fa-eye-slash", isPassword);
            return;
        }

        // --- Table cell toggle (uses data-password) ---
        const text = this.previousElementSibling;
        if (!text) return;

        const isHidden = text.textContent === "••••••••";
        if (isHidden) {
            text.textContent = this.dataset.password || "";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            text.textContent = "••••••••";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    });
});
