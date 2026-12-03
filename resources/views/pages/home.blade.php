@extends('layouts.app')
@section('title', 'Northforge')
@section('meta_description', 'Production Control Panel is the operating desk Northforge uses in Madrid for manufacturing work: customers, stock, money, and the people on the plant.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Manufacturing</p>
<h1>Production Control Panel</h1>
<p>Production Control Panel is the operating desk Northforge uses in Madrid for manufacturing work: customers, stock, money, and the people on the plant.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northforge keeps</h2>
<p class="lede">These six books are the operating record for Production Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Production Control Panel</h3><p>Work order, Batch, Good quantity, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Production Control Panel</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northforge</h3><p>Payer, Issued, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Role title, Hourly rate, Phone, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Production Control Panel</h3><p>Item, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northforge</h3><p>Owner, Closed, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@production-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@production-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
