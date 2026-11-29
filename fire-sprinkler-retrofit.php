<?php
/**
 * Template Name: Fire Sprinkler System Retrofit
 * Template Post Type: page
 *
 * Auto-applied to any page with the slug "fire-sprinkler-retrofit".
 * Targets: "fire sprinkler system retrofitting", "fire sprinkler retrofit",
 *          "retrofit fire sprinkler system", "fire sprinkler upgrade existing building",
 *          "occupied building fire sprinkler installation"
 */
get_header();
?>

  <main class="site-main">

    <!-- ========== HERO ========== -->
    <section class="hero" style="min-height: 55vh; padding-top: 7rem; padding-bottom: 4rem;">
      <div class="hero-bg" style="background-image: url('<?php echo esc_url( rfp_bg_img_url() ); ?>'); background-size: cover; background-position: center;">
        <div class="hero-overlay"></div>
        <div class="hero-pattern"></div>
      </div>
      <div class="container hero-container" style="align-items: flex-start; padding-top: 4rem;">
        <div class="hero-badge reveal-up">
          <span class="badge-dot"></span>
          Occupied-Building Specialist &bull; CSLB C-16 Licensed &bull; NICET II Certified
        </div>
        <h1 class="hero-title reveal-up">
          Fire Sprinkler Retrofit &amp; <span class="hero-title--accent">System Upgrades</span>
        </h1>
        <p class="hero-desc reveal-up" style="max-width: 640px;">
          Richardson Fire Protection designs and installs fire sprinkler systems in existing buildings across Sacramento and Northern California — occupied multifamily, commercial tenant improvements, change-of-occupancy upgrades, and system expansions. NFPA 13 design-build, phased installation, AHJ permits handled. Bids returned in 24–48 hours.
        </p>
        <div class="hero-actions reveal-up">
          <a href="tel:+19168496441" class="btn btn--primary btn--lg">
            <i class="fa-solid fa-phone"></i> (916) 849-6441
          </a>
          <a href="#retrofit-types" class="btn btn--ghost btn--lg">
            Retrofit Types
          </a>
        </div>
        <div class="hero-certifications reveal-up">
          <span class="cert-label">Governing Standards</span>
          <div class="cert-items">
            <div class="cert-item"><i class="fa-solid fa-certificate"></i> NFPA 13</div>
            <div class="cert-item"><i class="fa-solid fa-building"></i> NFPA 13R</div>
            <div class="cert-item"><i class="fa-solid fa-scroll"></i> Title 19</div>
            <div class="cert-item"><i class="fa-solid fa-magnifying-glass"></i> NFPA 25</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== BREADCRUMB ========== -->
    <div class="container" style="padding-top: 1.25rem; padding-bottom: 0.25rem;">
      <nav class="breadcrumb" aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--c-text-muted);">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        <span> &rsaquo; </span>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a>
        <span> &rsaquo; </span>
        <span>Fire Sprinkler Retrofit &amp; Upgrades</span>
      </nav>
    </div>

    <!-- ========== INTRO ========== -->
    <section class="section" style="padding-top: 2.5rem; padding-bottom: 2rem;">
      <div class="container" style="max-width: 860px;">
        <p style="font-size: 1.1rem; line-height: 1.75; margin-bottom: 1.25rem;">
          A <strong>fire sprinkler system retrofit</strong> installs a new NFPA 13 or NFPA 13R sprinkler system into an existing building that was built without one — or modifies an existing system to meet current code after a change of use, renovation, or occupancy upgrade. In California, retrofits are triggered by several code provisions: change of occupancy, significant remodels exceeding 50% of building value, and local ordinances in some jurisdictions.
        </p>
        <p style="font-size: 1.05rem; line-height: 1.75; color: var(--c-text-muted);">
          Richardson Fire Protection is an experienced retrofit contractor for commercial, industrial, and multifamily buildings throughout Sacramento and Northern California. We manage the full project — NFPA design, AHJ pre-application meeting, permit submittal, phased installation schedule, and Certificate of Occupancy sign-off — with minimal disruption to your tenants or operations.
        </p>
      </div>
    </section>

    <!-- ========== RETROFIT TYPES ========== -->
    <section id="retrofit-types" class="section" style="background: var(--c-surface); padding-top: 3rem; padding-bottom: 3rem;">
      <div class="container">
        <div class="section-header reveal-up">
          <div class="section-badge">Project Types</div>
          <h2 class="section-title">Types of <span class="text-accent">Retrofit Projects</span></h2>
          <p class="section-desc">Every retrofit starts with a site survey and AHJ pre-application meeting. Here are the most common project types Richardson handles.</p>
        </div>
        <div class="services-grid" style="margin-top: 2.5rem;">

          <div class="service-card reveal-up">
            <div class="service-card__icon"><i class="fa-solid fa-people-roof"></i></div>
            <h3 class="service-card__title">Occupied Multifamily</h3>
            <p class="service-card__desc">Apartment complexes, condos, and assisted living facilities where tenants remain in place. Installation is phased unit-by-unit or wing-by-wing with water-off windows under four hours per affected area. We coordinate impairment notices with the AHJ, insurance carrier, and residents per NFPA 25.</p>
          </div>

          <div class="service-card reveal-up" data-delay="100">
            <div class="service-card__icon"><i class="fa-solid fa-store"></i></div>
            <h3 class="service-card__title">Tenant Improvement (TI)</h3>
            <p class="service-card__desc">Commercial suite modifications — head relocations, zone extensions, and new coverage areas triggered by TI permits. We coordinate with the GC, mechanical, and ceiling trades and return first-pass submittals to the AHJ quickly to keep your project on schedule.</p>
          </div>

          <div class="service-card reveal-up" data-delay="200">
            <div class="service-card__icon"><i class="fa-solid fa-arrows-rotate"></i></div>
            <h3 class="service-card__title">Change of Occupancy</h3>
            <p class="service-card__desc">Converting a building from one occupancy class to another — office to restaurant, warehouse to retail, storage to assembly — typically triggers a full sprinkler requirement. Richardson evaluates the new occupancy classification, designs a code-compliant system, and manages the AHJ approval process.</p>
          </div>

          <div class="service-card reveal-up" data-delay="300">
            <div class="service-card__icon"><i class="fa-solid fa-code-branch"></i></div>
            <h3 class="service-card__title">System Expansion</h3>
            <p class="service-card__desc">Adding covered area to an existing system — building additions, mezzanines, storage loft additions, and cold storage expansions. We review existing hydraulic calculations, tie into the existing riser where supply capacity allows, and obtain amended permits for the expanded scope.</p>
          </div>

          <div class="service-card reveal-up" data-delay="400">
            <div class="service-card__icon"><i class="fa-solid fa-rotate-left"></i></div>
            <h3 class="service-card__title">Code Compliance Upgrade</h3>
            <p class="service-card__desc">Older systems installed under obsolete standards — pre-NFPA 13-2016 industrial systems, inadequate coverage density, or outdated sprinkler head types — may require upgrades upon sale, refinance, or insurance renewal. Richardson provides hydraulic analysis, head-swap programs, and riser upgrades.</p>
          </div>

          <div class="service-card reveal-up" data-delay="500">
            <div class="service-card__icon"><i class="fa-solid fa-utensils"></i></div>
            <h3 class="service-card__title">Restaurant &amp; Hospitality</h3>
            <p class="service-card__desc">Restaurant retrofits require kitchen hood suppression coordination, grease-duct clearances, and careful scheduling around service hours. Richardson has completed occupied restaurant retrofits without a single day of closure. We work nights and weekends where required.</p>
          </div>

        </div>
      </div>
    </section>

    <!-- ========== COST GUIDE ========== -->
    <section id="cost" class="section" style="padding-top: 3rem; padding-bottom: 3rem;">
      <div class="container" style="max-width: 860px;">
        <div class="section-header reveal-up" style="text-align: left; align-items: flex-start;">
          <div class="section-badge">Cost Guide</div>
          <h2 class="section-title">What Does a Fire Sprinkler <span class="text-accent">Retrofit Cost?</span></h2>
          <p class="section-desc" style="text-align: left;">Retrofit costs are 30–60% higher per square foot than new construction because pipe must be run through finished ceilings, walls patched, and in occupied buildings work must be sequenced. The table below reflects Northern California installed costs for a licensed C-16 contractor including design, permit, and inspection.</p>
        </div>
        <div style="overflow-x: auto; margin-top: 2rem;">
          <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
            <thead>
              <tr style="background: var(--c-red); color: #fff;">
                <th style="padding: 0.75rem 1rem; text-align: left;">Project Type</th>
                <th style="padding: 0.75rem 1rem; text-align: left;">Typical Cost Range</th>
                <th style="padding: 0.75rem 1rem; text-align: left;">Key Variables</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $cost_rows = [
                [ 'Commercial suite TI (head relocation only)',   '$150–$400 per head',         'Number of heads, access to ceiling void' ],
                [ 'Commercial suite TI (new zone)',               '$3,000–$12,000',             'Zone size, riser proximity, ceiling type' ],
                [ 'Full commercial floor retrofit (vacant)',      '$4–$7 per sq ft',            'Ceiling access, existing pipe, riser capacity' ],
                [ 'Full commercial floor retrofit (occupied)',    '$5–$9 per sq ft',            'Phasing complexity, tenant coordination' ],
                [ 'Multifamily retrofit — NFPA 13R',             '$3–$5 per sq ft',            'Stories, unit count, closet routing' ],
                [ 'Multifamily retrofit — occupied NFPA 13R',    '$4–$7 per sq ft',            'Resident scheduling, impairment management' ],
                [ 'Restaurant retrofit (kitchen + dining)',       '$35,000–$100,000+',          'Size, hood suppression, scheduling constraints' ],
                [ 'Change of occupancy — mid-size building',     '$6–$12 per sq ft',           'New occupancy classification, existing construction type' ],
                [ 'Industrial system upgrade',                    'Site-specific',              'Commodity class change, ESFR conversion, roof height' ],
              ];
              foreach ( $cost_rows as $i => $row ) :
                $bg = $i % 2 === 0 ? 'var(--c-bg)' : 'var(--c-surface)';
              ?>
              <tr style="background: <?php echo $bg; ?>;">
                <td style="padding: 0.75rem 1rem; border-bottom: 1px solid var(--c-border);"><?php echo esc_html( $row[0] ); ?></td>
                <td style="padding: 0.75rem 1rem; border-bottom: 1px solid var(--c-border); font-weight: 600;"><?php echo esc_html( $row[1] ); ?></td>
                <td style="padding: 0.75rem 1rem; border-bottom: 1px solid var(--c-border); color: var(--c-text-muted);"><?php echo esc_html( $row[2] ); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p style="font-size: 0.875rem; color: var(--c-text-muted); margin-top: 1rem;">Ranges reflect Northern California C-16 installed costs including design, permit fees, and final inspection. Contact Richardson at <a href="tel:+19168496441" style="color: var(--c-red);">(916) 849-6441</a> for a project-specific estimate.</p>
      </div>
    </section>

    <!-- ========== PROCESS ========== -->
    <section class="section" style="background: var(--c-surface); padding-top: 3rem; padding-bottom: 3rem;">
      <div class="container" style="max-width: 860px;">
        <div class="section-header reveal-up" style="text-align: left; align-items: flex-start;">
          <div class="section-badge">Our Process</div>
          <h2 class="section-title">How a Retrofit <span class="text-accent">Project Works</span></h2>
        </div>
        <div style="margin-top: 2rem; display: flex; flex-direction: column; gap: 1.5rem;">
          <?php
          $steps = [
            [ '01', 'Site Survey & Feasibility',      'Richardson visits the building to assess existing construction type, ceiling access, available water supply at the meter, and riser locations. We identify code triggers and confirm the applicable NFPA standard.' ],
            [ '02', 'AHJ Pre-Application Meeting',    'For occupied-building retrofits we request a pre-application meeting with the local fire authority to align on phasing requirements, impairment management, and interim protection measures before design begins. This eliminates surprises at permit submittal.' ],
            [ '03', 'NFPA Design & Permit Submittal', 'Our NICET-certified designers produce stamped hydraulic calculations and drawings for AHJ submittal. We respond to correction comments and obtain the permit. Most Sacramento Valley jurisdictions turn around in 4–8 weeks; Richardson tracks the submittal.' ],
            [ '04', 'Phased Installation',            'Work proceeds in phases timed to minimize disruption. For occupied buildings, water-off windows are scheduled in advance, impairment notices go to the AHJ, insurer, and tenants, and fire watch procedures follow the AHJ\'s requirements. Each phase is inspected before the next begins.' ],
            [ '05', 'AHJ Final Inspection',           'Richardson schedules and manages the final inspection. We address any punch-list items on the same day where possible and obtain the signed inspection card. For multifamily, we coordinate with property management on the inspection date.' ],
            [ '06', 'Closeout Documentation',         'You receive stamped as-built drawings, the signed inspection record, the contractor\'s material and test certificate (NFPA 13 Annex A), and system instructions — the complete package your insurer, lender, or property manager needs.' ],
          ];
          foreach ( $steps as $step ) : ?>
          <div style="display: flex; gap: 1.25rem; align-items: flex-start; padding: 1.25rem; background: var(--c-bg); border-radius: var(--r-md); border: 1px solid var(--c-border);">
            <div style="flex-shrink: 0; width: 2.5rem; height: 2.5rem; background: var(--c-red); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; color: #fff;"><?php echo esc_html( $step[0] ); ?></div>
            <div>
              <strong style="display: block; margin-bottom: 0.25rem; color: var(--c-text);"><?php echo esc_html( $step[1] ); ?></strong>
              <p style="margin: 0; color: var(--c-text-muted); font-size: 0.95rem; line-height: 1.65;"><?php echo esc_html( $step[2] ); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== ARTICLE / GUIDE ========== -->
    <section class="section" style="padding-top: 3rem; padding-bottom: 3rem;">
      <div class="container" style="max-width: 860px;">
        <?php include get_template_directory() . '/inc/author-byline.php'; ?>

        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem;">When Is a Fire Sprinkler Retrofit Required in California?</h2>
        <p style="line-height: 1.75; margin-bottom: 1rem;">
          California Fire Code Section 903.3 and the California Building Code both trigger sprinkler requirements in existing buildings under specific conditions. The most common triggers Richardson encounters in the Sacramento Valley:
        </p>
        <ul style="line-height: 1.9; padding-left: 1.5rem; color: var(--c-text-muted); margin-bottom: 1.5rem;">
          <li><strong style="color: var(--c-text);">Change of occupancy classification</strong> — Converting a warehouse to a restaurant, office to assembly, or any change that moves the building into a higher hazard category typically requires a compliant sprinkler system before the new Certificate of Occupancy is issued.</li>
          <li><strong style="color: var(--c-text);">Substantial improvement threshold</strong> — Renovations exceeding 50% of the building's assessed value in some jurisdictions trigger a full sprinkler requirement. This threshold varies by local AHJ — Richardson verifies this at the pre-application meeting.</li>
          <li><strong style="color: var(--c-text);">High-rise and existing Group R buildings</strong> — California Health &amp; Safety Code §13143.2 and local high-rise ordinances (Sacramento, Stockton, others) have mandatory retrofit timelines for older residential high-rise buildings.</li>
          <li><strong style="color: var(--c-text);">Local retroactive ordinances</strong> — Some California municipalities have passed retroactive sprinkler ordinances covering specific occupancy types. Richardson stays current on local requirements across all jurisdictions we serve.</li>
          <li><strong style="color: var(--c-text);">Insurance carrier requirements</strong> — Increasingly, commercial property insurers require fire sprinkler systems as a condition of coverage renewal for buildings above a certain value or occupancy type, regardless of code triggers.</li>
        </ul>

        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem;">Retrofit vs. New Construction: Key Differences</h2>
        <p style="line-height: 1.75; margin-bottom: 1rem; color: var(--c-text-muted);">
          New construction fire sprinkler installation happens before drywall, with full access to framing bays and open coordination with the mechanical and electrical trades. A retrofit requires running pipe through finished ceilings and walls, patching after installation, and working around occupied spaces — all of which add cost and complexity. Richardson's retrofit experience means we minimize patching by routing pipe through accessible ceiling voids, using concealed head escutcheons that blend into the finished ceiling, and scheduling work to avoid your highest-traffic periods.
        </p>

        <div style="display: flex; gap: 1.5rem; margin-top: 2rem; flex-wrap: wrap;">
          <a href="<?php echo esc_url( home_url( '/fire-sprinkler-repair/' ) ); ?>" class="btn btn--outline" style="font-size: 0.9rem;">
            <i class="fa-solid fa-wrench"></i> Fire Sprinkler Repair
          </a>
          <a href="<?php echo esc_url( home_url( '/commercial-sprinkler-system/' ) ); ?>" class="btn btn--outline" style="font-size: 0.9rem;">
            <i class="fa-solid fa-building"></i> Commercial Systems
          </a>
          <a href="<?php echo esc_url( home_url( '/inspection-testing/' ) ); ?>" class="btn btn--outline" style="font-size: 0.9rem;">
            <i class="fa-solid fa-clipboard-check"></i> Inspection &amp; Testing
          </a>
        </div>
      </div>
    </section>

    <!-- ========== FAQ ========== -->
    <section id="faq" class="section" style="background: var(--c-surface); padding-top: 3rem; padding-bottom: 3rem;">
      <div class="container" style="max-width: 860px;">
        <div class="section-header reveal-up" style="text-align: left; align-items: flex-start;">
          <div class="section-badge">FAQ</div>
          <h2 class="section-title">Retrofit <span class="text-accent">Questions Answered</span></h2>
        </div>
        <div class="faq-list" style="margin-top: 2rem;">
          <?php
          $faqs = [
            [
              'q' => 'How much does a fire sprinkler retrofit cost per square foot?',
              'a' => 'Commercial retrofits in vacant buildings typically run $4–$7 per square foot installed; occupied buildings add 20–40% for phasing, tenant coordination, and impairment management. Multifamily NFPA 13R retrofits run $3–$5 per square foot vacant and $4–$7 occupied. These figures include NFPA 13 design, AHJ permit fees, materials, and labor. Contact Richardson at (916) 849-6441 for a site-specific estimate — retrofit costs vary more than new construction due to ceiling access and existing construction variables.',
            ],
            [
              'q' => 'Can fire sprinklers be installed in an occupied building?',
              'a' => 'Yes. Richardson has extensive experience with occupied-building retrofits for apartment complexes, office buildings, and restaurants. The key is phasing: we install one wing, floor, or zone at a time, scheduling water-off impairment windows under four hours per affected area, coordinating advance notice to tenants and the AHJ, and maintaining fire watch procedures per NFPA 25 and local fire code during active impairment periods. Occupied retrofits add cost versus vacant-building work but are routinely completed without displacing residents or closing businesses.',
            ],
            [
              'q' => 'What triggers a fire sprinkler retrofit requirement in California?',
              'a' => 'The most common triggers are: (1) Change of occupancy — converting a building to a higher hazard classification requires a compliant sprinkler system before the new Certificate of Occupancy is issued. (2) Substantial renovation — improvements exceeding 50% of building value in some jurisdictions. (3) Local retroactive ordinances — several California cities have mandatory retrofit timelines for specific occupancy types. (4) Insurance carrier requirements — increasingly common for commercial properties above certain values. Richardson can help identify which triggers apply to your project at a no-cost pre-application review.',
            ],
            [
              'q' => 'How long does a fire sprinkler retrofit take?',
              'a' => 'Timeline depends heavily on project size and AHJ permit review speed. For a typical commercial TI (head relocations only), the full process from site visit to inspection can run 3–6 weeks. A full-floor occupied-building retrofit typically runs 6–14 weeks including permit. A large multifamily retrofit — say, a 100-unit apartment complex — may take 4–8 months of phased installation after permit. Richardson provides detailed project schedules at the proposal stage so you can coordinate lease timing, lender requirements, and Certificate of Occupancy dates.',
            ],
            [
              'q' => 'Do you need a permit for a fire sprinkler retrofit in California?',
              'a' => 'Yes — all fire sprinkler work in California requires a building and fire permit from the local AHJ. For retrofits, the permit process includes plan check review of the NFPA 13 or 13R hydraulic design, a rough-in inspection during installation, and a final inspection before the system is placed in service. Richardson manages the entire permit process: preparing and submitting the stamped drawings and hydraulic calculations, responding to correction comments, scheduling inspections, and obtaining the final signed inspection record.',
            ],
            [
              'q' => 'What is the difference between a fire sprinkler retrofit and a new installation?',
              'a' => 'The technical code requirements are the same — both must meet NFPA 13 or 13R — but a retrofit installs the system into a finished building rather than during construction. Retrofit requires cutting into finished ceilings and walls, routing pipe through congested spaces, patching and painting after installation, and in occupied buildings, managing active impairment periods. These factors make retrofits 30–60% more expensive per square foot than new construction installation. If you are planning a renovation that will trigger the sprinkler requirement, completing the retrofit before finishing other work reduces overall project cost.',
            ],
          ];
          foreach ( $faqs as $i => $faq ) : ?>
          <div class="faq-item" style="border-bottom: 1px solid var(--c-border);">
            <button class="faq-question" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>" style="width: 100%; text-align: left; padding: 1.1rem 0; display: flex; align-items: center; justify-content: space-between; gap: 1rem; background: none; border: none; cursor: pointer; font-weight: 600; font-size: 1rem; color: var(--c-text);">
              <?php echo esc_html( $faq['q'] ); ?>
              <i class="fa-solid fa-chevron-down" style="flex-shrink: 0; transition: transform 0.3s;"></i>
            </button>
            <div class="faq-answer<?php echo $i === 0 ? ' open' : ''; ?>" style="padding-bottom: 1rem; color: var(--c-text-muted); line-height: 1.75; font-size: 0.975rem;">
              <?php echo esc_html( $faq['a'] ); ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== CTA ========== -->
    <section class="section cta-section" style="padding-top: 3.5rem; padding-bottom: 3.5rem;">
      <div class="container" style="max-width: 700px; text-align: center;">
        <div class="section-badge reveal-up">Get a Retrofit Estimate</div>
        <h2 class="section-title reveal-up">Ready to <span class="text-accent">Get Started?</span></h2>
        <p class="section-desc reveal-up">Richardson provides free retrofit assessments — site visit, code trigger analysis, and a written estimate. Call us or submit a project inquiry.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 1.5rem;">
          <a href="tel:+19168496441" class="btn btn--primary btn--lg reveal-up">
            <i class="fa-solid fa-phone"></i> (916) 849-6441
          </a>
          <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn--ghost btn--lg reveal-up" data-delay="100">
            Request a Bid
          </a>
        </div>
      </div>
    </section>

  </main>

<?php get_footer(); ?>
