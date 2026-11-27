@extends('layouts.frontend')

@section('title', 'Frequently Asked Questions — Chalkbyte')
@section('meta_description', 'Find answers to common questions about Chalkbyte courses, admissions, certificates, mentorship, and platform access.')

@section('no_footer', true)

@section('content')
    {{-- Full FAQ Section with Royal Blue Radial Background matching Why Choose Us & Vision & Mission --}}
    @include('sections.faq', ['faqs' => $faqs ?? null, 'faqSection' => $faqSection ?? null])
@endsection
