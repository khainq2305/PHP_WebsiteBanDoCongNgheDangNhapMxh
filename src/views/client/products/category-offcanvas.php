<div class="offcanvas-body">
        <?php if (!empty($GLOBALS['category'])): ?>
            <?php foreach ($GLOBALS['category'] as $item): ?>
                <div class="offcanvas-inner">
                    <a href="?url=products&id=<?=$item['id']?>"><?= htmlspecialchars($item['name']) ?></a >
                    <pre></pre>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No categories available.</p>
        <?php endif; ?>
    </div>