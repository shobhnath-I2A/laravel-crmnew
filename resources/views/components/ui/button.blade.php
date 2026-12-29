@props([
    'type' => 'button',
    'color' => 'primary',
    'variant' => 'solid',
    'size' => 'md',
    'icon' => null,
    'rounded' => false,
    'block' => false,
    'animated' => false,
    'animateOnHover' => false,
])

<button type="{{ $type }}"
    {{ $attributes->class([
        'crm-btn',
        'crm-btn-' . $color,
        'crm-btn-outline' => $variant === 'outline' && !$animated,
        'crm-btn-' . $size => $size !== 'md',
        'crm-btn-rounded' => $rounded,
        'crm-btn-block' => $block,
        'crm-btn-animated' => $animated,
        'crm-btn-animate-hover' => $animated && $animateOnHover,
    ]) }}>

    @if($animated)
        <span class="crm-btn-content">
    @endif

    @if($icon)
        <i class="{{ $icon }}" aria-hidden="true"></i>
    @endif

    {{ $slot }}

    @if($animated)
        </span>
    @endif

</button>
