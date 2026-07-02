<?php
$pager->setSurroundCount(2);
?>

<div class="flex justify-center mt-6 space-x-2">
    <!-- Previous button -->
    <?php if ($pager->hasPrevious()) : ?>
        <a href="<?= $pager->getPrevious() ?>"
            class="px-3 py-1 rounded-md bg-gray-700 text-gray-300 hover:bg-gray-600 transition">
            ‹
        </a>
    <?php else : ?>
        <span class="px-3 py-1 rounded-md bg-gray-800 text-gray-600 cursor-not-allowed">
            ‹
        </span>
    <?php endif; ?>

    <!-- Number links -->
    <?php foreach ($pager->links() as $link) : ?>
        <a href="<?= $link['uri'] ?>"
            class="px-4 py-2 rounded-md text-sm font-medium transition
            <?= $link['active']
                ? 'bg-green-500 text-white shadow-md'
                : 'bg-gray-700 text-gray-300 hover:bg-gray-600' ?>">
            <?= $link['title'] ?>
        </a>
    <?php endforeach; ?>

    <!-- Next button -->
    <?php if ($pager->hasNext()) : ?>
        <a href="<?= $pager->getNext() ?>"
            class="px-3 py-1 rounded-md bg-gray-700 text-gray-300 hover:bg-gray-600 transition">
            ›
        </a>
    <?php else : ?>
        <span class="px-3 py-1 rounded-md bg-gray-800 text-gray-600 cursor-not-allowed">
            ›
        </span>
    <?php endif; ?>
</div>
