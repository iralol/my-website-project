@extends('layouts.app')

@section('content')

<style>
body {
    font-family: Arial, sans-serif;
    background: #f2f2f2;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
    margin: 0;
}

    .flashcard {
width: 380px;
height: 300px;
perspective: 1000px;
margin-bottom: 20px;
}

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

.card-front, .card-back {
position: absolute;
width: 100%;
height: 100%;
backface-visibility: hidden;
border-radius: 12px;
box-shadow: 0 4px 10px rgba(0,0,0,0.2);
display: flex;
flex-direction: column;
justify-content: center;
align-items: center;
background: white;
}

.card-front {
font-size: 75px;
font-weight: bold;
}

.card-back {
transform: rotateY(180deg);
background: #fff8e1;
}

.pinyin {
font-size: 40px;
color: #666;
}

.english {
font-size: 44px;
margin-top: 8px;
}

.controls {
display: flex;
justify-content: center;
gap: 15px;
margin-top: 10px;
}

button {
padding: 8px 20px;
font-size: 16px;
border: none;
background: #3b82f6;
color: white;
border-radius: 6px;
cursor: pointer;
transition: background 0.2s;
}

button:hover {
background: #2563eb;
}

.audio-btn {
margin-top: 10px;
background: #22c55e;
}

.audio-btn:hover {
background: #16a34a;
}
</style>

<div class="flashcard" id="flashcard">
    <div class="card-inner" id="cardInner">
        <div class="card-front" id="cardFront"></div>
        <div class="card-back" id="cardBack"></div>
    </div>
</div>

<button class="audio-btn" id="audioButton">🔊 Hear Pronunciation</button>

<div class="controls">
    <button onclick="prevWord()">Previous</button>
    <button onclick="nextWord()">Next</button>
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
<!-- <div style="position: absolute; top: 20px; left: 20px;">
    <a href="/" style="color: #3b82f6; text-decoration: none; font-weight: bold;">🏠 Home</a>
</div> -->


@endsection