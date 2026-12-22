
@extends('layouts.app')

@section('title', 'Our Store')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-16 text-center">
    <span class="text-orange-500 font-semibold">OUR STORE</span>

    <h1 class="text-4xl font-bold mt-3 mb-6">
        Visit Our Store
    </h1>

    <p class="text-stone-600 leading-8">
        We look forward to welcoming you!
        Visit us to enjoy your favorite milk tea and coffee.
    </p>

    <div class="bg-white border border-orange-100 rounded-2xl p-8 mt-8">
        <i data-lucide="map-pin" class="w-10 h-10 text-orange-500 mx-auto"></i>
        <h2 class="text-xl font-bold mt-4">Our Location</h2>
        <p class="text-stone-500 mt-2">
            Store address will be updated soon.
        </p>
    </div>
</div>
@endsection
