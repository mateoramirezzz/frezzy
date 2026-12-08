@extends('layouts.app')

@section('title', 'Mi pedido | FREEZY')

@section('content')
    <section class="order-section section order-page">
        <div class="order-intro">
            <span class="eyebrow">TU PEDIDO</span>
            <h1>Revisa los productos<br>y déjanos tus <em>datos.</em></h1>
            <p>Arma tu pedido desde este dispositivo. Esta versión no envía ni guarda pedidos en un servidor.</p>
            <div class="order-note">ⓘ El envío y la forma de pago se coordinan al confirmar el pedido.</div>
        </div>
        <div>
            <form id="orderForm" class="order-form">
                <h2>Datos del pedido</h2>
                <div class="form-grid">
                    <label>Nombre completo<input class="form-control" name="customer_name" required maxlength="255" placeholder="Tu nombre"></label>
                    <label>Teléfono / WhatsApp<input class="form-control" name="phone" required maxlength="40" placeholder="Ej. 70000000"></label>
                </div>
                <label>Dirección de entrega<input class="form-control" name="address" required maxlength="500" placeholder="Zona, calle y referencia"></label>
                <div class="cart-label">Productos y cantidades</div>
                <div class="cart-items" data-cart-items></div>
                <label>Nota adicional<textarea class="form-control" name="notes" rows="3" maxlength="2000" placeholder="Fecha, horario u otra indicación (opcional)"></textarea></label>
                <div class="form-total"><span>Total estimado</span><b data-cart-total>Bs 0.00</b></div>
                <button class="button primary btn btn-primary submit-button" type="submit">Preparar pedido <span>→</span></button>
                <p class="form-message" data-order-message role="status"></p>
            </form>
        </div>
    </section>
@endsection
