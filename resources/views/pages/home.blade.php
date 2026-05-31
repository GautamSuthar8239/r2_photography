@extends('layouts.app')

@section('content')
    <x-hero />
    <x-stats />
    <x-about />
    <x-portfolio :portfolios="$portfolios" />
    <x-services />
    <x-testimonials :testimonials="$testimonials" />
    <x-reviews :reviews="$reviews" />
    <x-contact />
@endsection
