<!doctype html>
<html lang="en">

<?php require_once(__DIR__ . '/common/head.php'); ?>

<?php $navBase = base_url(); $navActive = 'tutorials'; ?>
<?php require_once(__DIR__ . '/common/header.php'); ?>

<section class="soon">
  <div class="wrap">
    <div class="inner">
      <?php if (session()->has('message')) : ?>
        <div class="flash" style="margin-bottom:24px;"><?= session('message') ?></div>
      <?php endif; ?>
      <div class="pill"><b></b> Coming soon</div>
      <h1 class="sora">Tutorials are<br><span class="grad">on the way.</span></h1>
      <p>This section is still being built. Check back soon for hands-on coding lessons and notes.</p>
      <div class="cta">
        <a class="btn btn-main" href="<?= base_url() ?>">Back home →</a>
        <button class="btn btn-glass" type="button" data-open-modal>Message me</button>
      </div>
    </div>
  </div>
</section>

<?php require_once(__DIR__ . '/common/footer.php'); ?>

</html>