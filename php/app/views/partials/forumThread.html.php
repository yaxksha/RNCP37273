          <?php 
            $threadInfo = $thread['thread'];
            $lastMessage = $thread['dernier_message'];

            $id = $threadInfo['id'];
            $id_categorie = $threadInfo['id_categorie'];
            $titre = $threadInfo['titre'];
            $auteur = $threadInfo['username'];
            $date_creation = $threadInfo['date_creation'];

            $dernier_posteur = $lastMessage['username'];
            $date_dernier_message = $lastMessage['date'];
            $contenu = $lastMessage['contenu'];

            $isPinned = (int)$threadInfo['pinned'] === 1;
            $isLocked = (int)$threadInfo['locked'] === 1;
          ?>
          <li class="text-danger border rounded sujet-<?=$id_categorie?> my-2">
            <div class="my-3 p-3 blocSujet border rounded">
            <h4>
              <a href="/forum/<?= $id_categorie ?>/<?= $id ?>">
                <?= htmlspecialchars($titre) ?>
              </a>
              <?php if ($isPinned): ?>
                <span class="badge bg-warning text-dark ms-2">Épinglé</span>
              <?php endif; ?>
              <?php if ($isLocked): ?>
                <span class="badge bg-secondary ms-2">Verrouillé</span>
              <?php endif; ?>
          </h4>
              <p class="text-muted">
                Créé par 
                <a href="profil.php?user=<?= urlencode($auteur) ?>">
                  <strong><?= htmlspecialchars($auteur) ?></strong>
                </a> 
                le <?= htmlspecialchars($date_creation) ?>
              </p>
              <p class="text-muted">
                Dernier message par 
                <strong><?= htmlspecialchars($dernier_posteur) ?></strong> 
                le <?= htmlspecialchars($date_dernier_message) ?>
              </p>
                  <?= nl2br(htmlspecialchars(mb_strimwidth($contenu, 0, 100, '…'))) ?>
            </div>
          </li>
          