<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

    <!-- Judul Halaman -->
    <h1 class="text-center mb-5">Aktor</h1>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <!-- Card 1 -->
        <div class="col">
            <div class="card h-100">
                <img src="{{ asset('img/jh.jpg') }}" class="card-img-top" alt="Aktor 1" style="width:600px; height:600px; object-fit:cover; margin:auto;">
                <div class="card-body text-center">
                    <h5 class="card-title">jaehyun</h5>
                    <p class="card-text">Deskripsi singkat tentang idola 1.</p>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col">
            <div class="card h-100">
                <img src="{{ asset('img/aktor.jpg') }}" class="card-img-top" alt="Aktor 2" style="width:600px; height:600px; object-fit:cover; margin:auto;">
                <div class="card-body text-center">
                    <h5 class="card-title">lee junyoung</h5>
                    <p class="card-text">Deskripsi singkat tentang idola 2.</p>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col">
            <div class="card h-100">
                <img src="{{ asset('img/dongwook.jpg') }}" class="card-img-top" alt="Aktor 3" style="width:600px; height:600px; object-fit:cover; margin:auto;">
                <div class="card-body text-center">
                    <h5 class="card-title">lee dongwook</h5>
                    <p class="card-text">Deskripsi singkat tentang idola 3.</p>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="col">
            <div class="card h-100">
                <img src="{{ asset('img/yoona.jpg') }}" class="card-img-top" alt="Aktor 4" style="width:600px; height:600px; object-fit:cover; margin:auto;">
                <div class="card-body text-center">
                    <h5 class="card-title">yoona</h5>
                    <p class="card-text">Deskripsi singkat tentang idola 4.</p>
                </div>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="col">
            <div class="card h-100">
                <img src="{{ asset('img/ji changwook.jpg') }}" class="card-img-top" alt="Aktor 5" style="width:600px; height:600px; object-fit:cover; margin:auto;">
                <div class="card-body text-center">
                    <h5 class="card-title">ji changwook</h5>
                    <p class="card-text">Deskripsi singkat tentang idola 5.</p>
                </div>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="col">
            <div class="card h-100">
                <img src="{{ asset('img/jokki.jpg') }}" class="card-img-top" alt="Aktor 6" style="width:600px; height:600px; object-fit:cover; margin:auto;">
                <div class="card-body text-center">
                    <h5 class="card-title">lee jehoon</h5>
                    <p class="card-text">Deskripsi singkat tentang idola 6.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
