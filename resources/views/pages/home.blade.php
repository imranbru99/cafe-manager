@extends('layouts.app')
@section('title', 'Ivoryhall')
@section('meta_description', 'Open Ivoryhall when the desk in Buenos Aires needs Cafe Manager handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Local business</p>
<h1>Cafe Manager</h1>
<p>Open Ivoryhall when the desk in Buenos Aires needs Cafe Manager handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ivoryhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ivoryhall keeps</h2>
<p class="lede">These six books are the operating record for Cafe Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Cafe Manager</h3><p>Job title, Booked for, Charge, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Cafe Manager</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ivoryhall</h3><p>Currency, Late fee, Approved, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Phone, Hours this week, Review, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Cafe Manager</h3><p>Ships from, Supply note, Tax number, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ivoryhall</h3><p>Witness, File reference, Next step, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ivoryhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@cafe-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@cafe-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
