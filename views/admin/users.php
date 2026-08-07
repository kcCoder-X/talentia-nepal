<?php use Talentia\Csrf; /** @var array $users */ ?>
<h1>Users</h1>
<table>
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Videos</th><th>Joined</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= (int)$u['id'] ?></td>
        <td><a href="/profile/<?= (int)$u['id'] ?>"><?= e($u['name']) ?></a></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e($u['role']) ?></td>
        <td><?= (int)$u['videos_count'] ?></td>
        <td><?= e(date('Y-m-d', strtotime($u['created_at']))) ?></td>
        <td><?= (int)$u['is_banned'] === 1 ? '<span class="pill danger">Banned</span>' : '<span class="pill ok">Active</span>' ?></td>
        <td class="actions">
          <?php if ($u['role'] !== 'admin'): ?>
            <form method="post" action="/admin/users/<?= (int)$u['id'] ?>/ban" class="inline"><?= Csrf::field() ?><button class="btn btn-ghost"><?= (int)$u['is_banned'] === 1 ? 'Unban' : 'Ban' ?></button></form>
            <form method="post" action="/admin/users/<?= (int)$u['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete this user permanently?')"><?= Csrf::field() ?><button class="btn btn-ghost danger">Delete</button></form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
