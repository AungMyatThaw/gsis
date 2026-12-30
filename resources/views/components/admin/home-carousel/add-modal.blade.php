@props(['photos' => collect()])

<x-admin.form-modal id="carousel-add-modal" title="Add Carousel Photo" :action="route('admin.home-carousel.store')" :files="true"
    :open="$errors->hasBag('add_carousel')">
    <x-admin.home-carousel.fields prefix="add" bag="add_carousel" :photos="$photos" />
</x-admin.form-modal>
