@props([
    'title',
    'value',
    'icon' => 'bi-circle',
    'variant' => 'primary',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'info-box admin-info-box admin-info-box-'.$variant]) }}>
    <span class="info-box-icon">
        <i class="bi {{ $icon }}"></i>
    </span>
    <div class="info-box-content">
        <span class="info-box-text">{{ $title }}</span>
        <span class="info-box-number">{{ $value }}</span>
        @if($description)
            <span class="info-box-more">{{ $description }}</span>
        @endif
    </div>
</div>
