<!-- Trust Bar / Statistics -->
<section class="trust-bar" style="padding: {{ $section->padding_top ?? 18 }}px 0 {{ $section->padding_bottom ?? 18 }}px;">
    <div class="trust-bar-inner">
        @foreach(cbGroup('home_trust') as $trust)
        <div class="trust-item"><i class="{{ $trust->icon }}"></i> {{ $trust->title }}</div>
        @endforeach
    </div>
</section>
