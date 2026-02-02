<?php 
var_dump($_POST);
?>


<div class="table-responsive my-4">
    <p>Modération des messages signalés</p>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-danger text-center">
            <tr>
                <th scope="col">Auteur du message</th>
                <th scope="col">Contenu du message</th>
                <th scope="col">Raison du signalement</th>
                <th scope="col">Signalé par</th>
                <th scope="col">Date du signalement</th>
                <th scope="col">Statut</th>
                <th scope="col">Modération</th>
            </tr>
        </thead>

        <tbody class="bg-white text-center">
            <?php if (!empty($allMessagesSignales)): ?>
                <?php

                    
                    foreach ($allMessagesSignales as $signalement): ?>
                    <tr>
                        <td><?= htmlspecialchars($signalement['auteur_message']) ?></td>
                        <td class="text-start"><?= nl2br(htmlspecialchars($signalement['message_contenu'])) ?></td>
                        <td><?= htmlspecialchars($signalement['raison_signalement']) ?></td>
                        <td><?= htmlspecialchars($signalement['utilisateur_signalement']) ?></td>
                        <td><?= htmlspecialchars($signalement['date_signalement']) ?></td>
                        <td>
                            <form method="POST" action="/updateSignalementStatut.php" class="d-inline">
                                <input type="hidden" name="id_signalement" value="<?= htmlspecialchars($signalement['signalement_id']) ?>">
                                <select name="statut" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="en_attente" <?= $signalement['statut_signalement'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                    <option value="traité" <?= $signalement['statut_signalement'] === 'traité' ? 'selected' : '' ?>>Traité</option>
                                    <option value="refusé" <?= $signalement['statut_signalement'] === 'refusé' ? 'selected' : '' ?>>Refusé</option>
                                </select>
                            </form>
                        </td>
                        <td>
                        <form action="/deleteMessageAdmin.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id_message" value="<?= htmlspecialchars($signalement["message_id"]); ?>">
                            <button type="submit" 
                                    class="btn btn-outline-secondary me-2 btn-messageF" 
                                    title="Supprimer en tant que modération"
                                    onclick="return confirm('Supprimer le contenu du message et le remplacer par un avertissement ?');">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Aucun message signalé pour le moment.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
