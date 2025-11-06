@extends('layouts.app')

@section('content')

<style>
    
.flashcard-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: calc(100vh - 120px); /* keeps space for navbar */
    padding-top: 60px;
}
.flashcard-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: calc(90vh - 80px);
}

/* ===== FLASHCARD CONTAINER ===== */
.flashcard {
    width: 400px;
    height: 320px;
    perspective: 1000px;
    margin-top: 80px;
}

/* ===== CARD INNER / FLIP ANIMATION ===== */
.card-inner {
    position: relative;
    width: 100%;
    height: 100%;
    text-align: center;
    transition: transform 0.7s;
    transform-style: preserve-3d;
    cursor: pointer;
}

.card-inner.is-flipped {
    transform: rotateY(180deg);
}

/* ===== FRONT & BACK ===== */
.card-front, .card-back {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: white;
    transition: background 0.4s ease, color 0.4s ease;
}

.card-front {
    font-size: 90px;
    font-weight: 700;
    color: #0f172a;
}

.card-back {
    transform: rotateY(180deg);
    background: #fff8e1;
    color: #111827;
}

.pinyin {
    font-size: 38px;
    color: #e11d48;
    font-weight: 600;
}

.english {
    font-size: 32px;
    margin-top: 12px;
    color: #374151;
}

/* ===== BUTTONS ===== */

.controls {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 25px; /* space between buttons */
    margin-top: 30px; /* moves the whole row a bit down */
}

.controls button {
    padding: 10px 26px;
    font-size: 16px;
    border: none;
    background: #3b82f6;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.controls button:hover {
    background: #2563eb;
    transform: translateY(-2px);
}
/* ===== DARK MODE ===== */
body.dark {
    background: #0f172a;
    color: #f8fafc;
}

body.dark .card-front {
    background: #1e293b;
    color: #f8fafc;
    box-shadow: 0 8px 20px rgba(255,255,255,0.1);
}

body.dark .card-back {
    background: #334155;
    color: #f1f5f9;
}

body.dark .pinyin {
    color: #facc15;
}

body.dark .english {
    color: #fef9c3;
}

body.dark .audio-btn {
    background: #10b981;
}

body.dark .audio-btn:hover {
    background: #059669;
}

body.dark .controls button {
    background: #2563eb;
}

body.dark .controls button:hover {
    background: #1d4ed8;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .flashcard {
        width: 320px;
        height: 260px;
    }
    .card-front { font-size: 70px; }
    .pinyin { font-size: 30px; }
    .english { font-size: 26px; }
}
footer {
    display: none !important;
}
/* ===== ICON BUTTON ===== */
.icon-btn {
    background: transparent;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s ease;
    padding: 0; /* keeps it compact */
}

.icon-btn:hover {
    transform: scale(1.1);
}

.icon-img {
    width: 36px;
    height: 36px;
    filter: brightness(0); /* black in light mode */
    transition: filter 0.3s ease, transform 0.2s ease;
}

.icon-btn:hover .icon-img {
    transform: scale(1.1);
}

body.dark .icon-img {
    filter: brightness(0) invert(1); /* white in dark mode */
}

</style>

<div class="flashcard-wrapper">
    <div class="flashcard" id="flashcard">
        <div class="card-inner" id="cardInner">
            <div class="card-front" id="cardFront"></div>
            <div class="card-back" id="cardBack"></div>
        </div>
    </div>

    <div class="controls">
    <button onclick="prevWord()">Prev</button>

    <button class="icon-btn" id="audioButton" title="Play Pronunciation">
        <img src="{{ asset('storage/asset/volume-up (1).png') }}" alt="Play" class="icon-img">
    </button>

    <button onclick="nextWord()">Next</button>
</div>
</div>
<script>
    // Vocabulary data from Laravel
    const vocabData = @json($vocabularies);
    let currentIndex = 0;

    const cardInner = document.getElementById('cardInner');
    const cardFront = document.getElementById('cardFront');
    const cardBack = document.getElementById('cardBack');
    const audioButton = document.getElementById('audioButton');

    function updateCard() {
        const word = vocabData[currentIndex];
        cardFront.textContent = word.chinese_word;
        cardBack.innerHTML = `
            <div class="pinyin">${word.pinyin}</div>
            <div class="english">${word.english_meaning}</div>
        `;
    }

    function nextWord() {
        currentIndex = (currentIndex + 1) % vocabData.length;
        updateCard();
    }

    function prevWord() {
        currentIndex = (currentIndex - 1 + vocabData.length) % vocabData.length;
        updateCard();
    }

    cardInner.addEventListener('click', () => {
        cardInner.classList.toggle('is-flipped');
    });

    audioButton.addEventListener('click', () => {
    const word = vocabData[currentIndex];
    if (word.audio_url && word.audio_url.trim() !== '') {
        const url = `{{ asset('storage${word.audio_url}')}}`;
        console.log('Playing audio:', url);
        const audio = new Audio(url);
        audio.load();
        audio.play().catch(e => console.error('Audio play error:', e));
    } else {
        alert('No audio file available for this word.');
    }
});

    // Initialize first card
    updateCard();
</script>

<script>
    // === DARK MODE TOGGLE LOGIC ===
    const toggle = document.getElementById('themeToggle');
    const body = document.body;
    const themeState = document.getElementById('themeState'); // hidden input

    // Load initial theme from localStorage
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        toggle.checked = true;
        themeState.value = 'on';
    } else {
        themeState.value = 'off';
    }

    const cardFront = document.getElementById('cardFront');
    const cardBack = document.getElementById('cardBack');


    // Update when user toggles
    toggle.addEventListener('change', () => {
        const isDark = toggle.checked;
        body.classList.toggle('dark-mode', isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        themeState.value = isDark ? 'on' : 'off';
        cardFront.style.background = isDark ? '#000000ff' : 'white';
        cardBack.style.background = isDark ? '#000000ff' : '#fff8e1';
    });
</script>

@endsection