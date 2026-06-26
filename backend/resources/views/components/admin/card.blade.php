@props([
    'title' => null,
    'icon' => null,
    'variant' => 'primary',
    'class' => '',
    'bodyClass' => '',
    'titleAttributes' => [],
])

@php
    $titleBag = new \Illuminate\View\ComponentAttributeBag($titleAttributes);
@endphp

<div {{ $attributes->merge(['class' => trim('card admin-card premium-card '.$class)]) }}>
    @if($title || isset($tools))
        <div class="card-header chart-card-header">
            @if($title)
                <h3 {{ $titleBag->merge(['class' => 'card-title chart-card-title']) }}>
                    @if($icon)
                        <i class="bi {{ $icon }} me-2 admin-tone-{{ $variant }}"></i>
                    @endif
                    {{ $title }}
                </h3>
            @endif
            @isset($tools)
                <div class="card-tools">
                    {{ $tools }}
                </div>
            @endisset
        </div>
    @endif

    <div class="card-body {{ $bodyClass }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endisset
</div>
