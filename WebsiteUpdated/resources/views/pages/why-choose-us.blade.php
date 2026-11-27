@extends('layouts.frontend')

@section('title', 'Why Choose Us — Chalkbyte')
@section('meta_description', 'Discover why learners trust Chalkbyte: expert-led courses, a trusted platform, personalized learning, and 24/7 dedicated support.')

@section('no_footer', true)

@section('content')
    {{-- Full Why Choose Us Section with Royal Blue Background matching About Us --}}
    @include('sections.why-choose-us', ['features' => $features ?? null, 'section' => $section ?? null])
@endsection
