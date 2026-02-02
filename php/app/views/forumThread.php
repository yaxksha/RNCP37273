 <?php 



?>
   <div class="container contenu-main my-3 bg-light p-4 rounded">
        <h1><a href="/forum">Forum</a><span> > </span> <a href="/forum/<?= $thread['id_categorie']?>"><?= $categorie['categorie'] ?></a> <span>> <?= $thread['titre'] ?> </span> </h1>
      <ul>
    <?php if (!empty($listeMessages)) : ?>
    <?php foreach ($listeMessages as $message) :
      
       require('partials/forumMessage.html.php');
      ?>
        
    <?php endforeach; ?>
  <?php else: ?>
      <p>Aucun message pour ce thread.</p>
  <?php endif; ?>


              </ul>
        
          


          <div class="newThread border rounded">
            <?php
              if(isset($_SESSION['user'] )&& $_SESSION['user']['status']=='active'&& $thread['locked']== 0) : 
            ?>
            <form method="POST">

              <div class="mb-3 mt-3">
                <label for="messageThread">Nouveau message ：</label>

                <textarea
                  required
                  placeholder="Écrivez votre message..."
                  class="form-control"
                  rows="5"
                  id="contenu"
                  name="contenu"
                ></textarea>
              </div>

              <button type="submit" class="btn btn-danger text-light">
                Répondre
              </button>
            </form>
            <?php endif;
                        if(isset($_SESSION['user'] )&& $_SESSION['user']['status']=='banned') {
                          echo "Vous êtes banni, vous ne pouvez plus participer à l'activité du Forum";
                        }elseif($thread['locked']== 1){
                          echo 'Le Thread est verrouillé.';
                        }
            
            ?>
          </div>
              <?php if (
                  isset($_SESSION['user']) && (
                      $thread['id_user'] == $_SESSION['user']['id'] ||
                      $_SESSION['user']['role'] == "admin" ||
                      $_SESSION['user']['role'] == "modo"
                  )  && $thread['locked'] == 0
              ): ?>            
              <div>
                <form action="/lockThread.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_thread" value="<?= htmlspecialchars($thread['id']); ?>">
                    <button type="submit" class="btn btn-warning btn-sm mt-3 mlr-auto" 
                            onclick="return confirm('Voulez-vous vraiment verrouiller ce thread ?');">
                        Verrouiller le thread
                    </button>
                </form>
            </div>
          <?php endif; ?>
               <?php if (
                  isset($_SESSION['user']) && (
                      $thread['id_user'] == $_SESSION['user']['id'] ||
                      $_SESSION['user']['role'] == "admin" ||
                      $_SESSION['user']['role'] == "modo"
                  ) && $thread['locked'] == 1
              ): ?>            
              <div>
                <form action="/reOpenThread.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_thread" value="<?= htmlspecialchars($thread['id']); ?>">
                    <button type="submit" class="btn btn-warning btn-sm mt-3 mlr-auto" 
                            onclick="return confirm('Voulez-vous vraiment rouvrir ce thread ?');">
                        Ouvrir de nouveau le thread
                    </button>
                </form>
            </div>
          <?php endif; ?>

          </div>
        </div>
      </div>

