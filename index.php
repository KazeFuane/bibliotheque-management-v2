<?php include 'config.php'; ?>
<?php $statsgenre = $pdo->query("SELECT genre, COUNT(*) AS total FROM livres GROUP BY genre")->fetchAll(PDO::FETCH_ASSOC); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Bibliothèque</title>
<?php include 'ui.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header>
<h1>Gestion de Bibliothèque</h1>
<nav>
  <a href="index.php">Accueil</a>
  <a href="ajouter.php">Ajouter un livre</a>
  <a href="liste.php">Liste des livres</a>
  <a href="logout.php">Déconnexion</a>
</nav>
</header>

<?php include 'dashboard.php'; ?><div class="container">
<h2>Les tendances de votre collection</h2>
<p>Un aperçu des univers qui composent votre bibliothèque.</p>
</div>
<div class="chart-wrap">
<canvas id="chartgenre" ></canvas>
</div>

<script>
new Chart(document.getElementById("chartgenre"), {
    type: "bar",
    data: {
        labels: <?= json_encode(array_column($statsgenre, 'genre')) ?>,
        datasets: [{
            label: "Nombre",
            data: <?= json_encode(array_column($statsgenre, 'total')) ?>,
            backgroundColor: ["#1b6554", "#89ab84", "#c8d6ab", "#e9b69b", "#98aab8", "#537e68", "#d7cfb1"]
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true, ticks: {precision: 0}, grid: {color: "#e5ebe2"}}, x: {grid: {display: false}}} }
});
</script>


</body>
</html>


