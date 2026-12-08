@extends('layouts.app')

@section('title', 'FREEZY | Hielo de calidad')

@section('content')
    <section class="hero section">
        <div class="hero-copy">
            <span class="eyebrow">PARA CASA, EVENTOS Y NEGOCIOS</span>
            <h1>Hielo en cubos,<br>triturado y <em>premium.</em></h1>
            <p>Elige la presentación que necesitas. Envíanos tu pedido y confirmaremos la disponibilidad y la entrega contigo.</p>
            <div class="hero-actions">
                <a class="button primary" href="{{ route('products') }}">Ver productos <span>→</span></a>
                <a class="button secondary" href="{{ route('order') }}">Hacer un pedido</a>
            </div>
        </div>
        <div class="hero-art">
            <figure class="hero-photo">
                <img src="{{ asset('images/ice-cubes-water.jpg') }}" width="50" height="50" alt="Cubos de hielo en un vaso con agua; imagen ilustrativa." fetchpriority="high">
                <figcaption class="photo-credit">Foto: Cleiton Andrade · Wikimedia Commons · CC0</figcaption>
            </figure>
        </div>
    </section>

    <section class="benefits">
        <div><b>3 kg</b><small>Hielo en cubos y triturado</small></div>
        <div><b>5 kg</b><small>Hielo premium</small></div>
        <div><b>Entrega</b><small>Se coordina al confirmar el pedido</small></div>
    </section>

    <section class="section products-section">
        <div class="section-heading">
            <div><span class="eyebrow">CATÁLOGO</span><h2>Elige lo que<br><em>vas a necesitar.</em></h2></div>
            <p>Agrega productos al pedido y revisa las cantidades antes de enviarlo.</p>
        </div>
        <div class="product-grid" data-product-grid data-limit="3"></div>
        <div class="center-action"><a class="button secondary" href="{{ route('products') }}">Ver todos los productos →</a></div>
    </section>
@endsection
