@extends('layouts.app')
@section('title', 'Coming Soon | Srii Clinic')

@section('content')
    <section class="page-head page-head--solo">
        <h1 data-lines>Coming Soon</h1>
        <p class="page-head__lead" data-reveal>We are currently working on our social media presence. Stay tuned for updates!</p>
        <a class="button" href="{{ route('home') }}" data-reveal><span>Back to Home</span></a>
    </section>
@endsection
