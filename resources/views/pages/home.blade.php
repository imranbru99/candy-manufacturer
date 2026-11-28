@extends('layouts.app')

@section('title', 'Ribbonbatch Candy Co')
@section('meta_description', 'Callowhill small-batch candy — hard drops, gummies, and seasonal ribbon sweets with wholesale trays tracked from cook kettle to carton.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ribbonbatch<br>Candy Co</h1>
        <p>Callowhill small-batch candy — hard drops, gummies, and seasonal ribbon sweets with wholesale trays tracked from cook kettle to carton.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a wholesale quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View candy lines</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ribbonbatch manufactures hard candy, gummies, ribbon sweets, private-label packs, seasonal runs, and Delaware Valley wholesale cartons.</p>
        <div class="grid-3">
            @foreach([
                ['hard-candy-batch','Hard Candy','Cooked drops with lot notes.','https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?auto=format&fit=crop&w=1600&q=80'],
                ['gummy-run','Gummy Runs','Set times and allergen labels.','https://images.unsplash.com/photo-1499195333224-1bdbf4258de7?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-carton','Wholesale Cartons','Lot codes with reorder cadence.','https://images.unsplash.com/photo-1514517220016-8b5afc0c7a4c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Philly chooses Ribbonbatch</h2>
        <p class="lede">A candy manufacturer that treats cook temperatures and lot labels as product quality — with wholesale that restocks on schedule.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cook logs that stick</h3>
                <p>Kettle temps and acid adds live on the batch job.</p>
            </div>
            <div class="panel">
                <h3>Seasonal ribbon clarity</h3>
                <p>Holiday runs close when sugar lots end — no phantom SKUs.</p>
            </div>
            <div class="panel">
                <h3>Wholesale with lot codes</h3>
                <p>Retailers get cartons they can actually reorder.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ribbonbatch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>20</strong> Open batches</div>
                    <div class="metric"><strong>$112k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Carton SKUs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
