        <div class="calendar-confirm-modal" id="calendarDeleteConfirmModal" aria-hidden="true">
            <div class="calendar-confirm-overlay" data-calendar-confirm-close="1"></div>
            <div class="calendar-confirm-dialog gsis-card-shadow" role="dialog" aria-modal="true" aria-labelledby="calendarDeleteConfirmTitle">
                <div>
                    <h2 id="calendarDeleteConfirmTitle" class="calendar-confirm-title">Delete Selected Calendars</h2>
                    <p id="calendarDeleteConfirmText" class="calendar-confirm-text">This cannot be undone.</p>
                </div>
                <div class="calendar-confirm-actions">
                    <button type="button" class="calendar-btn calendar-btn-cancel" id="calendarDeleteCancelBtn">Cancel</button>
                    <button type="button" class="calendar-btn calendar-btn-danger" id="calendarDeleteConfirmBtn">Delete</button>
                </div>
            </div>
        </div>

        <x-loading-modal
            id="calendarUploadLoadingModal"
            title="Uploading Calendar"
            text="Please wait while the calendar is being uploaded and processed."
        />
