@extends('layouts.app')

@section('title', 'Nosotros | FREEZY')

@section('content')
    <section class="about section about-page">
        <div class="about-visual">
            <figure class="about-photo">
                <img src="{{ asset('images/ice-cubes-glass.jpg') }}" width="100" height="50" alt="Cubos de hielo dentro de un vaso; imagen ilustrativa." loading="lazy">
                <figcaption class="photo-credit">Foto: Nattu · Wikimedia Commons · <a href="https://creativecommons.org/licenses/by/2.0/" target="_blank" rel="noopener noreferrer">CC BY 2.0</a></figcaption>
            </figure>
        </div>
        <div class="about-copy">
            <span class="eyebrow">SOBRE FREEZY</span>
            <h1>Hielo para la casa,<br>el trabajo y <em>tus eventos.</em></h1>
            <p>Tenemos hielo en cubos, triturado y premium. Elige el producto y la cantidad; te confirmaremos la disponibilidad y coordinaremos la entrega.</p>
            <a class="text-link" href="{{ route('products') }}">Ver productos <span>→</span></a>
        </div>
    </section>
@endsection
