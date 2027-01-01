<h1 style="margin:0 0 18px;">Registered Users</h1>
<div class="table-wrap">
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Mobile</th><th>Role</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><strong><?= e($u['full_name']) ?></strong></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['mobile']) ?></td>
          <td><span class="badge badge-confirmed"><?= e($u['role']) ?></span></td>
          <td><?= $u['is_blocked'] ? '<span class="badge badge-cancelled">Blocked</span>' : '<span class="badge badge-delivered">Active</span>' ?></td>
          <td>
            <?php if ((int)$u['id'] !== Auth::id()): ?>
              <form action="/admin/users/toggle-block" method="POST">
                <?= CSRF::field() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <button type="submit" class="btn btn-outline btn-sm"><?= $u['is_blocked'] ? 'Unblock' : 'Block' ?></button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
