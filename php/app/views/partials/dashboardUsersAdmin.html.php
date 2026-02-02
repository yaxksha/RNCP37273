<div class="table-responsive my-4">
    <p>Gestion des utilisateurs</p>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-danger text-center">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nom d'utilisateur</th>
                <th scope="col">Rôle</th>
                <th scope="col">Statut</th>
                <th scope="col">Date d’inscription</th>
                <th scope="col">Dernière connexion</th>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <th scope="col">Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody class="bg-white text-center">
            <?php foreach ($allUsers as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>

                    <td>
                        <form action="/updateUserRole.php" method="POST" class="d-inline">
                            <input type="hidden" name="id_user" value="<?= htmlspecialchars($user['id']); ?>">
                            <select name="role" 
                                    class="form-select form-select-sm d-inline-block w-auto text-center"
                                    onchange="this.form.submit()"
                                    <?= $_SESSION['user']['role'] !== 'admin' ? 'disabled' : '' ?>>
                                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Utilisateur</option>
                                <option value="modo" <?= $user['role'] === 'modo' ? 'selected' : '' ?>>Modérateur</option>
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </form>
                    </td>

                    <td>
                        <form action="/updateUserStatus.php" method="POST" class="d-inline">
                            <input type="hidden" name="id_user" value="<?= htmlspecialchars($user['id']); ?>">
                            <select name="status" 
                                    class="form-select form-select-sm d-inline-block w-auto text-center"
                                    onchange="this.form.submit()"
                                    <?= !in_array($_SESSION['user']['role'], ['admin', 'modo']) ? 'disabled' : '' ?>>
                                <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Actif</option>
                                <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactif</option>
                                <option value="banned" <?= $user['status'] === 'banned' ? 'selected' : '' ?>>Banni</option>
                            </select>
                        </form>
                    </td>

                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                    <td><?= htmlspecialchars($user['last_login'] ?? '-') ?></td>

                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <td>
                            <form action="/deleteUser.php" method="POST" style="display:inline;">
                                <input type="hidden" name="id_user" value="<?= htmlspecialchars($user['id']); ?>">
                                <button type="submit" 
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
