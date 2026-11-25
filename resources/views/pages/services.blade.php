@extends('layouts.app')
@section('title', 'Dumpster Rental Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">IronPeak delivers roll-off dumpsters for home cleanouts, remodel debris, commercial projects, and heavy concrete or dirt — always size-verified before drop.</p>
        <div class="grid-3">
            @foreach([
                ['residential-roll-off','Residential Roll-Off','https://images.unsplash.com/photo-1604187351574-c75ca79f5807?auto=format&fit=crop&w=1200&q=80'],
                ['construction-debris','Construction Debris','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80'],
                ['commercial-dumpsters','Commercial Dumpsters','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
                ['home-cleanout','Home Cleanout & Renovation','https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80'],
                ['concrete-dirt-bins','Concrete & Dirt Bins','https://images.unsplash.com/photo-1621905252507-b35492ae9794?auto=format&fit=crop&w=1200&q=80'],
                ['same-day-swap','Same-Day Swap & Haul','https://images.unsplash.com/photo-1532996122724-e3c354a0b4bd?auto=format&fit=crop&w=1200&q=80'],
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
