@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestlight offers fertility consults, IVF cycles, IUI, egg freezing, diagnostic workups, and embryo transfer planning across Metro Boston.</p>
        <div class="grid-3">
            @foreach([
                ['fertility-consult','Fertility Consult','https://images.unsplash.com/photo-1581093588401-fbb62c8f1e95?auto=format&fit=crop&w=1600&q=80'],
                ['ivf-cycle','IVF Cycle','https://images.unsplash.com/photo-1631217868264-e07e75cd5266?auto=format&fit=crop&w=1600&q=80'],
                ['iui-cycle','IUI Cycle','https://images.unsplash.com/photo-1587854693411-b2796e3e3e1b?auto=format&fit=crop&w=1600&q=80'],
                ['egg-freezing','Egg Freezing','https://images.unsplash.com/photo-1567427017945-0b971d51a83e?auto=format&fit=crop&w=1600&q=80'],
                ['fertility-diagnostics','Fertility Diagnostics','https://images.unsplash.com/photo-1631815589968-fdb3f1fae1c5?auto=format&fit=crop&w=1600&q=80'],
                ['embryo-transfer','Embryo Transfer','https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
