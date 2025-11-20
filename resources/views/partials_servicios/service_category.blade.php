@php
    $anchorId = isset($anchor) ? $anchor : \Illuminate\Support\Str::slug($title);
    $description = $description ?? null;
    $services = $services ?? [];
@endphp

<section id="{{ $anchorId }}" class="service-category">
    <div class="service-category__header">
        <h2 class="service-category__title">{{ $title }}</h2>
        @if($description)
            <p class="service-category__description">{{ $description }}</p>
        @endif
    </div>

    <div class="service-grid" role="list">
        @foreach($services as $service)
            @php
                $icon = $service['icon'] ?? '🔹';
                $summary = $service['summary'] ?? null;
                $serviceDescription = $service['description'] ?? null;
                $details = $service['details'] ?? null;
                $body = $details ?? $serviceDescription ?? $summary;
                $bullets = $service['bullets'] ?? [];
            @endphp
            <article
                class="service-card"
                role="listitem"
                tabindex="0"
                data-service-name="{{ e($service['name']) }}"
                data-service-summary="{{ e($summary ?? '') }}"
                data-service-category="{{ e($title) }}"
            >
                <div class="service-card__face" aria-hidden="true">
                    <span class="service-card__icon">{{ $icon }}</span>
                    <h3 class="service-card__name">{{ $service['name'] }}</h3>
                    @if($summary)
                        <p class="service-card__summary">{{ $summary }}</p>
                    @endif
                </div>

                <div class="service-card__popover" role="tooltip">
                    <div class="service-card__popover-inner">
                        <!-- "Añadir a tu consulta" button removed per request -->

                        @if($serviceDescription && $details)
                            <p class="service-card__popover-description">{{ $serviceDescription }}</p>
                        @endif

                        @if($body)
                            <p class="service-card__popover-text">{{ $body }}</p>
                        @endif

                        @if(!empty($bullets))
                            <ul class="service-card__popover-list">
                                @foreach($bullets as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
