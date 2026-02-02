<div class="messageForum mb-3">
            <div class="row headerMessageF d-flex justify-content-between align-items-center">
                <div class="col-auto d-flex align-items-center">
                    <span class="text-dark"><?= htmlspecialchars($message['username']) ?></span>
                </div>
                <div class="col-auto text-end">
                    <small class="text-dark">
                        Le <?= date('d/m/Y', strtotime($message['date'])) ?> à <?= date('H:i', strtotime($message['date'])) ?>
                    </small>
                    <div class="d-flex mb-2 justify-content-end"> 
                    <?php if(isset($_SESSION['user']) && $_SESSION['user']['username'] === $message['username'] ): ?>
                    
                    <button type="button" class="btn btn-outline-secondary me-2 btn-messageF btn-edit" 
                            data-bs-toggle="modal"
                            data-bs-target="#editModal"
                            data-message-id="<?= htmlspecialchars($message['id']); ?>"
                            data-message-content="<?= htmlspecialchars($message['contenu']); ?>"
                            title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <form action="/deleteMessage.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id_message" value="<?= htmlspecialchars($message['id']); ?>">
                        <button type="submit" class="btn btn-outline-secondary me-2 btn-messageF" title="Supprimer" 
                                onclick="return confirm('Supprimer ce message ?');">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                        <?php endif; ?>
                        <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin' ||$_SESSION['user']['role'] == 'modo' ):  ?>
                               <form action="/deleteMessageAdmin.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id_message" value="<?= htmlspecialchars($message['id']); ?>">
                        <button type="submit" class="btn btn-outline-secondary me-2 btn-messageF" title="Supprimer en tant que Modération" 
                                onclick="return confirm('Supprimer le contenu du message & remplacer par un avertissement ?');">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                         <?php endif; ?>
                      <?php if(isset($_SESSION['user'])): ?>
                            <button type="button" 
                                    class="btn btn-outline-secondary btn-messageF btn-flag"
                                    data-bs-toggle="modal"
                                    data-bs-target="#signalModal"
                                    data-message-id="<?= htmlspecialchars($message['id']); ?>"
                                    title="Signaler">
                                <i class="bi bi-flag"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    
                </div>
            </div>
            <div class="row bodyMessageF">
                <p><?= nl2br(htmlspecialchars($message['contenu'])) ?></p>
            </div>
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
                <textarea name="contenu" class="form-control" id="modal-message-content" rows="5"><?=$message['contenu']?></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary text-white" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger text-white">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="signalModal" tabindex="-1" aria-labelledby="signalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="/signalMessage.php" method="POST" id="modal-signal-form">
        <div class="modal-header">
          <h5 class="modal-title" id="signalModalLabel">Signaler un message</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id_message" id="signal-id-message">
            <div class="mb-3">
                <label for="raison" class="form-label">Raison du signalement :</label>
                <textarea name="raison" id="raison" class="form-control" rows="3" required></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger">Signaler</button>
        </div>
      </form>
    </div>
  </div>
</div>
    