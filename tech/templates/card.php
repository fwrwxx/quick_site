<?php /** @var App\Model\Model $model */ ?>
<article class="border border-[#C8B6FE] rounded-xl p-4 bg-[#f0e5f7] shadow-sm hover:shadow-lg transition-shadow duration-300">
  <img 
    src="<?= htmlspecialchars($model->photoUrl(), ENT_QUOTES) ?>" 
    alt="<?= htmlspecialchars($model->name(), ENT_QUOTES) ?>" 
    class="w-full h-48 object-cover rounded-lg"
  >
  <h3 class="mt-3 font-semibold text-xl">
    <?= htmlspecialchars($model->name(), ENT_QUOTES) ?>, <?= $model->age() ?>
  </h3>
  <p class="mt-1 text-gray-600 text-sm">
    <?= htmlspecialchars($model->description(), ENT_QUOTES) ?>
  </p>
  <ul class="list-none mt-2 text-m text-gray-700 relative">
    <?php foreach ($model->services() as $s): ?>
      <li class="relative pl-2.5 mt-2">
        <span 
          class="absolute left-0 top-2.5 w-1.5 h-1.5 rounded-full"
          style="background-color: #8f74df;"
        ></span>
        <?= htmlspecialchars($s, ENT_QUOTES) ?>
      </li>
    <?php endforeach; ?>
  </ul>
</article>
