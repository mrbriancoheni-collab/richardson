<?php
/**
 * Template Name: Accessibility Statement
 * Auto-applied to any page with the slug "accessibility".
 */
get_header();
?>

  <main class="site-main">

    <section class="section" style="padding-top: 6rem; padding-bottom: 4rem;">
      <div class="container" style="max-width: 800px;">

        <nav class="breadcrumb" aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--c-text-muted); margin-bottom: 2rem;">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
          <span> &rsaquo; </span>
          <span>Accessibility</span>
        </nav>

        <h1 style="font-size: 2.25rem; font-weight: 700; margin-bottom: 1.5rem;">Accessibility Statement</h1>
        <p style="color: var(--c-text-muted); margin-bottom: 2rem; font-size: 0.9rem;">Last updated: <?php echo date( 'F Y' ); ?></p>

        <div style="line-height: 1.8; color: var(--c-text-muted);">

          <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--c-text); margin: 2rem 0 0.75rem;">Our Commitment</h2>
          <p>Richardson Fire Protection is committed to ensuring digital accessibility for people with disabilities. We continually improve the user experience for everyone and apply relevant accessibility standards.</p>

          <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--c-text); margin: 2rem 0 0.75rem;">Conformance Status</h2>
          <p>We aim to conform to the <a href="https://www.w3.org/TR/WCAG21/" style="color: var(--c-red);" target="_blank" rel="noopener noreferrer">Web Content Accessibility Guidelines (WCAG) 2.1</a> Level AA. These guidelines explain how to make web content more accessible to people with disabilities. Conformance with these guidelines helps make the web more user-friendly for everyone.</p>

          <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--c-text); margin: 2rem 0 0.75rem;">Technical Specifications</h2>
          <p>This website relies on the following technologies for conformance with WCAG 2.1:</p>
          <ul style="padding-left: 1.5rem; margin-bottom: 1rem;">
            <li>HTML</li>
            <li>CSS</li>
            <li>JavaScript</li>
          </ul>
          <p>These technologies are relied upon for conformance with the accessibility standards used.</p>

          <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--c-text); margin: 2rem 0 0.75rem;">Known Limitations</h2>
          <p>While we strive to adhere to the accepted guidelines and standards for accessibility and usability, it may not always be possible to do so in all areas of the website. We are continually seeking out solutions that will bring all areas of the site up to the same level of overall web accessibility.</p>

          <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--c-text); margin: 2rem 0 0.75rem;">Feedback and Contact</h2>
          <p>We welcome your feedback on the accessibility of this website. If you experience accessibility barriers or have suggestions for improvement, please contact us:</p>
          <ul style="padding-left: 1.5rem; margin: 1rem 0;">
            <li><strong>Phone:</strong> <a href="tel:+19168496441" style="color: var(--c-red);">(916) 849-6441</a></li>
            <li><strong>Address:</strong> Sacramento, California</li>
          </ul>
          <p>We try to respond to feedback within 2 business days.</p>

          <h2 style="font-size: 1.3rem; font-weight: 700; color: var(--c-text); margin: 2rem 0 0.75rem;">Assessment Approach</h2>
          <p>Richardson Fire Protection assessed the accessibility of this website by self-evaluation and by implementing web development best practices including semantic HTML, ARIA landmarks, sufficient color contrast, and keyboard navigation support.</p>

        </div>

        <div style="margin-top: 3rem; padding: 1.5rem; background: var(--c-surface); border-radius: var(--r-md); border: 1px solid var(--c-border);">
          <p style="margin: 0; font-size: 0.95rem;">Need assistance? Call us directly at <a href="tel:+19168496441" style="color: var(--c-red); font-weight: 600;">(916) 849-6441</a> and we will be happy to help.</p>
        </div>

      </div>
    </section>

  </main>

<?php get_footer(); ?>
