

<hr>
  <div class="sectionCommentaires">
        <?php if(empty($commentaires)){  ?> 
            <p>Aucun commentaire posté.</p>
        
    <?php }else{
        foreach($commentaires as $commentaire){ ?>
        
        <div class="commentaire">
    

            <small>Publié par <?=$commentaire['username'] ?> le <?=$commentaire['date'] ?> </small>
            <div class="bodyCommentaire">
            <p>
                <?=$commentaire['contenu'] ?>
            </p>
      </div>
    </div>
        <?php }  ?>


    <?php } 
    
    
    if(isset($_SESSION['user'])){ ?>

    <form action="/cours/<?=$page?>" method="post">
      <div class="mb-3 mt-3">
        <label for="commentContent">Nouveau commentaire：</label>
        <textarea
          required
          placeholder="Écrivez un commentaire"
          class="form-control"
          rows="4"
          id="contenu"
          name="contenu"
        ></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Publier</button>
    </form>

<?php
    }else{
     echo("Vous devez être connecter pour poster un commentaire.");   
    }?>
    
            

  </div>