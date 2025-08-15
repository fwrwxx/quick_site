<?php /** @var App\Model\Model[] $models */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Technical Task</title>
  <link rel="icon" type="image/x-icon" href="/assets/logo.svg">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fff3ff] text-gray-800">
  <?php include __DIR__ . '/header.php'; ?>
  <main class="px-6 ml-20 mr-20 shadow-lg p-7 bg-[#fef3ff] mt-6 rounded-[1vw]">
    <h2 class="text-2xl font-bold">Profiles</h2>
    <section class="grid gap-4 mt-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
      <?php foreach ($models as $model): ?>
        <?php $m = $model; include __DIR__ . '/card.php'; ?>
      <?php endforeach; ?>
    </section>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
