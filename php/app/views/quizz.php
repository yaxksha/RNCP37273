<?php 


?>


<div class="container contenu-main my-3 bg-light p-4 rounded">
  <h1 class="mb-4">Examen <?= ucfirst($typeKana) ?></h1>
  <p>Ici vous pouvez tester vos connaissances.</p>
  <div class="container my-4">
    <div>
      <form action="/cours/<?=$typeKana?>/quizz/start" method="POST">
        <h2>Choix du mode:</h2>
        <div class="mb-3">
          <input
            type="radio"
            class="btn-check"
            name="mode"
            value="qcm"
            id="qcm"
            autocomplete="off"
            checked
          />
          <label class="btn btn-outline-primary" for="qcm">
            QCM (Choix multiple)
          </label>
          <p class="text-muted">
            Vous aurez 4 choix pour chaque question. Vous devez trouver la
            bonne réponse.
          </p>
        </div>

        <div class="mb-3">
          <input
            type="radio"
            class="btn-check"
            name="mode"
            value="saisie"
            id="saisie"
            autocomplete="off"
          />
          <label class="btn btn-outline-secondary" for="saisie">
            Saisie Clavier
          </label>
          <p class="text-muted">
            Vous devrez trouver le romaji correspondant au caractère
            affiché.
          </p>
        </div>
        <h2>Choix des <?= ucfirst($typeKana) ?> :</h2>
        <div class="mb-3">
          <input
            type="checkbox"
            class="btn-check"
            name="categorie[]"
            value="base"
            id="base"
            autocomplete="off"
            checked
          />
          <label class="btn btn-outline-success" for="base">
            <?= ucfirst($typeKana)?> de base
          </label>
        </div>

        <div class="mb-3">
          <input
            type="checkbox"
            class="btn-check"
            name="categorie[]"
            value="dakuten"
            id="dakuten"
            autocomplete="off"
          />
          <label class="btn btn-outline-warning" for="dakuten">
            Dakuten
          </label>
        </div>

        <div class="mb-3">
          <input
            type="checkbox"
            class="btn-check"
            name="categorie[]"
            value="handakuten"
            id="handakuten"
            autocomplete="off"
          />
          <label class="btn btn-outline-info" for="handakuten">
            Handakuten
          </label>
        </div>

        <div class="mb-3">
          <input
            type="checkbox"
            class="btn-check"
            name="categorie[]"
            value="yoon"
            id="yoon"
            autocomplete="off"
          />
          <label class="btn btn-outline-danger" for="yoon"> Yōon </label>
        </div>
          

        <div class="d-flex justify-content-center">
          <button type="submit" class="btn btn-danger btn-lg my-3">
            Commencer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
