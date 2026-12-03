@extends('layouts.app')
@section('title', 'Anchorpost')
@section('meta_description', 'Anchorpost\'s Approval Farm is the agriculture record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Stockholm · Agriculture</p>
<h1>Approval Farm</h1>
<p>Anchorpost\'s Approval Farm is the agriculture record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchorpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchorpost keeps</h2>
<p class="lede">These six books are the operating record for Approval Farm. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Approval Farm</h3><p>Field, Crop or herd, Irrigated, Balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Approval Farm</h3><p>Account, Contact, Account note, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchorpost</h3><p>Money record, Issued, Due, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Person, Shift, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Approval Farm</h3><p>Supplier, Supplier SKU, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchorpost</h3><p>Entry, Time, Closed, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchorpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@approval-farm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@approval-farm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
