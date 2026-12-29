@extends('layouts.app')
@section('title', 'Page not found | Srii Clinic')

@section('content')
    <section class="page-head page-head--solo">
        <h1>This page isn't here</h1>
        <p class="page-head__lead">The address may have changed. Every treatment is listed on the services page.</p>
        <div class="actions"><a class="button" href="{{ route('services') }}"><span>View Services</span></a><a class="text-link" href="{{ route('home') }}">Back to Home</a></div>
    </section>
@endsection
