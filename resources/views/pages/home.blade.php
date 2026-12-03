@extends('layouts.app')
@section('title', 'Sableandco')
@section('meta_description', 'Teacher Scheduler is the operating desk Sableandco uses in Warsaw for education work: customers, stock, money, and the people on the campus.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Education</p>
<h1>Teacher Scheduler</h1>
<p>Teacher Scheduler is the operating desk Sableandco uses in Warsaw for education work: customers, stock, money, and the people on the campus.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sableandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sableandco keeps</h2>
<p class="lede">These six books are the operating record for Teacher Scheduler. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Teacher Scheduler</h3><p>Learner code, Course, Fee balance, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Teacher Scheduler</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sableandco</h3><p>Reference, Approved, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Station, Skill, Review, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Teacher Scheduler</h3><p>Supplier contact, Ships from, Tax number, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sableandco</h3><p>Owner, Location, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sableandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@teacher-scheduler.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@teacher-scheduler.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
