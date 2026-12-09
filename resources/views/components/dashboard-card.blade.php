@props(['color' => 'neutral', 'icon' => null, 'label', 'value'])

<div class="col-md-4 mb-3">
    <div class="cg-panel h-100">
        <div class="cg-panel-body">
            <p class="cg-metric-label">{{ $label }}</p>
            <p class="cg-metric-value">{{ $value }}</p>
        </div>
    </div>
</div>
