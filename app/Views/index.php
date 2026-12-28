<!doctype html>
<html lang="en">

<?php require_once(__DIR__ . '/common/head.php'); ?>

<?php $navBase = ''; $navActive = 'home'; ?>
<?php require_once(__DIR__ . '/common/header.php'); ?>

<!--================ Hero =================-->
<section id="home" class="hero">
  <div class="wrap hero-grid">
    <div>
      <?php if (session()->has('message')) : ?>
        <div class="flash"><?= session('message') ?></div>
      <?php elseif (session()->has('forwarding')) : ?>
        <div class="flash"><?= session('forwarding') ?></div>
      <?php endif; ?>
      <div class="pill"><b></b> Open to new projects · Atlanta, GA</div>
      <h1 class="sora">Software that<br>people <span class="grad">love to use.</span></h1>
      <p class="lead">I'm <strong style="color:var(--ink);font-weight:600">Ortiv Inga</strong>, a Software Engineer. I build full-stack apps, APIs and cloud systems for healthcare, education and the web.</p>
      <div class="cta">
        <a class="btn btn-main" href="<?= base_url('uploads/' . $cv) ?>" target="_blank">View my résumé <span>↗</span></a>
        <a class="btn btn-glass" href="#projects">Explore projects</a>
      </div>
      <div class="trust">
        <div class="avatars">
          <span style="background:#8b7bff">C#</span><span style="background:#4fe3c1">Py</span><span style="background:#ff9a7b">PHP</span><span style="background:#f2c15c">SQL</span>
        </div>
        <span>10+ years across the full stack</span>
      </div>
    </div>
    <div class="hero-card">
      <span class="orb o1"></span><span class="orb o2"></span>
      <div class="hero-photo">
        <img src="<?= base_url('assets/img/284n5478gv63b-04.jpg') ?>" alt="Ortiv Inga">
        <div class="card-info">
          <div><b>Ortiv Inga</b><small>Senior Applications Developer</small></div>
          <div class="badge"><b>10+</b><br>years</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!--================ Metrics =================-->
<div class="wrap metrics">
  <div class="metrics-grid">
    <div class="metric"><b class="grad">10+</b><span>Years of coding</span></div>
    <div class="metric"><b class="grad">46</b><span>Professional projects</span></div>
    <div class="metric"><b class="grad">32</b><span>Personal projects</span></div>
    <div class="metric"><b class="grad">100%</b><span>Backend focus</span></div>
  </div>
</div>

<!--================ Projects =================-->
<section id="projects">
  <div class="wrap">
    <div class="head">
      <div>
        <div class="eyebrow mono">// Selected work</div>
        <h2 class="sora">Recent <span class="grad">projects</span></h2>
      </div>
      <p>Open-source tools and teaching projects. Each one solves a real problem and teaches a real skill.</p>
    </div>
    <div class="bento">
      <a class="card c4" href="https://github.com/oinga/ECOMSILVER" target="_blank">
        <span class="glow g-violet"></span>
        <div class="top"><span class="chip">Education · Web app</span><span class="go">↗</span></div>
        <h3>ECOMSILVER Educational Project</h3>
        <p>A live web application that teaches students to apply the Software Development Life Cycle. Students plan, build and ship scalable software together.</p>
        <div class="tags"><span>SDLC</span><span>Web app</span><span>Team project</span></div>
      </a>
      <a class="card c2" href="https://github.com/oinga/my_tennis_club" target="_blank">
        <span class="glow g-mint"></span>
        <div class="top"><span class="chip">Django</span><span class="go">↗</span></div>
        <h3>Django Tutorial App</h3>
        <p>Hands-on Django lessons: models, views, templates and PostgreSQL.</p>
        <div class="tags"><span>Python</span><span>Django</span><span>PostgreSQL</span></div>
      </a>
      <a class="card c2" href="https://github.com/oinga/FastAPI" target="_blank">
        <span class="glow g-peach"></span>
        <div class="top"><span class="chip">FastAPI</span><span class="go">↗</span></div>
        <h3>FastAPI Playground</h3>
        <p>An independent project on fast routes, typed schemas and clean API design.</p>
        <div class="tags"><span>Python</span><span>FastAPI</span><span>REST</span></div>
      </a>
      <a class="card c2" href="https://github.com/oinga/Foodie-Catalog" target="_blank">
        <span class="glow g-violet"></span>
        <div class="top"><span class="chip">Capstone · Udacity</span><span class="go">↗</span></div>
        <h3>Restaurant Catalog</h3>
        <p>OAuth 2.0 sign-in, a Flask backend and SQLite storage for a menu manager.</p>
        <div class="tags"><span>Flask</span><span>OAuth 2.0</span><span>SQLite</span></div>
      </a>
      <a class="card c2" href="https://github.com/oinga/FlaskAPI" target="_blank">
        <span class="glow g-mint"></span>
        <div class="top"><span class="chip">Python · API</span><span class="go">↗</span></div>
        <h3>Flask API</h3>
        <p>An independent project built to explore and show what Flask can do.</p>
        <div class="tags"><span>Flask</span><span>REST</span></div>
      </a>
    </div>
  </div>
</section>

<!--================ Services =================-->
<section id="services" style="padding-top:20px">
  <div class="wrap">
    <div class="head">
      <div>
        <div class="eyebrow mono">// Services</div>
        <h2 class="sora">What I can <span class="grad">do for you</span></h2>
      </div>
      <p>End-to-end delivery, from the database up to the browser and out to the cloud.</p>
    </div>
    <div class="svc-grid">
      <div class="svc">
        <div class="ico i1"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.01M7 17h.01"/></svg></div>
        <h3>Backend Development</h3>
        <p>Server logic, API design and data access. Fast, secure and easy to maintain.</p>
      </div>
      <div class="svc">
        <div class="ico i2"><svg viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg></div>
        <h3>Database Management</h3>
        <p>A database-first approach: solid schemas, tuned queries and data you can trust.</p>
      </div>
      <div class="svc">
        <div class="ico i3"><svg viewBox="0 0 24 24"><path d="M7 18a4.5 4.5 0 0 1-.5-9 6 6 0 0 1 11.5 1.5A4 4 0 0 1 17.5 18H7z"/></svg></div>
        <h3>Cloud Computing</h3>
        <p>Deploy, scale and manage your cloud resources. Right-sized and cost-aware.</p>
      </div>
      <div class="svc">
        <div class="ico i4"><svg viewBox="0 0 24 24"><path d="M8 7H5a2 2 0 0 0-2 2v3M16 7h3a2 2 0 0 1 2 2v3M8 17H5a2 2 0 0 1-2-2v-3M16 17h3a2 2 0 0 0 2-2v-3"/><path d="M12 3v18"/></svg></div>
        <h3>Integrations</h3>
        <p>Connect APIs, third-party services and databases into one smooth system.</p>
      </div>
    </div>
  </div>
</section>

<!--================ About =================-->
<section id="about" style="padding-top:20px">
  <div class="wrap">
    <div class="head">
      <div>
        <div class="eyebrow mono">// About</div>
        <h2 class="sora">The person behind <span class="grad">the code</span></h2>
      </div>
    </div>
    <div class="about">
      <div class="about-card">
        <div class="quote">"My first coding job was a law firm website. It changed my whole career."</div>
        <p>I'm a Senior Applications Developer at Emory University's School of Medicine. I started on DOS 6.22 and moved forward to C#. Along the way I earned a Full Stack certificate from Udacity and a Master's in Information Technology from UoPeople.</p>
        <p>I still love to learn. That is why I study machine learning, mentor new developers and advise clients on data.</p>
      </div>
      <div class="now-card">
        <div class="eyebrow mono" style="margin:6px 0 2px">// What I'm up to</div>
        <div class="now-item"><span class="n" style="background:linear-gradient(135deg,#8b7bff,#5b45e0)">🧠</span><div><small>Independent study</small><h4>Machine Learning</h4><p>Writing and testing deep learning models with UoPeople classmates: Hidden Markov Models and transformer models.</p></div></div>
        <div class="now-item"><span class="n" style="background:linear-gradient(135deg,#4fe3c1,#1f9f86)">🤝</span><div><small>Volunteer work</small><h4>Mentoring</h4><p>Teaching HTML, Python and PHP basics to new developers, plus the frameworks and design ideas behind them.</p></div></div>
        <div class="now-item"><span class="n" style="background:linear-gradient(135deg,#ff9a7b,#e0603f)">📊</span><div><small>Client project</small><h4>Consulting</h4><p>Advising a healthcare client on analytics data, app integrations and better results for their clients.</p></div></div>
        <div class="now-item"><span class="n" style="background:linear-gradient(135deg,#f2c15c,#d18f1f)">⚙️</span><div><small>Toolbox</small><h4>C# · PHP · Python · SQL</h4><p>CodeIgniter 4, Django, Flask, FastAPI, Docker, Northflank and REST APIs.</p></div></div>
      </div>
    </div>
  </div>
</section>

<!--================ CTA =================-->
<div class="wrap cta-wrap" id="contact">
  <div class="cta-box">
    <div>
      <div class="eyebrow mono" style="color:#fff">// Contact</div>
      <h2 class="sora">Have an idea?<br>Let's build it.</h2>
      <p>Send a short message. I reply to every serious request.</p>
    </div>
    <div class="actions">
      <button class="btn btn-main" type="button" data-open-modal>Message me →</button>
      <a class="btn btn-glass" href="<?= base_url('uploads/' . $cv) ?>" target="_blank">View my résumé ↗</a>
    </div>
  </div>
</div>

<?php require_once(__DIR__ . '/common/footer.php'); ?>

</html>