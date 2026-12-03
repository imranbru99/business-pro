@extends('layouts.app')
@section('title', 'Fablewest')
@section('meta_description', 'Paris is where Fablewest put Business Pro. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Local business</p>
<h1>Business Pro</h1>
<p>Paris is where Fablewest put Business Pro. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fablewest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fablewest keeps</h2>
<p class="lede">These six books are the operating record for Business Pro. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Pro</h3><p>Job title, Booked for, Due, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Pro</h3><p>Account, Phone, City, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fablewest</h3><p>Money record, Payer, Method, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Pro</h3><p>Supplier, Supplier SKU, Pack quantity, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fablewest</h3><p>Entry, Time, Location, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fablewest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-pro.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-pro.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
