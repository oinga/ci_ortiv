<?php
$navBase = $navBase ?? '';
$navActive = $navActive ?? 'home';
?>
<body>
<!--================ Header =================-->
<div class="wrap nav-wrap">
  <div class="nav" id="siteNav">
    <a class="brand" href="<?= $navBase ?>#home"><span class="logo">O</span> <span>ortiv<span style="color:#8b7bff">.com</span></span></a>
    <div class="navlinks">
      <a class="<?= $navActive === 'home' ? 'on' : '' ?>" href="<?= $navBase ?>#home">Home</a>
      <a href="<?= $navBase ?>#projects">Projects</a>
      <a href="<?= $navBase ?>#services">Services</a>
      <a href="<?= $navBase ?>#about">About</a>
      <a class="<?= $navActive === 'tutorials' ? 'on' : '' ?>" href="<?= base_url('tutorials') ?>">Tutorials</a>
    </div>
    <a class="btn btn-main navcta" href="<?= $navBase ?>#contact">Let's talk →</a>
    <button class="navtoggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</div>