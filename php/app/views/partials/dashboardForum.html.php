      <?php
    
      ?>
            <div class="table-responsive my-4">
                 <h2>Vos messages sur forum</h2>
              <table class="table table-bordered table-hover align-middle">
                
                 
                
                <thead class="table-danger text-center">
                  <tr>
                    <th scope="col">Thread</th>
                    <th scope="col">Contenu</th>
                    <th scope="col">Date</th>
                    <th scope="col">Éditer</th>
                    <th scope="col">Supprimer</th>

                  </tr>
                </thead>
                <tbody class="bg-white">
                <?php foreach ($messages as $message) :?>
      <?php
      ?>
                    <tr>
                         <td><a href="/forum/<?=$message['id_categorie']?>/<?=$message['id_thread']?>"><?= $message['titre']?></a></td>
                         <td><?= $message['contenu']?></td>
                         <td><?= $message['date']?></td>
                         <td><button type="button" class="btn btn-outline-secondary me-2 btn-messageF btn-edit" 
                            data-bs-toggle="modal"
                            data-bs-target="#editModal"
                            data-message-id="<?= htmlspecialchars($message['id']); ?>"
                            data-message-content="<?= htmlspecialchars($message['contenu']); ?>"
                            title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </button></td>
                         <td> <form action="/deleteMessage.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id_message" value="<?= htmlspecialchars($message['id']); ?>">
                        <button type="submit" class="btn btn-outline-secondary me-2 btn-messageF" title="Supprimer" 
                                onclick="return confirm('Supprimer ce message ?');">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form></td>

                    </tr>

                <?php endforeach ?>
                 
                </tbody>
              </table>
  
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
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>
