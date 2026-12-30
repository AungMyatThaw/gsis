{{-- Bulk Delete Form --}}
<form id="newsBulkDeleteForm" method="POST" action="{{ route('admin.news.bulk-destroy') }}" hidden>
    @csrf
    @method('DELETE')
</form>
