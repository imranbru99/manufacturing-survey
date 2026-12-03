@extends('layouts.app')
@section('title', 'Boldforge')
@section('meta_description', 'Boldforge in Accra: For manufacturing in Accra, Boldforge uses Manufacturing Survey instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Manufacturing</p>
<h1>Manufacturing Survey</h1>
<p>Boldforge in Accra: For manufacturing in Accra, Boldforge uses Manufacturing Survey instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldforge keeps</h2>
<p class="lede">These six books are the operating record for Manufacturing Survey. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Survey</h3><p>Work order, Batch, Good quantity, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Survey</h3><p>Account, Contact, City, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldforge</h3><p>Payer, Due, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Role title, Hourly rate, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Survey</h3><p>Item, Pack quantity, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldforge</h3><p>Location, Follow up, Witness, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manufacturing-survey.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manufacturing-survey.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
