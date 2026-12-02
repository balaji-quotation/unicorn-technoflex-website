<?php
require_once __DIR__ . '/common/catalogue-photo.php';
$title = 'Unicorn Technoflex | Custom Metal Components';
$description = 'Unicorn Technoflex reviews custom metal component enquiries across investment casting, sand casting, forging and machining.';
$canonicalPath = '';
$base = '';
$common = __DIR__ . '/common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
      <section class="hero grid-paper" id="home">
        <div class="container hero-grid">
          <div class="hero-copy">
            <span class="eyebrow">Unicorn Technoflex · Gujarat, India</span>
            <h1>Custom Metal<br>
              <span class="outline">Components</span>
              <br>to Your <span class="accent">Drawing.</span>
            </h1>
            <p>Unicorn Technoflex works across investment casting, sand casting, forging and machining. Share your component drawing, material specification and expected quantity for a manufacturing review.</p>
            <div class="hero-actions">
              <a class="btn btn-orange" href="request-quote.php">Request a Quote <b>↗</b>
              </a>
              <a class="btn btn-outline" href="#processes">Explore Our Capabilities <b>↘</b>
              </a>
            </div>
          </div>
          <figure class="hero-photo"><img src="https://www.unicorntechnoflex.com/images/unicoentechnoflexindia.jpg" alt="Unicorn Technoflex"></figure>
        </div>
      </section>
      <div class="ticker">
        <div class="ticker-track" aria-hidden="true">
          <span>Investment Casting</span>
          <b>◆</b>
          <span>Sand Casting</span>
          <b>◆</b>
          <span>Forging</span>
          <b>◆</b>
          <span>Machining</span>
          <b>◆</b>
          <span>Investment Casting</span>
          <b>◆</b>
          <span>Sand Casting</span>
          <b>◆</b>
          <span>Forging</span>
          <b>◆</b>
          <span>Machining</span>
          <b>◆</b>
        </div>
      </div>
      <section class="hero grid-paper" id="processes">
        <div class="container">
          <div class="section-heading">
            <div>
              <span class="eyebrow">Manufacturing processes</span>
              <h2>Casting, forging <em>and machining.</em></h2>
            </div>
            <p>Explore the four processes below to see what to specify when requesting a quote for your component.</p>
          </div>
          <div class="feature-grid process-cards">
            <a class="feature-card" href="processes/investment-casting.php">
              
              <div class="feature-copy">
                <span class="card-number">01</span>
                <h3>Investment Casting</h3>
                <p>For parts with fine details and complex contours. Mark the surfaces that need machining and the dimensions that matter for assembly.</p>
                <span class="process-link">Learn more <span aria-hidden="true">→</span></span>
              </div>
            </a>
            <a class="feature-card" href="processes/sand-casting.php">
              
              <div class="feature-copy">
                <span class="card-number">02</span>
                <h3>Sand Casting</h3>
                <p>For cast housings and bodies. Show internal passages, wall sections and the faces that will be machined after casting.</p>
                <span class="process-link">Learn more <span aria-hidden="true">→</span></span>
              </div>
            </a>
            <a class="feature-card" href="processes/forging.php">
              
              <div class="feature-copy">
                <span class="card-number">03</span>
                <h3>Forging</h3>
                <p>For forged blanks and finished parts. Specify the material grade, heat treatment and machining allowance for the finished profile.</p>
                <span class="process-link">Learn more <span aria-hidden="true">→</span></span>
              </div>
            </a>
            <a class="feature-card" href="processes/machining.php">
              
              <div class="feature-copy">
                <span class="card-number">04</span>
                <h3>Machining</h3>
                <p>For components with precise fits and mating surfaces. Identify the datums, tolerances and surface finishes on your drawing.</p>
                <span class="process-link">Learn more <span aria-hidden="true">→</span></span>
              </div>
            </a>
          </div>
        </div>
      </section>
      <section class="section section-dark" id="products">
        <div class="container">
          <div class="section-heading">
            <div>
              <span class="eyebrow">Product catalogue</span>
              <h2>Components for <em>industrial work.</em>
              </h2>
            </div>
            <p>Select a component family to prepare a quotation request.</p>
          </div>
          <div class="feature-grid product-grid">
            <a class="feature-card" href="products/camlock-couplings.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('camlock-couplings') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">01</span>
                <h3>Camlock Couplings</h3>
                <p>Specify the mating connection, coupling size and service medium.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/hydrant-valves.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('hydrant-valves') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">02</span>
                <h3>Hydrant Valves</h3>
                <p>Include the inlet and outlet interfaces and required testing.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/forged-flanges.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('forged-flanges') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">03</span>
                <h3>Forged Flanges</h3>
                <p>Share the flange drawing, bolt pattern and material requirement.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/boiler-parts.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('boiler-parts') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">04</span>
                <h3>Boiler Parts</h3>
                <p>Identify the assembly, service conditions and inspection requirements.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/pump-casting-parts.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('pump-casting-parts') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">05</span>
                <h3>Pump Casting Parts</h3>
                <p>Mark mating faces, passages and machined features on the drawing.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/valve-casting-parts.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('valve-casting-parts') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">06</span>
                <h3>Valve Casting Parts</h3>
                <p>Specify the body geometry, seating interfaces and required checks.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/forged-rings-bushes-washers.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('forged-rings-bushes-washers') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">07</span>
                <h3>Forged Rings, Bushes &amp; Washers</h3>
                <p>Provide inner and outer diameters, thickness and machining allowances.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/fabricated-parts.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('fabricated-parts') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">08</span>
                <h3>Fabricated Parts</h3>
                <p>Share the assembly drawing, joint details and finishing requirements.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
            <a class="feature-card" href="products/machined-parts.php">
              <img class="catalogue-photo" src="<?= cataloguePhoto('machined-parts') ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
              <div class="feature-copy">
                <span class="card-number">09</span>
                <h3>Machined Parts</h3>
                <p>Mark the datum surfaces, critical fits and surface finish.</p>
                <span class="card-arrow">↗</span>
              </div>
            </a>
          </div>
        </div>
      </section>
      <section class="section section-paper">
        <div class="container">
          <div class="section-heading">
            <div>
              <span class="eyebrow">From drawing to production</span>
              <h2>A clear path from <em>enquiry to approval.</em>
              </h2>
            </div>
            <p>Review the drawing and sample requirements before agreeing the production schedule.</p>
          </div>
          <div class="steps-grid">
            <article class="step-card">
              <span>01</span>
              <h3>Enquiry</h3>
              <p>Share the component drawing, revision, material and expected quantities.</p>
            </article>
            <article class="step-card">
              <span>02</span>
              <h3>Drawing review</h3>
              <p>Feasibility and process options are reviewed against the supplied details.</p>
            </article>
            <article class="step-card">
              <span>03</span>
              <h3>Sample plan</h3>
              <p>Agree tooling, sample timing and inspection needs before development.</p>
            </article>
            <article class="step-card">
              <span>04</span>
              <h3>Sample approval</h3>
              <p>Review sample results and confirm any required changes.</p>
            </article>
            <article class="step-card">
              <span>05</span>
              <h3>Production</h3>
              <p>Confirm production schedule after approval and scope agreement.</p>
            </article>
          </div>
        </div>
      </section>
      <section class="section" id="quality-inspection">
        <div class="container split-feature">
          <div>
            <?php $inspectionPhoto = 'assets/img/quality-inspection.jpg'; ?>
            <div class="casting-frame"<?= is_file(__DIR__ . '/' . $inspectionPhoto) ? '' : ' aria-hidden="true"' ?>>
              <?php if (is_file(__DIR__ . '/' . $inspectionPhoto)): ?>
                <img src="<?= $inspectionPhoto ?>" alt="Component inspection" loading="lazy">
              <?php endif; ?>
            </div>
            <div class="check-panel">
              <h3>Show us where the part must fit</h3>
              <p>For a housing that fits over a shaft, mark the bore diameter and its tolerance. Identify the face or axis from which it should be measured.</p>
            </div>
          </div>
          <div class="split-copy">
            <span class="eyebrow">Quality &amp; inspection</span>
            <h2>How will your part<br><em>be inspected?</em></h2>
            <p>Send your drawing with the features that matter to your assembly marked. We use it to agree what to measure, when to check it and what to record.</p>
            <ul class="check-list">
              <li>Which dimensions, fits and tolerances need checking?</li>
              <li>What should be checked on the first sample and on production parts?</li>
              <li>Which inspection reports or material certificates does your order require?</li>
            </ul>
            <a class="btn btn-outline" href="quality/quality-inspection.php">View inspection details <b>↗</b></a>
          </div>
        </div>
      </section>
      <section class="section section-paper" id="industries" aria-labelledby="industries-heading">
        <div class="container">
          <div class="section-heading">
            <div>
              <span class="eyebrow">Industries we serve</span>
              <h2 id="industries-heading">Where will your <em>part be used?</em></h2>
            </div>
            <p>Choose your industry to see which details to include with your component drawing.</p>
          </div>
          <div class="feature-grid process-cards industry-cards">
            <a class="feature-card" href="industries/agricultural-equipment.php">
              <div class="feature-copy">
                <span class="card-number" aria-hidden="true">01</span>
                <h3>Agricultural Equipment</h3>
                <p>Show how the part mounts to the machine, which surfaces wear in the field and when you need parts for the season.</p>
                <span class="process-link">View industry <span aria-hidden="true">→</span></span>
              </div>
            </a>
            <a class="feature-card" href="industries/automotive.php">
              <div class="feature-copy">
                <span class="card-number" aria-hidden="true">02</span>
                <h3>Automotive</h3>
                <p>Identify the drawing revision, critical fits and the inspection records your team needs for sample approval.</p>
                <span class="process-link">View industry <span aria-hidden="true">→</span></span>
              </div>
            </a>
            <a class="feature-card" href="industries/pumps-valves-industrial-equipment.php">
              <div class="feature-copy">
                <span class="card-number" aria-hidden="true">03</span>
                <h3>Pumps, Valves &amp; Industrial Equipment</h3>
                <p>Mark sealing faces, bores and mating connections. For parts in contact with fluid, specify the medium and any required tests.</p>
                <span class="process-link">View industry <span aria-hidden="true">→</span></span>
              </div>
            </a>
          </div>
        </div>
      </section>
      <section class="bottom-cta component-quote" id="component-quote" aria-labelledby="component-quote-heading">
        <div class="container">
          <h2 id="component-quote-heading">Get a quote for<br>your component.</h2>
          <p>Send your latest drawing with the revision number, material grade, required quantity and delivery destination. Mark any surfaces that need a specific finish.</p>
          <a class="btn btn-orange" href="request-quote.php">Request a Quote <b aria-hidden="true">↗</b></a>
        </div>
      </section>
    </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
