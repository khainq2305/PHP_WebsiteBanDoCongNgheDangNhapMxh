<div class="offcanvas-body">
        <?php if (!empty($categoryData)): ?>
            <?php foreach ($categoryData as $item): ?>
                <div class="offcanvas-inner">
                    <a href="#"><?= htmlspecialchars($item['name']) ?></a >
                    <pre></pre>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No categories available.</p>
        <?php endif; ?>
    </div>