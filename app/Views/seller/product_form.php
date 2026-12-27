<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section><h1><?= e($title) ?></h1>
<form method="post" enctype="multipart/form-data" class="form" action="<?= url($pr ? '/seller/products/' . $pr['id'] . '/edit' : '/seller/products/new') ?>"><?= csrf_field() ?>
  <label>Название<input name="title" value="<?= e($pr['title'] ?? ($_POST['title'] ?? '')) ?>" required minlength="3" maxlength="160"></label>
  <label>Категория<select name="category_id" required><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"<?= (int)($pr['category_id'] ?? 0) === $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></label>
  <div class="row"><label>Цена, ₽<input name="price" type="number" step="0.01" min="0.01" value="<?= e($pr['price'] ?? ($_POST['price'] ?? '')) ?>" required></label>
  <label>Количество<input name="stock" type="number" min="0" value="<?= e($pr['stock'] ?? ($_POST['stock'] ?? 1)) ?>" required></label></div>
  <label>Описание<textarea name="description" rows="7" required><?= e($pr['description'] ?? ($_POST['description'] ?? '')) ?></textarea></label>
  <label>Фото (JPG, PNG или WebP до 2 МБ)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
  <label class="inl"><input type="checkbox" name="is_active" value="1"<?= !$pr || $pr['is_active'] ? ' checked' : '' ?>> Показывать в каталоге</label>
  <button class="btn">Сохранить</button>
</form></section></div>
