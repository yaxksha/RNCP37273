<div class="table-responsive my-4">
    <p>Gestion des threads du forum</p>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-danger text-center">
            <tr>
                <th scope="col">Titre</th>
                <th scope="col">Catégorie</th>
                <th scope="col">Auteur</th>
                <th scope="col">Date de création</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white text-center">
            <?php foreach ($allThreads as $thread): ?>
                <tr>
                    <td>
                        <a href="/forum/<?= htmlspecialchars($thread['id_categorie']) ?>/<?= htmlspecialchars($thread['id']) ?>">
                            <?= htmlspecialchars($thread['titre']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($thread['categorie']) ?></td>
                    <td><?= htmlspecialchars($thread['username']) ?></td>
                    <td><?= htmlspecialchars($thread['date_creation']) ?></td>

                    <td>
                        <form 
                            action="<?= $thread['locked'] ? '/reOpenThread.php' : '/lockThread.php' ?>" 
                            method="POST" 
                            style="display:inline;">
                            <input type="hidden" name="id_thread" value="<?= htmlspecialchars($thread['id']); ?>">
                            <button type="submit" 
                                    class="btn btn-outline-secondary btn-sm"
                                    title="<?= $thread['locked'] ? 'Réouvrir le thread' : 'Verrouiller le thread'; ?>"
                                    onclick="return confirm('Voulez-vous vraiment <?= $thread['locked'] ? 'rouvrir' : 'verrouiller' ?> ce thread ?');">
                                <?php if ($thread['locked']): ?>
                                    <i class="bi bi-lock-fill text-danger"></i>
                                <?php else: ?>
                                    <i class="bi bi-unlock text-success"></i>
                                <?php endif; ?>
                            </button>
                        </form>

                        <form 
                            action="<?= $thread['pinned'] ? '/unpinThread.php' : '/pinThread.php' ?>" 
                            method="POST" 
                            style="display:inline;">
                            <input type="hidden" name="id_thread" value="<?= htmlspecialchars($thread['id']); ?>">
                            <button type="submit" 
                                    class="btn btn-outline-secondary btn-sm"
                                    title="<?= $thread['pinned'] ? 'Désépingler' : 'Épingler'; ?>"
                                    onclick="return confirm('Voulez-vous vraiment <?= $thread['pinned'] ? 'désépingler' : 'épingler' ?> ce thread ?');">
                                <?php if ($thread['pinned']): ?>
                                    <i class="bi bi-pin-angle-fill text-danger"></i>
                                <?php else: ?>
                                    <i class="bi bi-pin text-muted"></i>
                                <?php endif; ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
