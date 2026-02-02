 <?php 


?>
   <div class="container contenu-main my-3 bg-light p-4 rounded">
        <h1><a href="/forum">Forum</a><span> > <?= $nomCategorie ?></span></h1>
      <ul>
    <?php 
                foreach($dataForum as $thread){
                  require('partials/forumThread.html.php');

                }
              
              
              ?>

              </ul>
        
          


            <div class="newThread border rounded">
                <?php
                  if(isset($_SESSION['user'] )&& $_SESSION['user']['status']=='active') : 
                 ?>
              <form method="POST">
                <h4>Nouveau Thread</h4>
                <input type="hidden" name="form_token" value="<?= htmlspecialchars($form_token) ?>">

                <div class="mb-3 mt-3">
                  <label for="titre" class="form-label">
                    Titre du nouveau sujet 
                  </label>
                  <input
                    required
                    type="text"
                    class="form-control w-50"
                    id="titre"
                    placeholder="Nom du sujet"
                    name="titre"
                  />
                </div>

                <div class="mb-3 mt-3">
                  <label for="contenu"
                    >Message：</label
                  >
                 
                  <textarea
                    required
                    placeholder="Premier message du thread ...."
                    class="form-control"
                    rows="5"
                    id="contenu"
                    name="contenu"
                  ></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                  Créer le nouveau sujet 
                </button>
              </form>
               <?php endif;
                        if(isset($_SESSION['user'] )&& $_SESSION['user']['status']=='banned') {
                          echo "Vous êtes banni, vous ne pouvez plus participer à l'activité du Forum";
                        }
            
            ?>
            </div>
          </div>
        </div>
      </div>