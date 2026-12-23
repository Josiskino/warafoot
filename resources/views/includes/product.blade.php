@php($label = trim(preg_replace('/\s+/', ' ', $product->name)))
<article class="shirt">
    <div class="shirt-pic"><img src="{{ \App\Photo::url($product->image, 480) }}" alt="{{ $label }}" loading="lazy"></div>
    <h3>{{ $label }}</h3>
    <p class="shirt-price">{{ number_format((int) $product->price, 0, ',', ' ') }} F CFA</p>
    <div class="shirt-buy">
        <a class="btn" href="https://wa.me/22890145565?text={{ rawurlencode("Bonjour, j'aimerais acheter ce maillot : ".$label) }}">Commander sur WhatsApp</a>
        <a class="link" href="tel:+22890145565">Appeler</a>
    </div>
</article>
