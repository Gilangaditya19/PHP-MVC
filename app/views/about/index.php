<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman About Index</title>
</head>

<div class="container">

    <body>
        <h1>About Me</h1>
        <img src="<?= BASEURL; ?>/img/foto-gilang.png" alt="Gilang Aditya" class="rounded-circle shadow" height="100px" width="100px">
        <p>Hallo nama saya <?= $data['nama']; ?>, pekerjaan saya adalah seorang <?= $data['pekerjaan']; ?> </p>
    </body>
</div>

</html>