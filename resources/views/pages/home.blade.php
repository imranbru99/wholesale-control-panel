@extends('layouts.app')
@section('title', 'Brightdock')
@section('meta_description', 'Istanbul is where Brightdock put Wholesale Control Panel. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Wholesale</p>
<h1>Wholesale Control Panel</h1>
<p>Istanbul is where Brightdock put Wholesale Control Panel. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Control Panel</h3><p>Order number, Account, Channel, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Control Panel</h3><p>Account, Contact, Channel, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightdock</h3><p>Reference, Chase on, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Skill, Badge, Crew note, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Control Panel</h3><p>Supplier SKU, Preferred, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightdock</h3><p>Owner, Location, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
