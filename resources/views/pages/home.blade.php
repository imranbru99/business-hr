@extends('layouts.app')
@section('title', 'Swiftpoint')
@section('meta_description', 'Open Swiftpoint when the desk in Colombo needs Business HR handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Local business</p>
<h1>Business HR</h1>
<p>Open Swiftpoint when the desk in Colombo needs Business HR handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftpoint keeps</h2>
<p class="lede">These six books are the operating record for Business HR. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business HR</h3><p>Job title, Booked for, Charge, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business HR</h3><p>Account, Phone, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftpoint</h3><p>Reference, Chase on, Receipt sent, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Person, Role title, Shift, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business HR</h3><p>Supplier, Item, Supplier SKU, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftpoint</h3><p>Entry, Happened, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-hr.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-hr.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
