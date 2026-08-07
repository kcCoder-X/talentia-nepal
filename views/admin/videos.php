<?php use Talentia\Csrf; /** @var array $videos */ ?>
<h1>Videos</h1>
<table>
  <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Views</th><th>Uploaded</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($videos as $v): ?>
      <tr>
        <td><?= (int)$v['id'] ?></td>
        <td><a href="/video/<?= (int)$v['id'] ?>"><?= e($v['title']) ?></a></td>
        <td><?= e($v['author']) ?></td>
        <td><?= (int)$v['views'] ?></td>
        <td><?= e(date('Y-m-d', strtotime($v['created_at']))) ?></td>
        <td><form method="post" action="/admin/videos/<?= (int)$v['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete video?')"><?= Csrf::field() ?><button class="btn btn-ghost danger">Delete</button></form></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
