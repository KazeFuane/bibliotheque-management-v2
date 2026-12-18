<?php
$summary=$pdo->query('SELECT COUNT(*) total,COUNT(DISTINCT auteur) authors,COUNT(DISTINCT genre) genres,COALESCE(SUM(prix),0) value FROM livres')->fetch(PDO::FETCH_ASSOC);
?>
<section class="dashboard-wrap"><div class="hero"><div><p class="eyebrow">Bienvenue dans votre bibliothèque</p><h2>Un monde d’histoires.<br>À portée de main.</h2><a class="btn" href="liste.php">Explorer ma collection &nbsp; ↗</a></div><div class="book-art" aria-hidden="true"><span>IMAGINER</span><span>DÉCOUVRIR</span><span>EXPLORER</span></div></div><div class="stats-grid"><?php foreach(['total'=>'Livres dans la collection','authors'=>'Voix & auteurs','genres'=>'Genres à explorer','value'=>'Valeur de la collection (€)'] as $key=>$label):?><div class="stat"><p><?=$label?></p><p><?=htmlspecialchars($summary[$key])?></p></div><?php endforeach;?></div></section>

