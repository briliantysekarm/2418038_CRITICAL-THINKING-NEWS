@extends('Layouts.main-layouts')
@section('content')
    <section id="home" class="content">

        <p class="intro">Selamat datang di Critical Thinking News.</p>

        <div class="news-item"
            onclick="openArticlePopup(
    'ITN Malang on The News',
    'ITN Malang sukses selenggarakan konferensi internasional ICDSG 2025 di Bali. Acara ini dihadiri oleh para pakar teknologi...'
)">
            <img src={{ asset('images/' . $beritaLatest[0]->gambar) }}>
            <h3>{{ $beritaLatest[0]->judul }}</h3>
            <p>{{ $beritaLatest[0]->deskripsi }}</p>
            <p class="give-review" onclick="event.stopPropagation(); openReviewPopup()">berikan ulasan …</p>
        </div>

    </section>

    <section id="opinion" class="content">
        <h2>Opinion</h2>

        <div class="grid">
            @foreach ($beritaOpinion as $item)
                <article
                    onclick="openArticlePopup(
    'Opini Publik',
    'Artikel ini berisi pendapat dan sudut pandang masyarakat terhadap isu terkini...')">
                    <img src={{ asset('images/' . $item->gambar) }}>
                    <h3>{{ $item->judul }}</h3>
                    <p>{{ $item->deskripsi }}</p>
                    <p class="give-review" onclick="event.stopPropagation(); openReviewPopup()">berikan ulasan …</p>
                </article>
            @endforeach
        </div>
    </section>
    <section id="fact" class="content">
        <h2>Fact</h2>

        <div class="grid">
            @foreach ($beritaFact as $item)
                <article
                    onclick="openArticlePopup(
    'Opini Publik',
    'Artikel ini berisi pendapat dan sudut pandang masyarakat terhadap isu terkini...')">
                    <img src={{ asset('images/' . $item->gambar) }}>
                    <h3>{{ $item->judul }}</h3>
                    <p>{{ $item->deskripsi }}</p>
                    <p class="give-review" onclick="event.stopPropagation(); openReviewPopup()">berikan ulasan …</p>
                </article>
            @endforeach
        </div>
    </section>

    <section id="privacy" class="content">
        <h2>Privacy Policy</h2>
        <p>Kami menjaga keamanan data Anda sesuai standar yang berlaku.</p>
    </section>

    <section id="contact" class="content">
        <h2>Contact</h2>
        <p>Silakan kirim pesan Anda melalui form di bawah:</p>

        <form style="max-width:500px; margin-top:20px;">
            <label>Nama</label><br>
            <input type="text" style="width:100%; padding:10px; margin:10px 0;"><br>

            <label>Email</label><br>
            <input type="email" style="width:100%; padding:10px; margin:10px 0;"><br>

            <label>Pesan</label><br>
            <textarea style="width:100%; height:120px; padding:10px;"></textarea><br>

            <button type="submit" class="review-btn">Kirim</button>
        </form>
    </section>

    <footer>© 2025 Critical Thinking News</footer>
@endsection
