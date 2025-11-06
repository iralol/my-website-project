@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero">
    <h2>Master Chinese Vocabulary with Interactive Flashcards</h2>
    <p>Learn Chinese the smart way — with pronunciation, pinyin, and English translations.</p>
    <a href="{{ route('login') }}" class="btn">Start Learning Now</a>
</section>

<section class="features">
    <h3>Why Learn with Us?</h3>
    <div class="feature-grid">
        <div class="feature-item">
            <span>🎧</span>
            <h4>Audio Pronunciation</h4>
            <p>Listen to native speakers and perfect your pronunciation with ease.</p>
        </div>
        <div class="feature-item">
            <span>🧠</span>
            <h4>Smart Flashcards</h4>
            <p>Engage with interactive flashcards for fun and effective learning.</p>
        </div>
        <div class="feature-item">
            <span>📈</span>
            <h4>Track Your Progress</h4>
            <p>Visualize your learning growth and stay motivated every day.</p>
        </div>
    </div>
</section>
@endsection 
