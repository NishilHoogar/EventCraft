<?php
/**
 * Template Name: Project Code of Conduct (Plugin)
 * Description: A page to display the event's Code of Conduct.
 */

$upload_dir = wp_upload_dir();
$data_dir = $upload_dir['basedir'] . '/project-data';
$global_settings_file = $data_dir . '/site-settings.json';
$global_theme_settings_file = $data_dir . '/theme-settings.json';
$navigation_file = $data_dir . '/navigation.json';

if (!file_exists($global_settings_file)) { file_put_contents($global_settings_file, '{"site_logo_url": ""}'); }
if (!file_exists($global_theme_settings_file)) { file_put_contents($global_theme_settings_file, '{"brand_color": "#D51007", "background_color": "#f8f9fa", "text_color": "#0b0b0b"}'); }

$global_settings_data = json_decode(file_get_contents($global_settings_file), true);
$theme_settings_data = json_decode(file_get_contents($global_theme_settings_file), true);
$navigation_data = file_exists($navigation_file) ? json_decode(file_get_contents($navigation_file), true) : [];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <style>
      :root {
        --brand: <?php echo esc_html($theme_settings_data['brand_color'] ?? '#D51007'); ?>;
        --bg: <?php echo esc_html($theme_settings_data['background_color'] ?? '#f8f9fa'); ?>;
        --text: <?php echo esc_html($theme_settings_data['text_color'] ?? '#0b0b0b'); ?>;
      }
    </style>
    <style>
        html, body { margin: 0; background: var(--bg); color: var(--text); font-family: Inter, system-ui, sans-serif; }
        * { box-sizing: border-box; }
        a { color: var(--brand); text-decoration: none; }
        img { max-width: 100%; height: auto; display: block; }
        .site-logo { height: 36px; width: auto; }
        .container { width: 100%; max-width: var(--container); margin: 0 auto; padding: 24px; }
        .nav { position: sticky; top: 0; background: rgba(255,255,255,.9); backdrop-filter: blur(6px) saturate(120%); border-bottom: 1px solid #00000010; z-index: 60; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; }
        .nav-links { display: flex; gap: .6rem; align-items: center; }
        .nav-links a { padding: .4rem .6rem; border-radius: 999px; font-weight: 600; color: #222; font-size: 0.9rem; }
        .nav-links a:hover { background: #00000006; }
        .admin-bar .nav { top: 32px; }
        @media (max-width: 782px) { .admin-bar .nav { top: 46px; } }

        .page-hero { text-align: center; padding: 60px 20px; background: #fff; margin-bottom: 30px; }
        .page-hero h1 { margin: 0 0 10px; font-size: 2.5rem; color: var(--brand); }
        .page-hero p { color: var(--muted); font-size: 1.1rem; max-width: 70ch; margin: 0 auto; }

        .main-content { background: #fff; padding: 30px 40px; border-radius: var(--card-radius); box-shadow: var(--shadow); }
        .main-content h2 { font-size: 1.8rem; color: var(--brand); margin-top: 2.5rem; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .main-content h2:first-of-type { margin-top: 0; }
        .main-content p, .main-content li { line-height: 1.7; color: #333; }
        .main-content ul { padding-left: 20px; }
        .main-content strong { color: #111; }
    </style>
    <style>
        /* Nav Dropdown Styles */
        .nav-dropdown { position: relative; }
        .nav-dropdown-toggle {
            padding: .4rem .6rem;
            border-radius: 999px;
            font-weight: 600;
            color: #222;
            background: transparent;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .nav-dropdown-toggle:hover { background: #00000006; }
        .nav-dropdown-content {
            display: none; position: absolute; background-color: #f9f9f9; min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); z-index: 1; border-radius: 8px; overflow: hidden;
            left: 0;
        }
        .nav-dropdown-content a { color: black; padding: 12px 16px; text-decoration: none; display: block; font-weight: 500; }
        .nav-dropdown-content a:hover { background-color: #f1f1f1; }
        .nav-dropdown:hover .nav-dropdown-content { display: block; }
        .nav-links-main .nav-dropdown-content a { padding: .4rem .6rem !important; white-space: nowrap; }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <header class="nav" role="banner">
      <div class="container nav-inner">
        <?php
            $logo_url = $global_settings_data['site_logo_url'] ?? plugins_url( '../assets/images/logo.png', __FILE__ );
        ?>
        <a href="<?php echo esc_url( home_url( '/events/' ) ); ?>">
            <img src="<?php echo esc_url($logo_url); ?>" alt="Logo" class="site-logo">
        </a>
        <nav class="nav-links" role="navigation" aria-label="Primary">
            <a href="<?php echo esc_url( home_url( '/events/' ) ); ?>">Upcoming Events</a>
            <a href="<?php echo esc_url( home_url( '/past-events/' ) ); ?>">Past Events</a>
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'code-of-conduct' ) ) ); ?>" style="background: #00000006;">Code of Conduct</a>
        </nav>
      </div>
    </header>

    <main>
        <header class="page-hero">
            <h1>Code of Conduct</h1>
            <p>Our commitment to a safe, respectful, and harassment-free event experience for everyone.</p>
        </header>

        <div class="container">
            <div class="main-content">
                <h2>MyProject Event Code of Conduct</h2>
                <p>MyProject is committed to providing a safe, inclusive, and harassment-free experience for everyone at our events — whether in person or online. Our events are spaces for open collaboration, learning, and innovation in the open source community, and we expect all participants to uphold these values.</p>
                
                <h3>Expected Behavior</h3>
                <ul>
                    <li>Treat everyone with respect, kindness, and professionalism.</li>
                    <li>Follow this Code of Conduct, your organization's workplace policies, and applicable laws.</li>
                    <li>Contribute to a welcoming environment that encourages open discussion and mutual respect.</li>
                </ul>
                
                <h3>Unacceptable Behavior</h3>
                <p>Harassment in any form is not tolerated. This includes, but is not limited to:</p>
                <ul>
                    <li>Offensive verbal comments or imagery related to gender, race, religion, disability, or appearance</li>
                    <li>Intimidation, stalking, or sustained disruption of talks or activities</li>
                    <li>Harassing photography, recording, or unwelcome physical contact</li>
                    <li>Sexualized language, imagery, or attire at talks, booths, or online spaces</li>
                </ul>
                
                <p>Participants asked to stop unacceptable behavior are expected to comply immediately.</p>
            </div>
        </div>
    </main>
</div>

<?php wp_footer(); ?>
</body>
</html>