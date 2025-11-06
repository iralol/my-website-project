@extends('layouts.app')

@section('content')
<style>
    /* Reset potential spacing from layout */
    main, section, .container {
        margin: 0;
        padding: 0;
    }

    .books-section {
        text-align: center;
        padding: 80px 20px;
        background: linear-gradient(135deg, #ff416c, #ff4b2b);
        color: #fff;
        min-height: calc(100vh - 80px); /* Ensures it fills screen without footer gap */
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .books-section .container {
        max-width: 900px;
        margin: 0 auto;
    }

    .books-section h1 {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 40px;
        color: #fff;
    }

    .book-header img {
        width: 220px;
        margin-bottom: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .books-section h2 {
        font-size: 1.8rem;
        color: #fff;
        margin-top: 50px;
        margin-bottom: 20px;
        text-decoration: underline;
        text-underline-offset: 8px;
    }

    .book-list {
        list-style: none;
        padding: 0;
        margin: 0 auto 40px;
        max-width: 450px;
        text-align: left;
    }

    .book-list li {
        background: rgba(255, 255, 255, 0.15);
        margin: 12px 0;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
    }

    .book-list li:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-2px);
    }

    .book-list a {
        color: #fff;
        text-decoration: none;
        font-weight: 500;
        flex-grow: 1;
    }

    .book-list a:hover {
        text-decoration: underline;
    }

    /* Fix: remove white gap under section */
    /*footer {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }*/

    footer {
            text-align: center;
            padding: 30px 0;
            font-size: 14px;
            transition: background 0.4s ease, color 0.4s ease;
            margin-top: 0px;
        }

        body.light footer {
            background: var(--bg-card-light);
            color: var(--text-muted-light);
            border-top: 1px solid #e2e8f0;
        }

        body.dark footer {
            background: var(--bg-card-dark);
            color: var(--text-muted-dark);
            border-top: 1px solid #334155;
        }

    /* Dark mode */
    body.dark .books-section {
        background: linear-gradient(135deg, #222, #444);
        color: #f5f5f5;
    }

    body.dark .book-list li {
        background: rgba(255, 255, 255, 0.1);
    }

    body.dark .book-list a {
        color: #f5f5f5;
    }
</style>

<section class="books-section">
    <div class="container">
        <h1>HSK 1 Book and Workbook Download</h1>
        <div class="book-header">
            <img src="{{ asset('storage/hskbooks/51k31YP-ljL._AC_UF894,1000_QL80_.jpg') }}" alt="HSK 1 Book Cover">
        </div>

        <h2>Textbook</h2>
        <ul class="book-list">
            <li>📘 <a href="{{ asset('storage/hskbooks/hsk1 textbook.pdf') }}" target="_blank">HSK 1 Standard Course Textbook PDF</a></li>
            <li>📖 <a href="{{ asset('storage/hskbooks/HSK1_textbook_answers.pdf') }}" target="_blank">HSK 1 Textbook Answers</a></li>
            <li>🎧 <a href="{{ asset('storage/hskbooks/HSK1_textbook_audio.zip') }}" target="_blank">HSK 1 Textbook Audios</a></li>
        </ul>

        <h2>Workbook</h2>
        <ul class="book-list">
            <li>📗 <a href="{{ asset('storage/hskbooks/HSK 1 Workbook.pdf') }}" target="_blank">HSK 1 Workbook PDF</a></li>
            <li>📖 <a href="{{ asset('storage/hskbooks/HSK1_workbook_answers.pdf') }}" target="_blank">HSK 1 Workbook Answers</a></li>
            <li>🎧 <a href="{{ asset('storage/hskbooks/HSK1_workbook_audio.zip') }}" target="_blank">HSK 1 Workbook Audios</a></li>
        </ul>
    </div>
</section>
@endsection
