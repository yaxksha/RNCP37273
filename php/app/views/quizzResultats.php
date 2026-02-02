<?php 


?>

<div class="container contenu-main my-3 bg-light p-4 rounded">
    <h1>Résultats du Quiz <?=  ucfirst($typeKana) ?></h1>

    <?php if (!empty($resultats)): ?>
        <p>Voici vos résultats pour ce quiz :</p>
        <p>Catégorie : <?=$typeKana ?> </p>
        <p><?= $score?> / <?=$total?></p>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th><?= ucfirst($typeKana) ?></th>
                    <th>Votre Réponse</th>
                    <th>Bonne Réponse</th>
                    <th>Résultat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultats as $kana => $resultat): ?>
                    <tr>
                        <td><?= htmlspecialchars($kana); ?></td>
                        <td><?= htmlspecialchars($resultat['reponse']); ?></td>
                        <td><?= htmlspecialchars($resultat['romaji']); ?></td>
                        <td>
                            <?php if ($resultat['correct']): ?>
                                <span class="badge bg-success">Correct</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Incorrect</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="d-flex justify-content-center">
            <a href="/cours/<?=$typeKana?>/quizz" class="btn btn-primary btn-lg my-3">Reprendre un autre quiz</a>
        </div>

    <?php else: ?>
        <p>Il n'y a pas de résultats à afficher. Peut-être qu'une erreur s'est produite.</p>
    <?php endif; ?>
</div>


