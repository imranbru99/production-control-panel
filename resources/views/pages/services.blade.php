@extends('layouts.app')
@section('title', 'Production Control Panel')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Production Control Panel is the operating desk Northforge uses in Madrid for manufacturing work: customers, stock, money, and the people on the plant.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Production Control Panel</h3><p>Work order, Batch, Good quantity, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Production Control Panel</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northforge</h3><p>Payer, Issued, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Role title, Hourly rate, Phone, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Production Control Panel</h3><p>Item, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northforge</h3><p>Owner, Closed, Witness, File reference</p></div></a></div>
</div></section>
@endsection
