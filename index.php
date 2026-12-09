<?php
/**
 * Menuja publike. Çdo gjë (kategoritë dhe artikujt) lexohet nga MySQL,
 * prandaj ndryshimet e bëra në panel shfaqen këtu menjëherë.
 */
require __DIR__ . '/includes/bootstrap.php';

header('Cache-Control: no-cache, must-revalidate');

$sections = [];
$dbError  = false;

try {
    $rows = db()->query(
        'SELECT c.id AS category_id, c.name AS category_name,
                i.id, i.name, i.description, i.price
           FROM categories c
           INNER JOIN menu_items i ON i.category_id = c.id
          ORDER BY c.id ASC, i.id ASC'
    )->fetchAll();

    foreach ($rows as $row) {
        $cid = (int) $row['category_id'];
        if (!isset($sections[$cid])) {
            $sections[$cid] = ['name' => $row['category_name'], 'items' => []];
        }
        $sections[$cid]['items'][] = $row;
    }
} catch (PDOException $ex) {
    error_log('[menu-digjitale] ' . $ex->getMessage());
    $dbError = true;
}

$cssVersion = (int) @filemtime(__DIR__ . '/assets/css/style.css');
$jsVersion  = (int) @filemtime(__DIR__ . '/assets/js/script.js');
$tagline    = defined('SITE_TAGLINE') ? SITE_TAGLINE : '';
?>
<!doctype html>
<html lang="sq">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menuja | <?= e(SITE_NAME) ?></title>
  <meta name="description" content="Menuja digjitale e <?= e(SITE_NAME) ?>. <?= e($tagline) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Young+Serif&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= $cssVersion ?>">
</head>
<body>
  <header class="hero">
    <div class="hero__inner">
      <div class="hero__text">
        <p class="hero__kicker" data-rise style="--i:0">Menuja</p>
        <h1 class="hero__title" data-rise style="--i:1"><?= e(SITE_NAME) ?></h1>
        <?php if ($tagline !== ''): ?>
          <p class="hero__tagline" data-rise style="--i:2"><?= e($tagline) ?></p>
        <?php endif; ?>
        <?php if ($sections): ?>
          <a class="hero__cta" href="#menu" data-rise style="--i:3">Shiko menunë</a>
        <?php endif; ?>
      </div>

      <svg class="hero__arch" viewBox="0 0 240 280" role="img" aria-label="Furrë druri me zjarr">
        <path class="arch-line" pathLength="1" d="M18 270 V120 A102 102 0 0 1 222 120 V270" />
        <path class="arch-line arch-line--inner" pathLength="1" d="M52 270 V126 A68 68 0 0 1 188 126 V270" />
        <path class="arch-flame" pathLength="1" d="M120 252 C92 244 82 214 100 186 C104 202 114 206 120 198 C118 182 126 164 138 152 C140 178 166 190 158 220 C154 238 140 250 120 252 Z" />
        <path class="arch-line" pathLength="1" d="M0 270 H240" />
      </svg>
    </div>
  </header>

  <?php if ($dbError): ?>
    <main class="menu menu--empty">
      <p class="notice">Menuja nuk mund të ngarkohet tani. Provo përsëri pas pak.</p>
    </main>
  <?php elseif (!$sections): ?>
    <main class="menu menu--empty">
      <p class="notice">Menuja po përgatitet. Kthehu së shpejti.</p>
    </main>
  <?php else: ?>
    <nav class="catnav" aria-label="Kategoritë e menusë">
      <div class="catnav__inner">
        <?php foreach ($sections as $cid => $section): ?>
          <a href="#kategoria-<?= (int) $cid ?>"><?= e($section['name']) ?></a>
        <?php endforeach; ?>
      </div>
    </nav>

    <main class="menu" id="menu">
      <?php foreach ($sections as $cid => $section): ?>
        <section class="course" id="kategoria-<?= (int) $cid ?>" aria-labelledby="titulli-<?= (int) $cid ?>">
          <h2 class="course__title" id="titulli-<?= (int) $cid ?>"><?= e($section['name']) ?></h2>
          <ul class="dishes">
            <?php foreach ($section['items'] as $item): ?>
              <li class="dish">
                <div class="dish__row">
                  <h3 class="dish__name"><?= e($item['name']) ?></h3>
                  <span class="dish__leader" aria-hidden="true"></span>
                  <span class="dish__price"><?= e(format_price($item['price'])) ?></span>
                </div>
                <?php if ($item['description'] !== ''): ?>
                  <p class="dish__desc"><?= e($item['description']) ?></p>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
    </main>
  <?php endif; ?>

  <footer class="footer">
    <div class="footer__inner">
      <div>
        <p class="footer__name"><?= e(SITE_NAME) ?></p>
        <?php if ($tagline !== ''): ?><p class="footer__muted"><?= e($tagline) ?></p><?php endif; ?>
      </div>
      <div>
        <?php if (defined('SITE_HOURS')): ?><p><?= e(SITE_HOURS) ?></p><?php endif; ?>
        <?php if (defined('SITE_ADDRESS')): ?><p><?= e(SITE_ADDRESS) ?></p><?php endif; ?>
        <?php if (defined('SITE_PHONE')): ?><p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></p><?php endif; ?>
      </div>
      <div class="footer__legal">
        <p class="footer__muted">Çmimet janë në euro (€).</p>
        <p><a href="admin/login.php">Paneli i adminit</a></p>
      </div>
    </div>
  </footer>

  <script src="assets/js/script.js?v=<?= $jsVersion ?>"></script>
</body>
</html>
