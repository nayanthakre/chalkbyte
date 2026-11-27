@extends('layouts.frontend')

@section('title', 'About Us — Chalkbyte')
@section('meta_description', 'Discover how Chalkbyte is empowering learners, bridging skill gaps, and building better futures through modern interactive education.')

@section('no_footer', true)

@section('content')
    {{-- Full About Us Section with Royal Blue Background --}}
    @include('sections.about', ['about' => $about ?? null])
@endsection

