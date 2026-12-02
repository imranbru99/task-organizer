@extends('layouts.app')

@section('title', 'Binboard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Binboard</h1>
        <p>Binboard sorts tasks into bins you name, so a messy capture becomes a few piles.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Bins</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Task Organizer record.</li><li><strong>Bin</strong> — stored on each Task Organizer record.</li><li><strong>Pinned</strong> — stored on each Task Organizer record.</li><li><strong>Why this bin</strong> — stored on each Task Organizer record.</li></ul>
    </div>
</section>
@endsection
