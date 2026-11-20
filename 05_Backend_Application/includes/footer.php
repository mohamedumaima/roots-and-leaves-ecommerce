<?php
/**
 * Roots & Leaves – Shared Customer / Public Page Footer
 * Unit 09: Web Design and Development (Task 3 – P6)
 * Student: M L Umaima (ID: col62825)
 */

declare(strict_types=1);
$prefix = base_prefix();
?>
  </main>
  <footer class="site-footer">
    <p><strong>Roots &amp; Leaves Nursery &amp; Agro Equipment</strong> | Cash on Delivery islandwide (flat <?= e(format_lkr(DELIVERY_FEE_LKR)) ?>)</p>
    <p>HND Unit 09 Web Design &amp; Development – all products and customer accounts are fictional demonstration data.</p>
    <p>Support: 077-1234567 | hello@rootsandleaves.lk</p>
  </footer>
  <script src="<?= e($prefix) ?>js/app.js"></script>
</body>
</html>
