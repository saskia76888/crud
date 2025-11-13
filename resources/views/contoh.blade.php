<?php
// Data foto (bisa ganti dengan path file lokal atau link gambar sendiri)
$fotos = [
    ["src" => "https://picsum.photos/400/300?random", "caption" => "Foto 1"],
    ["src" => "https://picsum.photos/400/300?random=2", "caption" => "Foto 2"],
    ["src" => "https://picsum.photos/400/300?random=3", "caption" => "Foto 3"],
    ["src" => "https://picsum.photos/400/300?random=4", "caption" => "Foto 4"],
    ["src" => "https://picsum.photos/400/300?random=5", "caption" => "Foto 5"],
    ["src" => "https://picsum.photos/400/300?random=6", "caption" => "Foto 6"],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri Foto PHP</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-color: #f5f5f5;
      margin: 0;
    }
    .gallery {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      max-width: 900px;
      width: 100%;
    }
    .card {
      text-align: center;
      background: #fff;
      padding: 10px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      transition: transform 0.3s ease;
    }
    .card img:hover {
      transform: scale(1.05);
    }
    .card p {
      margin-top: 8px;
      font-size: 16px;
      font-weight: bold;
      color: #333;
    }
  </style>
</head>
<body>

  <div class="gallery">
    <?php foreach ($fotos as $foto): ?>
      <div class="card">
        <img src="<?= $foto['src']; ?>" alt="<?= $foto['caption']; ?>">
        <p><?= $foto['caption']; ?></p>
      </div>
    <?php endforeach; ?>
  </div>

</body>
</html>
