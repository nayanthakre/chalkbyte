@extends('layouts.frontend')

@section('title', 'Vision & Mission — Chalkbyte')
@section('meta_description', 'Our core pillars: Driven by our bold vision for global educational access and powered by our outcome-oriented mission.')

@section('no_footer', true)

@section('content')
    {{-- Full Vision & Mission Section with Royal Blue Background matching Why Choose Us --}}
    @include('sections.vision-mission', ['visionMission' => $visionMission ?? null])
@endsection
