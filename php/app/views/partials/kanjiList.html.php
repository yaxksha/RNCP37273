    <div class="d-flex flex-wrap gap-3">
      <?php if (!empty($kanjis)): ?>
        <?php foreach ($kanjis as $kanji): ?>
          <span class="kanji btn btn-outline-danger" data-kanji="<?= htmlspecialchars($kanji) ?>">
            <?= htmlspecialchars($kanji) ?>
          </span>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Aucun kanji trouvé pour ce niveau.</p>
      <?php endif; ?>
    </div>
  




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
