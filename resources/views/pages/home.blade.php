@extends('layouts.app')

@section('title', 'Podesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Podesk</h1>
        <p>Podesk is a purchase order: the supplier, the total, and whether it arrived.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">POs</a>
        </div>
        <ul><li><strong>PO</strong> — stored on each Purchase Orders record.</li><li><strong>Supplier</strong> — stored on each Purchase Orders record.</li><li><strong>Total</strong> — stored on each Purchase Orders record.</li><li><strong>Arrived</strong> — stored on each Purchase Orders record.</li></ul>
    </div>
</section>
@endsection
