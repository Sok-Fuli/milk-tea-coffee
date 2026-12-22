
@extends('layouts.app')
@section('title', 'My Orders - Milk Tea & Coffee')
@section('title', 'About Us')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-16 text-center">
    <span class="text-orange-500 font-semibold">ABOUT US</span>

    <h1 class="text-4xl font-bold mt-3 mb-6">
        Good Drinks, Better Mood.
    </h1>

    <p class="text-stone-600 leading-8 max-w-3xl mx-auto">
        Welcome to Milk Tea & Coffee! We are passionate about serving
        delicious milk tea and coffee. Our goal is to give every customer
        a refreshing drink and a wonderful experience.
    </p>

    <a href="{{ url('/#menu') }}"
       class="inline-block mt-8 bg-orange-500 text-white px-6 py-3 rounded-full hover:bg-orange-600">
        Explore Our Menu
    </a>
</div>
@endsection
