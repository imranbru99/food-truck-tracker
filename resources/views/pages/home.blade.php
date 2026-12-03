@extends('layouts.app')
@section('title', 'Juniperhall')
@section('meta_description', 'Santiago is where Juniperhall put Food Truck Tracker. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Local business</p>
<h1>Food Truck Tracker</h1>
<p>Santiago is where Juniperhall put Food Truck Tracker. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperhall keeps</h2>
<p class="lede">These six books are the operating record for Food Truck Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Food Truck Tracker</h3><p>Job title, Booked for, Charge, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Food Truck Tracker</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperhall</h3><p>Reference, Money note, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Phone, Active, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Food Truck Tracker</h3><p>Supplier contact, Ships from, Supply note, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperhall</h3><p>File reference, Cost impact, Next step, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@food-truck-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@food-truck-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
