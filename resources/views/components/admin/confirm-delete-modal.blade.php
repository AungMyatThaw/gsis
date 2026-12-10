@props(['id', 'title' => 'Delete'])

<x-admin.form-modal :id="$id" :title="$title" method="DELETE" submit="Delete" :danger="true">
    <p class="app-modal-text">
        Are you sure you want to delete "<strong data-modal-text></strong>"?
        This cannot be undone.
    </p>
</x-admin.form-modal>
