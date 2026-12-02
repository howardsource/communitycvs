</main>

<footer class="site-footer outer">
    <div class="inner">
        <div class="footer-logo-tab">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
        </div>
        <nav class="footer-nav" aria-label="Footer">
            <?php
            // Same behaviour as the main menu Contact: use the options Contact
            // Link when set, otherwise fall back to the modal.
            $contactLink = get_field( 'contact_link', 'options' );
            $contactLinkUrl = ! empty( $contactLink['url'] ) ? $contactLink['url'] : '';
            $contactLinkTarget = ! empty( $contactLink['target'] ) ? $contactLink['target'] : '';
            ?>
            <div class="footer-contact">
            <?php if ( $contactLinkUrl ) : ?>
            <a
                class="footer-contact-button"
                href="<?php echo esc_url( $contactLinkUrl ); ?>"<?php echo $contactLinkTarget ? ' target="' . esc_attr( $contactLinkTarget ) . '" rel="noopener"' : ''; ?>
            >Contact Us</a>
            <?php else : ?>
            <a
                class="footer-contact-button js-contact-modal-open"
                href="#"
                data-contact-modal-open="true"
                aria-haspopup="dialog"
                aria-controls="contact-modal"
            >Contact Us</a>
            <?php endif; ?>
            <?php $footerTelephones = get_field( 'footer_telephones', 'options' ); ?>
            <?php if ( $footerTelephones ) : ?>
                <ul class="footer-telephones">
                    <?php foreach ( $footerTelephones as $entry ) : ?>
                        <?php if ( empty( $entry['number'] ) ) : ?>
                            <?php continue; ?>
                        <?php endif; ?>
                        <?php $telHref = preg_replace( '/[^0-9+]/', '', (string) $entry['number'] ); ?>
                        <li>
                            <?php if ( ! empty( $entry['title'] ) ) : ?><span class="footer-telephone-title"><?php echo esc_html( $entry['title'] ); ?></span> <?php endif; ?><a class="footer-telephone-number" href="tel:<?php echo esc_attr( $telHref ); ?>"><?php echo esc_html( $entry['number'] ); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            </div>
            <ul class="footer-menu">
                <?php $footerMenu = get_field( 'footer_menu', 'options' ); ?>
                <?php if ( $footerMenu ) : ?>
                    <?php $hasLink = false; ?>
                    <?php foreach ( $footerMenu as $item ) : ?>
                        <?php if ( empty( $item['title'] ) || empty( $item['link'] ) ) : ?>
                            <?php continue; ?>
                        <?php endif; ?>
                        <?php if ( $hasLink && ! empty( $item['start_row'] ) ) : ?>
                            <li class="footer-menu-break" aria-hidden="true"></li>
                        <?php endif; ?>
                        <li><a href="<?php echo esc_url( $item['link'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li>
                        <?php $hasLink = true; ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/grants/' ) ); ?>">Grants</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/networks/' ) ); ?>">Networks</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/training/' ) ); ?>">Training</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>">Events</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/volunteering/' ) ); ?>">Volunteering</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/jobs/' ) ); ?>">Jobs</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">News</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="footer-bottom">
            <div class="footer-follow">
                <h4>Follow Us</h4>
                <ul class="footer-social">
                    <li><a class="footer-social-link facebook" href="https://www.facebook.com/Communitycvs" aria-label="Facebook">Facebook</a></li>
                    <li><a class="footer-social-link instagram" href="https://www.instagram.com/newcommunitycvs/" aria-label="Instagram">Instagram</a></li>
                    <li><a class="footer-social-link linkedin" href="https://www.linkedin.com/company/blackburn-with-darwen-cvs/" aria-label="LinkedIn">LinkedIn</a></li>
                </ul>
            </div>
            <?php $footerLegals = get_field( 'footer_legals', 'options' ); ?>
            <?php if ( $footerLegals ) : ?>
                <div class="footer-legals"><?php echo wp_kses_post( $footerLegals ); ?></div>
            <?php else : ?>
                <p class="footer-legals"><span class="copyright">&copy; Copyright CommunityCVS <?php echo date( 'Y' ); ?></span> | <a href="#">Privacy Policy</a> | <a href="#">Accessibility</a> | <a href="#">Customer Care Policy</a> | <a href="#">Data Privacy Notice</a></p>
            <?php endif; ?>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
