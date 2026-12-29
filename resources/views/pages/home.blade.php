@extends('layouts.app')

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.treatment-fragments')
    @include('sections.specialities')
    @include('sections.doctor')
    @include('sections.treatments')
    @include('sections.testimonials')
    @include('sections.locations')
    @include('partials.booking')
    @include('partials.treatment-dialog')
@endsection
