<form action="/etudiants/<?php echo (int)$e['id']; ?>/delete" method="post" onsubmit="return confirm('Supprimer ?');">
  <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
  <button type="submit" class="contrast">Supprimer</button>
</form>