@extends('layouts.app')

@section('title', 'Bizcash')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Bizcash</h1>
        <p>Bizcash is the cash expected in and out of the business for one week.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Cash</a>
        </div>
        <ul><li><strong>Week</strong> — stored on each Cash Flow Business record.</li><li><strong>In</strong> — stored on each Cash Flow Business record.</li><li><strong>Out</strong> — stored on each Cash Flow Business record.</li><li><strong>Note</strong> — stored on each Cash Flow Business record.</li></ul>
    </div>
</section>
@endsection
