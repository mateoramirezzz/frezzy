@extends('layouts.app')

@section('title', 'Contacto | FREEZY')

@section('content')
    <section class="contact section contact-page">
        <div>
            <span class="eyebrow">PEDIDOS Y CONSULTAS</span>
            <h1>¿Necesitas hielo<br>para tu <em>negocio?</em></h1>
            <p>Cuéntanos qué productos y cantidades necesitas. Confirmaremos la disponibilidad y coordinaremos contigo.</p>
        </div>
        <div class="contact-card">
            <div><small>PARA PEDIDOS GRANDES</small><b>Indica tus cantidades</b><p>Deja tus datos en el formulario y nos pondremos en contacto para confirmar el pedido.</p></div>
            <a href="{{ route('order') }}" class="button light">Preparar un pedido →</a>
        </div>
    </section>
@endsection
