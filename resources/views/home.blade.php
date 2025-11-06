@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero" style="text-align:center; padding:60px;">
    <h2 class="text-4xl font-bold mb-4">Master Chinese Vocabulary with Interactive Flashcards</h2>
    <p class="text-gray-600 mb-8">Learn Chinese the smart way — with pronunciation, pinyin, and English translations.</p>
    <a href="{{ route('login') }}" class="btn">Sign In</a>
</section>

<section class="features" style="text-align:center; margin-top:40px;">
    <h3>Why Learn with Us?</h3>
    <p>🎧 Audio Pronunciation | 🧠 Smart Flashcards | 📈 Progress Tracking</p>
</section>
@endsection 
