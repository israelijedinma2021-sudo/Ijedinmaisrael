<?php get_header(); ?>

  <header>
    <h1>Egbokwu David Chimmapka</h1>
    <p class="role">Web Developer</p>
    <p class="intro">I build fast, responsive websites and web apps, and I care about my customers’ needs.</p>
    <a class="btn" href="#contact">Get in touch</a>
  </header>

  <section id="gallery">
    <h2>Behind the screen</h2>
    <div class="gallery">
      <figure><img src="<?php echo esc_url( get_theme_file_uri( 'images/writing-code.jpg' ) ); ?>" alt="Laptop showing Python code in a code editor with a terminal installing packages" width="736" height="1307" loading="lazy"><figcaption>Writing code</figcaption></figure>
      <figure><img src="<?php echo esc_url( get_theme_file_uri( 'images/problem-solving.jpg' ) ); ?>" alt="Monitor showing an accepted coding solution beside a notebook of hand-drawn tree diagrams" width="736" height="1308" loading="lazy"><figcaption>Solving problems</figcaption></figure>
    </div>
  </section>

  <section id="skills">
    <h2>Skills</h2>
    <ul class="skills">
      <li>HTML5</li><li>CSS3</li><li>JavaScript</li><li>React</li><li>Node.js</li><li>REST APIs</li><li>SQL and databases</li><li>Git and GitHub</li><li>Responsive design</li><li>Website hosting</li>
    </ul>
  </section>

  <section id="about">
    <h2>About</h2>
    <div class="about">
      <p>I'm a student of the University of Delta, Agbor (UNIDEL), studying Information and Communication Technology.</p>
      <p>I care about my customers’ needs, so I build every site around what they are trying to do.</p>
    </div>
  </section>

  <section id="contact" class="contact">
    <h2>Contact</h2>
    <a class="mail" href="mailto:bestdavid597@gmail.com">bestdavid597@gmail.com</a>
    <div class="links">
      <a href="tel:+2349065028705">+234 906 502 8705</a>
      <a href="https://wa.me/2349065028705">WhatsApp</a>
      <a href="#">GitHub</a>
      <a href="#">LinkedIn</a>
      <a href="#">Résumé (PDF)</a>
    </div>
  </section>

<?php get_footer(); ?>
