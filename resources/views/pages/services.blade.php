@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ribbonbatch manufactures hard candy, gummies, ribbon sweets, private-label packs, seasonal runs, and Delaware Valley wholesale cartons.</p>
        <div class="grid-3">
            @foreach([
                ['hard-candy-batch','Hard Candy Batch','https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?auto=format&fit=crop&w=1600&q=80'],
                ['gummy-run','Gummy Production Run','https://images.unsplash.com/photo-1499195333224-1bdbf4258de7?auto=format&fit=crop&w=1600&q=80'],
                ['ribbon-sweet','Ribbon Sweet Line','https://images.unsplash.com/photo-1514517220016-8b5afc0c7a4c?auto=format&fit=crop&w=1600&q=80'],
                ['private-label-pack','Private Label Pack','https://images.unsplash.com/photo-1575224300306-1b8da361464a?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-run','Seasonal Candy Run','https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-carton','Wholesale Carton Program','https://images.unsplash.com/photo-1606312619070-d48b4cbc43fd?auto=format&fit=crop&w=1600&q=80'],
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
