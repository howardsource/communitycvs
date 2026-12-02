<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php if( is_child_theme() ) : ?>
	<link rel="stylesheet" href="https://use.typekit.net/ejj3tfm.css">
	<?php endif; ?>
	
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
// When a Contact Link is set in the Nav Menus options the Contact items link
// straight to it instead of opening the contact modal.
$contactLink = get_field( 'contact_link', 'options' );
$contactLinkUrl = ! empty( $contactLink['url'] ) ? $contactLink['url'] : '';
$contactLinkTarget = ! empty( $contactLink['target'] ) ? $contactLink['target'] : '';
$contactLinkAttr = $contactLinkTarget ? ' target="' . esc_attr( $contactLinkTarget ) . '" rel="noopener"' : '';
?>
<header class="site-header outer">
    <div class="inner">
        <h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
        <nav class="site-nav">
            <!-- Top menu section: quick links, social media, search -->
            <div class="nav-top">
                <ul class="quick-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-home">Home</a></li>
					<?php $quickLinks = get_field('quick_links', 'options'); ?>
					<?php if ($quickLinks) : ?>
                    <?php foreach($quickLinks as $link) : ?>
					<?php
					$linkTitle = isset($link['title']) ? trim((string) $link['title']) : '';
					$isContactLink = strtolower($linkTitle) === 'contact us';
					$useContactModal = $isContactLink && $contactLinkUrl === '';
					?>
                    <li>
						<?php if ($useContactModal) : ?>
						<a
							href="#"
							class="js-contact-modal-open"
							data-contact-modal-open="true"
							aria-haspopup="dialog"
							aria-controls="contact-modal"
						><?php echo esc_html($linkTitle); ?></a>
						<?php elseif ($isContactLink) : ?>
						<a href="<?php echo esc_url($contactLinkUrl); ?>"<?php echo $contactLinkAttr; ?>><?php echo esc_html($linkTitle); ?></a>
						<?php else : ?>
						<a href="<?php echo esc_url($link['link']); ?>"><?php echo esc_html($linkTitle); ?></a>
						<?php endif; ?>
					</li>
                    <?php endforeach; ?>
					<?php endif; ?>
                </ul>
                <ul class="social-links">
                    <li class="social-facebook"><a href="https://www.facebook.com/Communitycvs" aria-label="Facebook">FB</a></li>
                    <li class="social-instagram"><a href="https://www.instagram.com/newcommunitycvs/" aria-label="Instagram">IG</a></li>
					<li class="social-linkedin"><a href="https://www.linkedin.com/company/blackburn-with-darwen-cvs/" aria-label="LinkedIn">LI</a></li>
                </ul>
                <div class="contact-button">
					<?php if ($contactLinkUrl) : ?>
					<a href="<?php echo esc_url($contactLinkUrl); ?>"<?php echo $contactLinkAttr; ?>>Contact Us</a>
					<?php else : ?>
					<a
						href="#"
						class="js-contact-modal-open"
						data-contact-modal-open="true"
						aria-haspopup="dialog"
						aria-controls="contact-modal"
					>Contact Us</a>
					<?php endif; ?>
				</div>
                <button
                    type="button"
                    class="nav-menu-toggle js-nav-menu-toggle"
                    aria-expanded="false"
                    aria-controls="main-menu-root"
                    aria-label="Toggle menu"
                >
                    <span class="nav-menu-toggle-line" aria-hidden="true"></span>
                    <span class="sr-only">Menu</span>
                </button>
            </div>

            <!-- Bottom menu section: main dropdown menus -->
            <div class="nav-bottom">
			<?php
                                        $menuType = get_field( 'menu_type', 'options' );
                                        $isMinimalMenu = 'minimal' === $menuType;
                                        $mainMenu = get_field( $isMinimalMenu ? 'minimal_menu' : 'main_menu', 'options' );
                                        ?>
                <ul class="main-menu <?=  $menuType ?>" id="main-menu-root">
                                        
					<?php if ($mainMenu) : ?>
                    <?php $submenuIndex = 0; ?>
                    <?php foreach($mainMenu as $link) : ?>
                                        <?php
                                        $submenuIndex++;
                                        $submenuColumns = isset($link['submenu_columns']) ? $link['submenu_columns'] : array();
                                        $submenuColumnCount = $submenuColumns ? count($submenuColumns) : 0;
                                        $menuItemClasses = array();

                                        if ($submenuColumns) {
                                                $menuItemClasses[] = 'menu-item-has-children';
                                                $menuItemClasses[] = 'has-submenu';
                                                $menuItemClasses[] = $isMinimalMenu ? 'has-minimal-menu' : 'has-megamenu';
                                        }
                                        ?>
                                        <li class="<?php echo esc_attr( implode( ' ', $menuItemClasses ) ); ?>">
                        <a href="<?php echo esc_url( $link['link'] ); ?>"<?php if ($submenuColumns) : ?> aria-expanded="false" aria-controls="submenu-<?php echo (int) $submenuIndex; ?>"<?php endif; ?>><?php echo esc_html($link['title']); ?></a>
						<?php if ($submenuColumns) : ?>
                        <ul class="sub-menu <?php echo esc_attr( $isMinimalMenu ? 'minimal-menu' : 'megamenu' ); ?>" id="submenu-<?php echo (int) $submenuIndex; ?>" style="--megamenu-columns: <?php echo (int) $submenuColumnCount; ?>;">
							<?php foreach($submenuColumns as $column) : ?>
							<?php
							$columnAccentClass = '';
							if (!empty($column['column_accent']) && !is_child_theme()) {
								$columnAccentClass = ' ' . sanitize_html_class($column['column_accent']);
							}
							?>
                                                        <li class="submenu-column<?php echo esc_attr($columnAccentClass); ?><?php echo $isMinimalMenu ? ' submenu-column-minimal' : ''; ?>">
                                                                <?php if (!$isMinimalMenu && !empty($column['column_image'])) : ?>
								<div class="submenu-column-image<?php echo esc_attr($columnAccentClass); ?>" style="background-image: url(<?php echo esc_url($column['column_image']['sizes']['half-width']); ?>)"></div>
                                                                <?php elseif(!$isMinimalMenu && !is_child_theme()) : ?>
								<div class="submenu-column-accent-band<?php echo esc_attr($columnAccentClass); ?>"></div>
								<?php endif; ?>
                                                                <?php if (!$isMinimalMenu && !empty($column['title_link'])) : ?>
								<div class="submenu-column-title"><a href="<?php echo esc_url(get_permalink($column['title_link'])); ?>"><?php echo esc_html($column['column_title']); ?></a></div>
                                                                <?php elseif (!$isMinimalMenu) : ?>
								<div class="submenu-column-title"><?php echo esc_html($column['column_title']); ?></div>
								<?php endif; ?>
								<?php if (!empty($column['column_links'])) : ?>
								<ul class="submenu-column-links">
									<?php foreach($column['column_links'] as $columnLink) : ?>
									<li>
										<a href="<?php echo esc_url(get_permalink($columnLink['link'])); ?>"><?php echo esc_html($columnLink['title']); ?></a>
									</li>
									<?php endforeach; ?>
								</ul>
								<?php endif; ?>
							</li>
							<?php endforeach; ?>
                        </ul>
						<?php endif; ?>
                    </li>
                    <?php endforeach; ?>
					<?php endif; ?>
                    
                </ul>
            </div>
        </nav>
    </div>
</header>
<div class="contact-modal" id="contact-modal" hidden>
	<div class="contact-modal__backdrop" data-contact-modal-close></div>
	<div class="contact-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
		<button type="button" class="contact-modal__close" aria-label="Close contact modal" data-contact-modal-close>&times;</button>
		<div class="contact-modal__content">
			<h3 id="contact-modal-title">Get in Touch</h3>
			<p><a href="mailto:info@communitycvs.org.uk">Email us</a></p>
			<p>Telephone<br><strong>01254 583957</strong></p>
			<p>Visit Us:<br><span class="small">We're based at the Boulevard Centre (45 Railway Road) and 
Community Hub (35 Railway Road) in Blackburn.</span></p>
		</div>
	</div>
</div>
<main id="main" class="site-main">
