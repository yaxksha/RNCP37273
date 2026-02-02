
    <div class="container contenu-main my-3 bg-light p-4 rounded">
  <h1 class="mb-4">Kanji</h1>

  <section>
    <p>L'API utilisée : <a href="https://kanjiapi.dev/">https://kanjiapi.dev/</a></p>
  </section>

  <div class="container mt-4">
    <label for="grade">Grade :</label>
    <select id="grade" class="form-select w-auto d-inline-block ms-2">
      <?php for ($i = 1; $i <= 6; $i++): ?>
        <option value="<?= $i ?>"><?= "Grade $i" ?></option>
      <?php endfor; ?>
    </select>

    <div id="kanjiContainer" class="d-flex flex-wrap gap-3 mt-3">
      <!-- Les kanjis s'afficheront ici via JS -->
    </div>
  </div>
      <?php require_once('partials/sectionCommentaires.html.php'); ?>
</div>

<!-- Modale Bootstrap -->
<div class="modal fade" id="kanjiModal" tabindex="-1" aria-labelledby="kanjiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="kanjiModalLabel">Détails du Kanji</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <p>Chargement...</p>
      </div>
    </div>
  </div>
</div>