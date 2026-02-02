<?php
shuffle($listeKana);

$_SESSION['listeKana'] = $listeKana; 

?>

<div class="container contenu-main my-3 bg-light p-4 rounded">

<?php if (isset($mode) && $mode === 'qcm'): ?>
    <h1>Quizz QCM <?= ucfirst($typeKana) ?></h1>
    <p>Veuillez choisir la bonne réponse pour chaque question.</p>

    <form method="POST" action="/cours/<?= $typeKana; ?>/quizz/resultat">
        <input type="hidden" name="token" value="<?= htmlspecialchars($quiz_token) ?>">

        <?php foreach ($listeKana as $question): ?>
            <?php
                $bonneReponse = $question['romaji'];

                $autresRomaji = array_filter(
                    array_column($listeKana, 'romaji'),
                    fn($r) => $r !== $bonneReponse
                );

                $mauvaisesReponses = array_rand(array_flip($autresRomaji), 3);
                $propositions = array_merge([$bonneReponse], $mauvaisesReponses);

                shuffle($propositions);
            ?>
            
            <div class="card my-3 p-3 bg-dark">
                <h3 class="mb-3">Quel est le romaji de : <?= $question['kana']; ?> ?</h3>
                <input type="hidden" name="qcm[<?= $question['kana']; ?>]" value="">

                <?php foreach ($propositions as $proposition): ?>
                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="qcm[<?= $question['kana']; ?>]"
                            value="<?= $proposition; ?>"
                            id="<?= $question['kana'] . '_' . $proposition; ?>"
                        />
                        <label class="form-check-label" for="<?= $question['kana'] . '_' . $proposition; ?>">
                            <?= $proposition; ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-success btn-lg my-3">
                Valider mes réponses
            </button>
        </div>
    </form>

<?php elseif (isset($mode) && $mode === 'saisie'): ?>
    <h1>Quizz Saisie <?= ucfirst($typeKana) ?></h1>
    <p>Veuillez saisir le romaji correspondant au caractère affiché.</p>

    <form method="POST" action="/cours/<?= $typeKana; ?>/quizz/resultat">
            <input type="hidden" name="token" value="<?= htmlspecialchars($quiz_token) ?>">

        <?php foreach ($listeKana as $question): ?>
            <div class="card my-3 p-3 bg-dark">
                <h3 class="mb-3">Quel est le romaji de : <?= $question['kana']; ?> ?</h3>
                <div class="form-group">
                    <label for="saisie_<?= $question['kana']; ?>" class="text-light">Votre réponse :</label>
                    <input
                        type="text"
                        class="form-control"
                        name="saisie[<?= $question['kana']; ?>]"
                        id="saisie_<?= $question['kana']; ?>"
                        placeholder="Tapez le romaji ici"
                    >
                </div>
            </div>
        <?php endforeach; ?>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary btn-lg my-3">
                Valider mes réponses
            </button>
        </div>
    </form>
<?php else: ?>
    <p>Aucun mode de quiz sélectionné.</p>
<?php endif; ?>
</div>


