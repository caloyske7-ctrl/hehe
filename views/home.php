<section class="landing-hero">
  <div class="landing-copy">
    <p class="eyebrow">Inter-island booking made simple</p>
    <h1>Fly local. <span>Book your seat.</span></h1>
    <p class="lead">From quick island hops to planned getaways, Lakbay Flights helps you find a route, choose the exact seat you want, and track your booking request in one place.</p>
    <div class="hero-actions">
      <a class="btn sun" href="/flights#search">Find a flight</a>
      <a class="btn ghost" href="<?= $user ? '/my-bookings' : '/register' ?>"><?= $user ? 'View my bookings' : 'Create free account' ?></a>
    </div>
    <div class="hero-stats">
      <div class="stat"><b><?= count($flights) ?></b><span>Flights available</span></div>
      <div class="stat"><b><?= $capacity ?></b><span>Seats per plane</span></div>
      <div class="stat"><b>2</b><span>Seat classes</span></div>
    </div>
    <p class="mut hero-note">Tip: Business Class seats are in the front rows and can be priced higher by the admin.</p>
  </div>
  <div class="landing-visual" aria-hidden="true">
    <div class="plane-art">
      <div class="plane-art-body">
        <div class="plane-art-window"></div>
        <div class="plane-art-wing left"></div>
        <div class="plane-art-wing right"></div>
        <div class="plane-art-tail"></div>
        <div class="plane-art-seats">
          <span class="pseat biz"></span><span class="pseat biz"></span><span class="pseat"></span><span class="pseat"></span>
          <span class="pseat biz"></span><span class="pseat biz"></span><span class="pseat sel"></span><span class="pseat"></span>
          <span class="pseat"></span><span class="pseat"></span><span class="pseat"></span><span class="pseat taken"></span>
          <span class="pseat"></span><span class="pseat sel"></span><span class="pseat"></span><span class="pseat taken"></span>
        </div>
      </div>
      <div class="cloud c1"></div><div class="cloud c2"></div>
      <div class="float-badge b1">&#9992; Real seat selection</div>
      <div class="float-badge b2">&#10004; Admin-approved booking</div>
    </div>
  </div>
</section>

<section class="trust-strip card">
  <div class="trust-item"><b>Simple</b><span>Search, pick, request</span></div>
  <div class="trust-item"><b>Transparent</b><span>See seat class &amp; total price</span></div>
  <div class="trust-item"><b>Local</b><span>Built for Philippine routes</span></div>
  <div class="trust-item"><b>In control</b><span>Track status in My Bookings</span></div>
</section>

<section class="features">
  <div class="feature card"><div class="feature-icon">&#128506;</div><h3>Search routes</h3><p class="mut">Find flights by origin, destination, and date in seconds.</p></div>
  <div class="feature card"><div class="feature-icon">&#128186;</div><h3>Pick your exact seat</h3><p class="mut">Choose Economy or Business seats on a visual plane map before you book.</p></div>
  <div class="feature card"><div class="feature-icon">&#9989;</div><h3>Clear booking status</h3><p class="mut">Your request is reserved as Pending, then approved or denied by the admin.</p></div>
</section>

<section class="section-block">
  <div class="section-head">
    <div>
      <p class="eyebrow">Popular destinations</p>
      <h2>Where do you want to go next?</h2>
      <p class="mut">Explore favorite local routes and start with a destination that fits your trip.</p>
    </div>
  </div>
  <div class="dest-grid">
    <?php
      $dests = [
        ['name' => 'Siargao', 'tag' => 'Surf & island life', 'icon' => '&#127754;'],
        ['name' => 'Boracay (Caticlan)', 'tag' => 'Beach escape', 'icon' => '&#127958;'],
        ['name' => 'Bohol (Tagbilaran/Panglao)', 'tag' => 'Nature & adventure', 'icon' => '&#127796;'],
        ['name' => 'Puerto Princesa', 'tag' => 'Gateway to Palawan', 'icon' => '&#128758;'],
        ['name' => 'Davao', 'tag' => 'City & nature', 'icon' => '&#127755;'],
        ['name' => 'Cebu (Mactan)', 'tag' => 'Easy connections', 'icon' => '&#127961;'],
      ];
      foreach ($dests as $d): ?>
      <a class="dest-card card" href="/flights?to=<?= urlencode($d['name']) ?>#search">
        <div class="dest-icon"><?= $d['icon'] ?></div>
        <div>
          <h3><?= e($d['name']) ?></h3>
          <p class="mut"><?= e($d['tag']) ?></p>
        </div>
        <span class="dest-arrow">&rarr;</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="section-block">
  <div class="section-head">
    <div>
      <p class="eyebrow">How it works</p>
      <h2>Book in 3 easy steps</h2>
      <p class="mut">No guesswork - you see the seat map, the fare, and your booking status.</p>
    </div>
  </div>
  <div class="steps">
    <div class="step card">
      <div class="step-no">1</div>
      <h3>Search a flight</h3>
      <p class="mut">Choose your origin, destination, and travel date to see available flights.</p>
    </div>
    <div class="step card">
      <div class="step-no">2</div>
      <h3>Select your seats</h3>
      <p class="mut">Pick the exact seat on the plane. Economy and Business Class prices are shown clearly.</p>
    </div>
    <div class="step card">
      <div class="step-no">3</div>
      <h3>Get admin approval</h3>
      <p class="mut">Submit your request. The admin approves or denies it, and you can track it in My Bookings.</p>
    </div>
  </div>
</section>

<section class="section-block split-info">
  <div class="card info-card">
    <p class="eyebrow">Why travelers like it</p>
    <h2>Made for a smoother local booking experience</h2>
    <ul class="checklist">
      <li><span>&#10003;</span><div><b>See what you're paying for.</b><div class="mut">Business and Economy fares are shown before you confirm.</div></div></li>
      <li><span>&#10003;</span><div><b>Choose where you sit.</b><div class="mut">No random seats - pick from the interactive plane map.</div></div></li>
      <li><span>&#10003;</span><div><b>Avoid double-booking.</b><div class="mut">Reserved seats are locked while your request is pending.</div></div></li>
      <li><span>&#10003;</span><div><b>Track every request.</b><div class="mut">Your booking reference and status are always easy to find.</div></div></li>
    </ul>
  </div>
  <div class="card info-card accent">
    <p class="eyebrow">Seat classes</p>
    <h2>Economy or Business - your choice</h2>
    <p class="mut">Business Class seats are located in the front rows of the plane for a more premium option. Admins can set a higher Business price per flight.</p>
    <div class="mini-compare">
      <div class="mini-row"><span class="mini-seat eco"></span><div><b>Economy</b><div class="mut">Great value for everyday trips</div></div></div>
      <div class="mini-row"><span class="mini-seat biz"></span><div><b>Business</b><div class="mut">Front-row seats with premium fare</div></div></div>
      <div class="mini-row"><span class="mini-seat sel"></span><div><b>Selected</b><div class="mut">Your chosen seat before submitting</div></div></div>
    </div>
    <a class="btn sun" href="/flights">Pick a seat now</a>
  </div>
</section>

<section class="section-block">
  <div class="section-head">
    <div>
      <p class="eyebrow">Good to know</p>
      <h2>Frequently asked questions</h2>
    </div>
  </div>
  <div class="faq">
    <details class="card faq-item"><summary>How do I book a seat?</summary><p class="mut">Search for a flight, open the seat map, choose your seat(s), and submit your request. Your selected seats are reserved while the request is pending.</p></details>
    <details class="card faq-item"><summary>What is the difference between Economy and Business?</summary><p class="mut">Business Class seats are the front rows of the plane and have a higher fare set by the admin. Economy seats are the remaining rows at the regular price.</p></details>
    <details class="card faq-item"><summary>Why is my booking pending?</summary><p class="mut">Bookings are reviewed by an admin. Once approved, your status becomes Confirmed. If denied, your seats are released automatically.</p></details>
    <details class="card faq-item"><summary>Can I cancel my booking?</summary><p class="mut">Yes. You can cancel a Pending or Confirmed booking from the My Bookings page, and your seats will be released.</p></details>
  </div>
</section>

<section class="cta-banner card">
  <div>
    <p class="eyebrow">Ready when you are</p>
    <h2>Your next island trip starts here.</h2>
    <p class="mut">Find a flight, choose the seat you actually want, and book with confidence.</p>
  </div>
  <div class="hero-actions">
    <a class="btn sun" href="/flights">Browse flights</a>
    <a class="btn ghost" href="<?= $user ? '/my-bookings' : '/register' ?>"><?= $user ? 'Go to My Bookings' : 'Create account' ?></a>
  </div>
</section>