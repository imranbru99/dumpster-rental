@extends('layouts.app')

@section('title', 'IronPeak Dumpster Co.')
@section('meta_description', 'Roll-off dumpster rentals for home cleanouts, construction debris, and commercial projects across Denver and the Colorado Front Range by IronPeak Dumpster Co.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>IronPeak<br>Dumpster Co.</h1>
        <p>Right-size roll-off dumpsters delivered on your timeline — cleanouts, remodels, and jobsite debris hauled across Denver and the Front Range.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Get a dumpster quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View rental services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Dumpster services</h2>
        <p class="lede">From driveway-friendly residential bins to heavy construction roll-offs — sized, scheduled, and swapped without the runaround.</p>
        <div class="grid-3">
            @foreach([
                ['residential-roll-off','Residential Roll-Off','Driveway-safe 10–20 yd bins for garage and attic cleanouts.','https://images.unsplash.com/photo-1604187351574-c75ca79f5807?auto=format&fit=crop&w=1200&q=80'],
                ['construction-debris','Construction Debris','Jobsite roll-offs for remodel scrap, lumber, and drywall.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80'],
                ['commercial-dumpsters','Commercial Dumpsters','Recurring and project dumpsters for retail and multifamily.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why IronPeak</h2>
        <p class="lede">Front Range crews that treat permit rules, weight limits, and driveway protection as part of the rental — not an afterthought on haul day.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Size-right quoting</h3>
                <p>We match 10–40 yard containers to your debris type so you are not paying for empty air or overflowing the lid.</p>
            </div>
            <div class="panel">
                <h3>Permit-aware drops</h3>
                <p>Street placement, HOA driveway rules, and weight caps are checked before the truck leaves the yard.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fleet</h3>
                <p>Deliveries, swaps, tonnage, and invoices live in one ops stack so dispatch stays predictable.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the IronPeak ERP used to schedule drops, track container inventory, and close rental invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Active rentals</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Swaps today</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);text-transform:uppercase;margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Rentals & delivery scheduling</li>
                    <li>Container / tarp inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the haul yard</h2>
        <p class="lede">Guides and field notes for homeowners, GCs, and property managers.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
