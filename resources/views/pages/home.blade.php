@extends('layouts.app')

@section('title', 'Wisdomline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Wisdomline</h1>
        <p>Wisdomline keeps one quoted line, the teacher or text it comes from, and whether you verified the wording.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Quotes</a></div>
        <ul><li><strong>Line</strong> — recorded on each quotes row.</li><li><strong>Source</strong> — recorded on each quotes row.</li><li><strong>Shown</strong> — recorded on each quotes row.</li><li><strong>Wording verified</strong> — recorded on each quotes row.</li><li><strong>Tradition</strong> — recorded on each quotes row.</li><li><strong>Share</strong> — recorded on each quotes row.</li><li><strong>Note</strong> — recorded on each quotes row.</li></ul>
    </div>
</section>
@endsection
