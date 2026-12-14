<div class="eventimgclass" data-package-day-item-id="{{ $item->id }}"
    data-day-item-image-url="{{ $item->image ? '/storage/' . ltrim($item->image, '/') : asset('assets/images/dummy-image.png') }}"
    style="position:relative;">
    <img id="day-item-image-{{ $item->id }}"
        src="{{ $item->image ? '/storage/' . ltrim($item->image, '/') : asset('assets/images/dummy-image.png') }}"
        alt="{{ $item->name ?? 'Itinerary item' }}">
    @if (auth()->user()->canEdit('Itinerary'))
        <button type="button" aria-label="Choose image for {{ $item->name ?? 'itinerary item' }}"
            onclick="openMediaLibrary({{ $item->id }})"
            style="position:absolute;right:4px;bottom:4px;width:24px;height:24px;border:0;border-radius:50%;background:#000;color:#fff;cursor:pointer;">
            <i class="fa fa-pencil" aria-hidden="true"></i>
        </button>
    @endif
</div>
