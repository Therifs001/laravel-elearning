<x-course-sidebar />
<x-course-pweb />

<!-- Main Content -->
<div class="main-content">
            <div class="card p-4">
                <h3>Pengertian HTML (Hypertext Markup Language) </h3>
                <p><b>Hypertext Markup Language (HTML)</b> adalah sebuah bahasa untuk menampilkan konten di web. HTML sendiri adalah bahasa pemrograman yang bebas, artinya tidak dimiliki oleh siapapun, pengembangannya dilakukan oleh banyak orang di banyak Negara dan bias dikatakan sebagai sebuah bahasa yang dikembangkan bersama-sama secara global.</p>
                <p>Sebuah dokumen HTML sendiri adalah dokumen teks yang dapat diedit oleh editor teks apapun. Dokumen HTML punya beberapa elemen yang dikelilingi oleh tag-teks yang dimulai dengan symbol < dan berakhir dengan sebuah symbol >.</p>
                <br>

                <p><b>1. Struktur Dasar HTML</b></p>
                <p>Elemen HTML dimulai dengan tag awal, yang diikuti dengan isi elemen dan tag akhir. Tag berakhir termasuksimbol / diikuti oleh tipe elemen, misalnya </HEAD>. Sebuah elemen HTML dapat bersarang di dalam elemen lainnya. Sebuah dokumen HTML standar terlihat seperti ini :</p>


                <div class="container mt-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <h5 class="card-title">Contoh Struktur Dasar HTML</h5>
                                <pre id="htmlCode" class="bg-light border-start border-success p-3 rounded">
                    &lt;!DOCTYPE html&gt;
                    &lt;html&gt;
                        &lt;head&gt;
                            &lt;title&gt;Judul Halaman&lt;/title&gt;
                        &lt;/head&gt;
                        &lt;body&gt;

                            &lt;h1&gt;Selamat Datang di HTML&lt;/h1&gt;
                            &lt;p&gt;Ini adalah paragraf dalam HTML.&lt;/p&gt;

                        &lt;/body&gt;
                    &lt;/html&gt;
                                </pre>
                                <button class="btn btn-dark mt-2" onclick="copyCode()">Salin</button>
                            </div>
                        </div>
                    </div>

                    <div class="container mt-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <p>maka hasilnya akan menampilkan seperti berikut.</p>
                                <img src="{{ asset('storage/images/selamat-datang-html.png') }}" alt="Avatar User">
                            </div>
                        </div>
                    </div>

                    <div class="container mt-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <h5 class="card-title">Keterangan</h5>
                                <ol>
                                    <li>Tag HTML secara default dimulai dari <code>&lt;HTML&gt;</code> dan diakhiri dengan <code>&lt;/HTML&gt;</code>.</li>
                                    <li>Tag <code>&lt;HEAD&gt; ... &lt;/HEAD&gt;</code> merupakan tag kepala sebelum badan. Tag kepala ini akan 
                                        terlebih dulu dieksekusi sebelum tag badan. Di dalam tag ini berisi tag <code>&lt;META&gt;</code> dan 
                                        <code>&lt;TITLE&gt;</code>. Tag <code>&lt;META&gt;</code> merupakan informasi atau header suatu dokumen HTML. 
                                        Atribut yang dimiliki oleh tag ini antara lain:
                                        <ul>
                                            <li><b>HTTP_EQUIV</b>, atribut ini berfungsi untuk menampilkan dokumen HTML secara otomatis dalam jangka waktu tertentu.</li>
                                            <li><b>CONTENT</b>, atribut ini berisi informasi tentang isi dokumen HTML yang akan dipanggil.</li>
                                            <li><b>NAME</b>, atribut ini merupakan identifikasi dari meta itu sendiri. Tag <code>&lt;META&gt;</code> dalam 
                                                suatu dokumen HTML boleh ada maupun tidak.</li>
                                        </ul>
                                    </li>
                                    <li>Tag <code>&lt;TITLE&gt; ... &lt;/TITLE&gt;</code> adalah tag judul. Sebaiknya setiap halaman web memiliki judul, 
                                        dan judul tersebut dituliskan di dalam <code>&lt;TITLE&gt; ... &lt;/TITLE&gt;</code>. Judul ini akan muncul dalam 
                                        title bar dari browser.</li>
                                    <li>Tag <code>&lt;BODY&gt; ... &lt;/BODY&gt;</code> adalah tag berisi konten dari suatu halaman web.</li>
                                </ol>
                            </div>
                        </div>
                    </div>





            </div>
        </div>
    </div>

    <x-course-footer />