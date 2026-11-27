@extends('layouts.frontend')

@section('title', 'Contact Us — Chalkbyte')
@section('meta_description', 'Get in touch with Chalkbyte. Reach our team for course enquiries, campus partnerships, educator applications, and technical support.')

@section('no_footer', true)

@section('content')
    {{-- Full Contact Section with Royal Blue Radial Background matching About Us & FAQ --}}
    @include('sections.contact', ['settings' => $settings ?? null])
@endsection
