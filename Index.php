<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator BMI Modern</title>

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CHART -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- LOADING -->
<div id="loading">
    <div class="spinner"></div>
</div>

<div class="container">

    <h1>
        <i class="fa-solid fa-heart-pulse"></i>
        Kalkulator BMI
    </h1>

    <p class="subtitle">
        Hitung Berat Badan Anda Menggunakan Aplikasi BMI 
    </p>

    <!-- DARK MODE BUTTON -->
    <button class="dark-btn" onclick="darkMode()">
        🌙 Dark Mode
    </button>

    <!-- FORM -->
    <form method="POST" id="bmiForm">

        <div class="input-group">
            <label>Berat Badan (kg)</label>
            <input type="number" name="berat" id="berat" step="0.1" required>
        </div>

        <div class="input-group">
            <label>Tinggi Badan (cm)</label>
            <input type="number" name="tinggi" id="tinggi" step="0.1" required>
        </div>

        <button type="submit">
            <i class="fa-solid fa-calculator"></i>
            Hitung BMI
        </button>

    </form>

<?php

$bmiValue = 0;

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $berat = $_POST["berat"];
    $tinggi = $_POST["tinggi"];

    $bmi = $berat / pow(($tinggi / 100),2);

    $bmiValue = round($bmi,2);

    if($bmi < 18.5){
        $kategori = "Kurus";
        $warna = "kurus";
        $saran = "Perbanyak makanan bergizi dan protein.";
    }
    elseif($bmi <= 24.9){
        $kategori = "Normal";
        $warna = "normal";
        $saran = "Pertahankan pola hidup sehat.";
    }
    elseif($bmi <= 29.9){
        $kategori = "Gemuk";
        $warna = "gemuk";
        $saran = "Kurangi makanan berlemak dan olahraga.";
    }
    else{
        $kategori = "Obesitas";
        $warna = "obesitas";
        $saran = "Mulai hidup sehat dan rutin olahraga.";
    }

?>

    <!-- HASIL -->
    <div class="hasil <?php echo $warna; ?>">

        <h2>Hasil BMI</h2>

        <div class="bmi-number">
            <?php echo $bmiValue; ?>
        </div>

        <div class="kategori">
            <?php echo $kategori; ?>
        </div>

        <div class="saran">
            <?php echo $saran; ?>
        </div>

        <div class="progress-bar">
            <div 
                class="progress"
                style="width: <?php echo min($bmiValue * 2,100); ?>%">
            </div>
        </div>

    </div>

<?php } ?>

    <!-- CHART -->
    <canvas id="bmiChart"></canvas>

    <!-- HISTORY -->
    <div class="history">
        <h3>Riwayat BMI</h3>
        <ul id="historyList"></ul>
    </div>

</div>

<!-- TOAST -->
<div id="toast">
    BMI berhasil dihitung
</div>

<!-- JS -->
<script>

    const bmiValue = <?php echo $bmiValue ?: 0; ?>;

</script>

<script src="script.js"></script>

</body>
</html>
