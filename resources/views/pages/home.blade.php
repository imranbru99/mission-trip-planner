@extends('layouts.app')

@section('title', 'Sendmap')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Sendmap</h1>
        <p>Sendmap tracks a team, the city they are sent to, the departure day, and the support money that is still open.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Trips</a></div>
        <ul><li><strong>Team</strong> — recorded on each trips row.</li><li><strong>City</strong> — recorded on each trips row.</li><li><strong>Departs</strong> — recorded on each trips row.</li><li><strong>Funds still open</strong> — recorded on each trips row.</li><li><strong>Team size</strong> — recorded on each trips row.</li><li><strong>Travel cleared</strong> — recorded on each trips row.</li><li><strong>Briefing</strong> — recorded on each trips row.</li></ul>
    </div>
</section>
@endsection
