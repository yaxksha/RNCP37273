 <?php 

$i =1;
?>
 <div class="forum">

 
    <div   class="container contenu-main my-3 bg-light p-4 rounded">
          <h1>Forum</h1>
          <p class="">Bienvenue sur le forum.</p>
          <p>
            Soyez respectueux et bienveillants envers tous les utilisateurs. Nous
            hésiterons pas à sanctionner les utilisateurs avec des comportements
            néfastes à la communauté.
          </p>
          <?php foreach($dataForum as $categorie => $threads): ?>
            <div class="container bg-danger p-2">
            <div class="p-3 m-4 categorie-<?=$i?> border rounded">
              <h2 class="mb-2"><a href="/forum/<?=$i?>"><?= $categorie?></a></h2>
              <ul class="my-3 liste-sujets">
              <?php 
                foreach($threads as $thread){
                  require('partials/forumThread.html.php');

                }
              
              
              ?>

              </ul>
              </div>
              </div>
            <?php $i++; ?>
         <?php endforeach; ?>
              

          </div>
        </div>
      </div>