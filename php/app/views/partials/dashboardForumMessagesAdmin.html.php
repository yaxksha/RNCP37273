<?php
$filters = [
    'thread' => $_GET['thread'] ?? '',
    'user'   => $_GET['user'] ?? '',
    'date'   => $_GET['date'] ?? ''
];
?>
<div class="table-responsive my-4">
    <p>Modération des messages du forum</p>
<form method="GET" action="/dashboard">
    <input type="hidden" name="gestionMessages" value="1">
    <div class="row g-2 mb-3">
        <div class="col">
            <input type="text" name="thread" class="form-control" placeholder="Filtrer par thread" value="<?= htmlspecialchars($filters['thread']) ?>">
        </div>
        <div class="col">
            <input type="text" name="user" class="form-control" placeholder="Filtrer par utilisateur" value="<?= htmlspecialchars($filters['user']) ?>">
        </div>
        <div class="col">
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($filters['date']) ?>">
        </div>
        <div class="col">
            <button type="submit" class="btn btn-danger">Filtrer</button>
        </div>
    </div>
</form>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-danger text-center">
            <tr>
                <th scope="col">Thread</th>
                <th scope="col">Auteur</th>
                <th scope="col">Contenu</th>
                <th scope="col">Date</th>
                <th scope="col">Modérer</th>
            </tr>
        </thead>
        <tbody class="bg-white text-center">
            <?php foreach ($allMessages as $message): ?>
                <tr>
                    <td>
                        <a href="/forum/<?= htmlspecialchars($message['id_categorie']) ?>/<?= htmlspecialchars($message['id_thread']) ?>">
                            <?= htmlspecialchars($message['titre']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($message['username']) ?></td>
                    <td><?= htmlspecialchars($message['contenu']) ?></td>
                    <td><?= htmlspecialchars($message['date']) ?></td>
                    <td>
                        <form action="/deleteMessageAdmin.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id_message" value="<?= htmlspecialchars($message['id']); ?>">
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
        </tbody>
    </table>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="/editMessage.php" method="POST" id="modal-edit-form">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Modifier le message</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id_message" id="modal-id-message">
            <div class="mb-3">
                <textarea name="contenu" class="form-control" id="modal-message-content" rows="5"></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>
