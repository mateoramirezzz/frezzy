@extends('layouts.app')

@section('title', 'Productos | FREEZY')

@section('content')
    <section class="section products-section page-intro">
        <div class="section-heading">
            <div><span class="eyebrow">CATÁLOGO</span><h1>Productos y<br><em>presentaciones.</em></h1></div>
            <p>Revisa los tamaños y precios, agrega lo que necesitas y ajusta las cantidades en tu pedido.</p>
        </div>
        <div class="product-grid" data-product-grid></div>
    </section>
@endsection
