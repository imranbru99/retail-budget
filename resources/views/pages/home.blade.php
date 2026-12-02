@extends('layouts.app')
@section('title', 'Driftlane')
@section('meta_description', 'Nairobi is where Driftlane put Retail Budget. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Retail</p>
<h1>Retail Budget</h1>
<p>Nairobi is where Driftlane put Retail Budget. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Budget</h3><p>Budget name, Period, Planned, Variance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Budget</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftlane</h3><p>Money record, Payer, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Person, Role title, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Budget</h3><p>Supplier, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftlane</h3><p>Entry, Time, Owner, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
