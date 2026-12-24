<x-admin.form-modal id="carousel-edit-modal" title="Edit Carousel Photo" method="PUT" submit="Save Changes"
    :files="true" :action="old('photo_id') ? route('admin.home-carousel.update', old('photo_id')) : ''" :open="$errors->hasBag('edit_carousel')">
    <input type="hidden" name="photo_id" value="{{ old('photo_id') }}">
    <x-admin.home-carousel.fields prefix="edit" bag="edit_carousel" />
</x-admin.form-modal>
