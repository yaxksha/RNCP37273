      
            <div class="table-responsive my-4">
                 <p>Résultats de vos quizz récents</p>
              <table class="table table-bordered table-hover align-middle">
                
                 
                
                <thead class="table-danger text-center">
                  <tr>
                    <th scope="col">Date</th>
                    <th scope="col">Score</th>
                    <th scope="col">Kana</th>
                    <th scope="col">Catégorie(s)</th>
                    <th scope="col">Mode</th>
                    <th scope="col">Résultat</th>
                  </tr>
                </thead>
                <tbody class="bg-white">
                <?php foreach ($resultats as $resultat) :?>

                    <tr>
                         <td><?= $resultat['date_quiz']?></td>
                         <td><strong><?= $resultat['score']?> / <?= $resultat['total_questions'] ?></strong></td>
                         <td><?= $resultat['type_kana']?></td>
                         <td><?= $resultat['categorie']?></td>
                         <td><?= $resultat['mode']?></td>
                         <td>
                            <button 
                              class="btn btn-sm btn-outline-danger voir-resultat-btn" 
                              data-bs-toggle="modal" 
                              data-bs-target="#resultatModal"
                              data-resultats='<?= htmlspecialchars($resultat['reponses'] ?? '{}', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>'>
                              Voir
                            </button>
                         </td>
                    </tr>

                <?php endforeach ?>
                 
                </tbody>
              </table>
            <div class="modal fade" id="resultatModal" tabindex="-1" aria-labelledby="resultatModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="resultatModalLabel">Détails du quiz</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <p>Chargement...</p>
                        </div>
                    </div>
                </div>
            </div>
