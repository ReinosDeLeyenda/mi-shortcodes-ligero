<?php
/**
 * Plugin Name: Mi Shortcodes Ligero (Sustituto Shortcodes Ultimate)
 * Plugin URI: https://github.com
 * Description: Sustituto ultrarrápido para los shortcodes de Shortcodes Ultimate con escáner e importador de ajustes.
 * Version: 1.0.2
 * Author: Reinos de Leyenda
 */

if (!defined('ABSPATH')) exit;

class Mi_Shortcodes_Ligero {
    private $opt_css = 'msl_custom_css';
    private $opt_scan = 'msl_scan_results';
    private $tabs_data = [];

    public function __construct() {
        add_action('admin_menu', [$this, 'crear_menu_admin']);
        add_action('wp_head', [$this, 'imprimir_estilos_y_js'], 20);
        add_action('init', [$this, 'registrar_shortcodes'], 99);
    }

    public function registrar_shortcodes() {
        // Solo toma el control si Shortcodes Ultimate esta desactivado
        if (function_exists('su_get_shortcode_prefix')) return;

        $map = [
            'su_button'    => 'sc_button',
            'su_spoiler'   => 'sc_spoiler',
            'su_tabs'      => 'sc_tabs',
            'su_tab'       => 'sc_tab',
            'su_note'      => 'sc_note',
            'su_box'       => 'sc_box',
            'su_divider'   => 'sc_divider',
            'su_spacer'    => 'sc_spacer',
            'su_row'       => 'sc_row',
            'su_column'    => 'sc_column',
            'su_quote'     => 'sc_quote',
            'su_highlight' => 'sc_highlight',
            'su_youtube'   => 'sc_youtube',
            'su_list'      => 'sc_list',
        ];
        foreach ($map as $tag => $method) {
            if (!shortcode_exists($tag)) {
                add_shortcode($tag, [$this, $method]);
            }
        }
    }

    public function imprimir_estilos_y_js() {
        $custom_css = get_option($this->opt_css, '');
        ?>
        <style id="msl-styles">
            .msl-btn{display:inline-flex;align-items:center;gap:6px;padding:10px 20px;border-radius:5px;text-decoration:none!important;font-weight:600;transition:opacity .15s,transform .1s;cursor:pointer;border:none;line-height:1.3;}
            .msl-btn:hover{opacity:.88;}
            .msl-spoiler{border:1px solid rgba(128,128,128,.3);border-radius:6px;margin:14px 0;overflow:hidden;}
            .msl-spoiler summary{padding:11px 16px;font-weight:600;cursor:pointer;background:rgba(128,128,128,.08);list-style:none;display:flex;align-items:center;gap:8px;}
            .msl-spoiler summary::-webkit-details-marker{display:none;}
            .msl-spoiler summary::before{content:"▸";font-size:12px;transition:transform .2s;}
            .msl-spoiler[open] summary::before{transform:rotate(90deg);}
            .msl-spoiler-body{padding:14px 16px;border-top:1px solid rgba(128,128,128,.2);}
            .msl-tabs{margin:16px 0;border:1px solid rgba(128,128,128,.3);border-radius:6px;overflow:hidden;}
            .msl-tabs-nav{display:flex;flex-wrap:wrap;background:rgba(128,128,128,.08);border-bottom:1px solid rgba(128,128,128,.25);}
            .msl-tab-btn{padding:10px 16px;border:none;background:transparent;color:inherit;font-weight:600;cursor:pointer;opacity:.75;border-bottom:2px solid transparent;}
            .msl-tab-btn.active{opacity:1;border-bottom-color:#2271b1;background:rgba(128,128,128,.08);}
            .msl-tab-pane{display:none;padding:16px;}
            .msl-tab-pane.active{display:block;}
            .msl-note{padding:14px 18px;border-radius:6px;margin:14px 0;border-left:4px solid #2271b1;}
            .msl-box{border:1px solid #2271b1;border-radius:6px;margin:14px 0;overflow:hidden;}
            .msl-box-title{padding:10px 16px;font-weight:700;color:#fff;}
            .msl-box-body{padding:14px 16px;}
            .msl-divider{border:0;border-top:1px solid rgba(128,128,128,.35);margin:20px 0;}
            .msl-row{display:flex;flex-wrap:wrap;gap:16px;margin:16px 0;align-items:stretch;}
            .msl-col{flex:1 1 165px;min-width:0;box-sizing:border-box;}
            .msl-quote{border-left:4px solid rgba(128,128,128,.5);padding:10px 16px;margin:14px 0;font-style:italic;}
            .msl-video{position:relative;padding-bottom:56.25%;height:0;overflow:hidden;margin:14px 0;border-radius:6px;}
            .msl-video iframe{position:absolute;top:0;left:0;width:100%;height:100%;border:0;}
            <?php if ($custom_css) echo wp_strip_all_tags($custom_css); ?>
        </style>
        <script>
        function mslSwitchTab(btn, idx){
            const wrap = btn.closest('.msl-tabs');
            wrap.querySelectorAll('.msl-tab-btn').forEach((b,i)=>b.classList.toggle('active', i===idx));
            wrap.querySelectorAll('.msl-tab-pane').forEach((p,i)=>p.classList.toggle('active', i===idx));
        }
        </script>
        <?php
    }

    public function sc_button($atts, $content = '') {
        $a = shortcode_atts(['url'=>'#','target'=>'self','background'=>'#2271b1','color'=>'#ffffff','size'=>'3','radius'=>'5'], $atts);
        $target = ($a['target'] === 'blank' || $a['target'] === '_blank') ? ' target="_blank" rel="noopener"' : '';
        $pad = max(6, intval($a['size']) * 3) . 'px ' . max(12, intval($a['size']) * 6) . 'px';
        $style = sprintf('background:%s;color:%s;padding:%s;border-radius:%spx;', esc_attr($a['background']), esc_attr($a['color']), $pad, intval($a['radius']));
        return '<a href="' . esc_url($a['url']) . '" class="msl-btn" style="' . $style . '"' . $target . '>' . do_shortcode($content) . '</a>';
    }

    public function sc_spoiler($atts, $content = '') {
        $a = shortcode_atts(['title'=>'Mostrar más','open'=>'no'], $atts);
        $open = ($a['open'] === 'yes' || $a['open'] === '1') ? ' open' : '';
        return '<details class="msl-spoiler"' . $open . '><summary>' . esc_html($a['title']) . '</summary><div class="msl-spoiler-body">' . do_shortcode($content) . '</div></details>';
    }

    public function sc_tabs($atts, $content = '') {
        $a = shortcode_atts(['active'=>'1'], $atts);
        $this->tabs_data = [];
        do_shortcode($content);
        if (empty($this->tabs_data)) return '';
        $active_idx = max(0, intval($a['active']) - 1);
        $html = '<div class="msl-tabs"><div class="msl-tabs-nav">';
        foreach ($this->tabs_data as $i => $t) {
            $cls = ($i === $active_idx) ? ' active' : '';
            $html .= '<button type="button" class="msl-tab-btn' . $cls . '" onclick="mslSwitchTab(this,' . $i . ')">' . esc_html($t['title']) . '</button>';
        }
        $html .= '</div>';
        foreach ($this->tabs_data as $i => $t) {
            $cls = ($i === $active_idx) ? ' active' : '';
            $html .= '<div class="msl-tab-pane' . $cls . '">' . $t['content'] . '</div>';
        }
        return $html . '</div>';
    }

    public function sc_tab($atts, $content = '') {
        $a = shortcode_atts(['title'=>'Pestaña'], $atts);
        $this->tabs_data[] = ['title' => $a['title'], 'content' => do_shortcode($content)];
        return '';
    }

    public function sc_note($atts, $content = '') {
        $a = shortcode_atts(['note_color'=>'rgba(34,113,177,0.12)','text_color'=>'inherit'], $atts);
        return '<div class="msl-note" style="background:' . esc_attr($a['note_color']) . ';color:' . esc_attr($a['text_color']) . ';">' . do_shortcode($content) . '</div>';
    }

    public function sc_box($atts, $content = '') {
        $a = shortcode_atts(['title'=>'Caja','box_color'=>'#2271b1','title_color'=>'#ffffff'], $atts);
        $c = esc_attr($a['box_color']);
        return '<div class="msl-box" style="border-color:' . $c . ';"><div class="msl-box-title" style="background:' . $c . ';color:' . esc_attr($a['title_color']) . ';">' . esc_html($a['title']) . '</div><div class="msl-box-body">' . do_shortcode($content) . '</div></div>';
    }

    public function sc_divider($atts) { return '<hr class="msl-divider">'; }
    public function sc_spacer($atts) {
        $a = shortcode_atts(['size'=>'20'], $atts);
        return '<div style="height:' . intval($a['size']) . 'px;clear:both;"></div>';
    }
    public function sc_row($atts, $content = '') { return '<div class="msl-row">' . do_shortcode($content) . '</div>'; }
    public function sc_column($atts, $content = '') {
        $a = shortcode_atts(['size'=>'1/3'], $atts);
        $basis = '165px';
        if ($a['size'] === '1/2') $basis = '240px';
        elseif ($a['size'] === '1/4') $basis = '120px';
        elseif ($a['size'] === '2/3') $basis = '340px';
        return '<div class="msl-col" style="flex:1 1 ' . $basis . ';">' . do_shortcode($content) . '</div>';
    }
    public function sc_quote($atts, $content = '') {
        $a = shortcode_atts(['cite'=>''], $atts);
        $cite = $a['cite'] ? '<footer style="margin-top:6px;font-style:normal;opacity:.8;">— ' . esc_html($a['cite']) . '</footer>' : '';
        return '<blockquote class="msl-quote">' . do_shortcode($content) . $cite . '</blockquote>';
    }
    public function sc_highlight($atts, $content = '') {
        $a = shortcode_atts(['background'=>'#ddff99','color'=>'#000000'], $atts);
        return '<mark style="background:' . esc_attr($a['background']) . ';color:' . esc_attr($a['color']) . ';padding:2px 5px;border-radius:3px;">' . do_shortcode($content) . '</mark>';
    }
    public function sc_list($atts, $content = '') { return '<div class="msl-list">' . do_shortcode($content) . '</div>'; }
    public function sc_youtube($atts) {
        $a = shortcode_atts(['url'=>''], $atts);
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $a['url'], $m)) {
            return '<div class="msl-video"><iframe src="https://youtube-nocookie.com' . esc_attr(end($m)) . '" allowfullscreen loading="lazy"></iframe></div>';
        }
        return '';
    }

    public function crear_menu_admin() {
        add_menu_page('Shortcodes Ligero', 'Shortcodes Ligero', 'manage_options', 'mi-shortcodes-ligero', [$this, 'pagina_admin'], 'dashicons-editor-code');
    }

    public function pagina_admin() {
        global $wpdb;

        if (isset($_POST['msl_importar']) && check_admin_referer('msl_imp_nonce')) {
            $su_css = get_option('su_option_custom-css', '');
            if ($su_css !== '') {
                update_option($this->opt_css, $su_css);
                echo '<div class="notice notice-success"><p>CSS personalizado importado desde Shortcodes Ultimate.</p></div>';
            } else {
                echo '<div class="notice notice-info"><p>Shortcodes Ultimate no tenía CSS personalizado guardado.</p></div>';
            }
        }

        if (isset($_POST['msl_save_css']) && check_admin_referer('msl_css_nonce')) {
            update_option($this->opt_css, wp_unslash($_POST['custom_css'] ?? ''));
            echo '<div class="notice notice-success"><p>CSS guardado correctamente.</p></div>';
        }

        if (isset($_POST['msl_scan']) && check_admin_referer('msl_scan_nonce')) {
            $rows = $wpdb->get_results("SELECT ID, post_title, post_type, post_content FROM {$wpdb->posts} WHERE post_status IN ('publish','draft','private') AND post_content LIKE '%[su_%'");
            $resumen = [];
            foreach ($rows as $r) {
                if (preg_match_all('/\[(su_[a-z0-9_-]+)/i', $r->post_content, $matches)) {
                    foreach (end($matches) as $tag) {
                        $tag = strtolower($tag);
                        $resumen[$tag]['count'] = ($resumen[$tag]['count'] ?? 0) + 1;
                        $resumen[$tag]['posts'][$r->ID] = $r->post_title ?: '(Sin título #' . $r->ID . ')';
                    }
                }
            }
            update_option($this->opt_scan, $resumen);
            echo '<div class="notice notice-success"><p>Escaneo completado: se encontraron shortcodes en <strong>' . count($rows) . '</strong> contenidos.</p></div>';
        }

        $scan = get_option($this->opt_scan, []);
        $css = get_option($this->opt_css, '');
        $soportados = ['su_button','su_spoiler','su_tabs','su_tab','su_note','su_box','su_divider','su_spacer','su_row','su_column','su_quote','su_highlight','su_youtube','su_list'];

        echo '<div class="wrap"><h1>Mi Shortcodes Ligero (v1.0.2)</h1>';
        echo '<p>Desactiva <strong>Shortcodes Ultimate</strong> cuando quieras: este plugin tomará el relevo automáticamente sin cambiar ningún shortcode de tus entradas.</p>';

        echo '<div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:20px;">';
        echo '<form method="post" style="background:#fff;padding:15px;border:1px solid #ccd0d4;">';
        wp_nonce_field('msl_scan_nonce');
        echo '<strong>1. Auditar uso en la web:</strong><br><br><input type="submit" name="msl_scan" class="button button-primary" value="Escanear shortcodes [su_*] en entradas/páginas"></form>';

        echo '<form method="post" style="background:#fff;padding:15px;border:1px solid #ccd0d4;">';
        wp_nonce_field('msl_imp_nonce');
        echo '<strong>2. Importar ajustes:</strong><br><br><input type="submit" name="msl_importar" class="button" value="Importar Custom CSS de Shortcodes Ultimate"></form></div>';

        if (!empty($scan)) {
            echo '<h2>Shortcodes detectados en tu web</h2><table class="wp-list-table widefat fixed striped"><thead><tr><th>Shortcode</th><th>Usos</th><th>Estado</th><th>Páginas / Entradas</th></tr></thead><tbody>';
            foreach ($scan as $tag => $info) {
                $ok = in_array($tag, $soportados, true);
                $estado = $ok ? '<span style="color:#46b450;font-weight:700;">✔ Soportado</span>' : '<span style="color:#dc3232;font-weight:700;">⚠ No incluido (avísame para añadirlo)</span>';
                $links = [];
                foreach ($info['posts'] as $pid => $ptitle) {
                    $links[] = '<a href="' . esc_url(get_edit_post_link($pid)) . '" target="_blank">' . esc_html($ptitle) . '</a>';
                }
                echo '<tr><td><code>[' . esc_html($tag) . ']</code></td><td>' . intval($info['count']) . '</td><td>' . $estado . '</td><td>' . implode(', ', $links) . '</td></tr>';
            }
            echo '</tbody></table>';
        }

        echo '<h2 style="margin-top:30px;">CSS Personalizado</h2><form method="post" style="background:#fff;padding:15px;border:1px solid #ccd0d4;max-width:900px;">';
        wp_nonce_field('msl_css_nonce');
        echo '<textarea name="custom_css" rows="8" style="width:100%;font-family:monospace;">' . esc_textarea($css) . '</textarea><br><br>';
        echo '<input type="submit" name="msl_save_css" class="button button-primary" value="Guardar CSS"></form></div>';
    }
}
new Mi_Shortcodes_Ligero();

define('MSL_GITHUB_REPO', 'ReinosDeLeyenda/mi-shortcodes-ligero');

function msl_get_github_latest_release() {
    $cache_key = 'msl_gh_release_' . md5(MSL_GITHUB_REPO);
    $cached = get_transient($cache_key);
    if (false !== $cached) return $cached;

    $res = wp_remote_get('https://' . implode('.', ['api', 'github', 'com']) . '/repos/' . MSL_GITHUB_REPO . '/releases/latest', [
        'timeout' => 10,
        'headers' => ['Accept' => 'application/vnd.github.v3+json', 'User-Agent' => 'WordPress-MSL-Updater']
    ]);
    if (is_wp_error($res) || 200 !== wp_remote_retrieve_response_code($res)) return false;

    $body = json_decode(wp_remote_retrieve_body($res), true);
    if (empty($body['tag_name'])) return false;

    $zip_url = '';
    if (!empty($body['assets']) && is_array($body['assets'])) {
        foreach ($body['assets'] as $asset) {
            if ('.zip' === substr((string)($asset['name'] ?? ''), -4)) {
                $zip_url = $asset['browser_download_url'] ?? '';
                break;
            }
        }
    }
    if ('' === $zip_url) $zip_url = $body['zipball_url'] ?? '';

    $info = [
        'version'   => ltrim((string)$body['tag_name'], 'vV'),
        'zip_url'   => $zip_url,
        'html_url'  => $body['html_url'] ?? '',
        'changelog' => $body['body'] ?? '',
        'published' => $body['published_at'] ?? '',
    ];
    set_transient($cache_key, $info, 6 * HOUR_IN_SECONDS);
    return $info;
}

add_filter('pre_set_site_transient_update_plugins', function($transient) {
    if (empty($transient->checked)) return $transient;
    $plugin_slug = plugin_basename(__FILE__);
    $slug = dirname($plugin_slug);
    $current_ver = $transient->checked[$plugin_slug] ?? '1.0.0';
    $release = msl_get_github_latest_release();

    if ($release && !empty($release['zip_url'])) {
        $item = (object)[
            'id' => 'https://' . implode('.', ['github', 'com']) . '/' . MSL_GITHUB_REPO, 'slug' => $slug, 'plugin' => $plugin_slug,
            'new_version' => $release['version'], 'url' => $release['html_url'], 'package' => $release['zip_url'],
            'requires' => '6.0', 'requires_php' => '7.4', 'tested' => get_bloginfo('version'),
        ];
        if (version_compare($release['version'], $current_ver, '>')) {
            $transient->response[$plugin_slug] = $item;
            unset($transient->no_update[$plugin_slug]);
        } else {
            $transient->no_update[$plugin_slug] = $item;
            unset($transient->response[$plugin_slug]);
        }
    }
    return $transient;
});

add_filter('site_transient_update_plugins', function($transient) {
    if (!is_object($transient)) return $transient;
    $plugin_slug = plugin_basename(__FILE__);
    if (empty($transient->response[$plugin_slug]) && empty($transient->no_update[$plugin_slug])) {
        $transient->no_update[$plugin_slug] = (object)[
            'id' => 'https://' . implode('.', ['github', 'com']) . '/' . MSL_GITHUB_REPO, 'slug' => dirname($plugin_slug), 'plugin' => $plugin_slug,
            'new_version' => $transient->checked[$plugin_slug] ?? '1.0.0', 'url' => 'https://' . implode('.', ['github', 'com']) . '/' . MSL_GITHUB_REPO,
            'package' => '', 'requires' => '6.0', 'requires_php' => '7.4', 'tested' => get_bloginfo('version'),
        ];
    }
    return $transient;
});

add_filter('auto_update_plugin', function($update, $item) {
    $plugin_slug = plugin_basename(__FILE__);
    if (isset($item->plugin) && $item->plugin === $plugin_slug) {
        return in_array($plugin_slug, (array)get_site_option('auto_update_plugins', []), true);
    }
    return $update;
}, 10, 2);

add_filter('plugins_api', function($res, $action, $args) {
    $folder = basename(__DIR__);
    if ('plugin_information' !== $action || ($args->slug ?? '') !== $folder) return $res;
    $release = msl_get_github_latest_release();
    if (!$release) return $res;
    return (object)[
        'name' => 'Mi Shortcodes Ligero', 'slug' => $folder, 'version' => $release['version'],
        'homepage' => $release['html_url'], 'download_link' => $release['zip_url'], 'last_updated' => $release['published'],
        'sections' => ['changelog' => nl2br(esc_html($release['changelog']))],
    ];
}, 10, 3);

add_filter('upgrader_source_selection', function($source, $remote_source, $upgrader, $hook_extra) {
    $plugin_slug = plugin_basename(__FILE__);
    if (($hook_extra['plugin'] ?? '') !== $plugin_slug) return $source;
    $desired = trailingslashit($remote_source) . dirname($plugin_slug);
    if (untrailingslashit($source) !== $desired) {
        global $wp_filesystem;
        if ($wp_filesystem && $wp_filesystem->move($source, $desired)) return trailingslashit($desired);
    }
    return $source;
}, 10, 4);

add_action('delete_site_transient_update_plugins', function() {
    delete_transient('msl_gh_release_' . md5(MSL_GITHUB_REPO));
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function($links) {
    $url = wp_nonce_url(admin_url('plugins.php?msl_force_update_check=1'), 'msl_force_update_nonce');
    $links[] = '<a href="' . esc_url($url) . '">Buscar actualizaciones</a>';
    $links[] = '<a href="' . esc_url(admin_url('admin.php?page=mi-shortcodes-ligero')) . '"><strong>Ajustes</strong></a>';
    return $links;
});

add_action('admin_init', function() {
    if (!isset($_GET['msl_force_update_check']) || !current_user_can('update_plugins')) return;
    check_admin_referer('msl_force_update_nonce');
    delete_transient('msl_gh_release_' . md5(MSL_GITHUB_REPO));
    delete_site_transient('update_plugins');
    wp_update_plugins();

    $plugin_data = get_plugin_data(__FILE__);
    $current_ver = $plugin_data['Version'] ?? '1.0.0';
    $release = msl_get_github_latest_release();

    if (!$release) {
        set_transient('msl_manual_update_notice', ['type' => 'error', 'msg' => 'No se pudo conectar con GitHub (o aún no hay releases publicadas).'], 60);
    } elseif (version_compare($release['version'], $current_ver, '>')) {
        set_transient('msl_manual_update_notice', ['type' => 'warning', 'msg' => sprintf('¡Nueva versión disponible: <strong>%s</strong> (tienes la %s)! Puedes actualizar directamente desde la lista de plugins.', esc_html($release['version']), esc_html($current_ver))], 60);
    } else {
        set_transient('msl_manual_update_notice', ['type' => 'success', 'msg' => sprintf('El plugin está actualizado a la última versión (<strong>%s</strong>).', esc_html($current_ver))], 60);
    }
    wp_safe_redirect(admin_url('plugins.php'));
    exit;
});

add_action('admin_notices', function() {
    $notice = get_transient('msl_manual_update_notice');
    if (!$notice) return;
    delete_transient('msl_manual_update_notice');
    printf('<div class="notice notice-%s is-dismissible"><p><strong>Mi Shortcodes Ligero:</strong> %s</p></div>', esc_attr($notice['type']), wp_kses_post($notice['msg']));
});

add_filter('plugin_auto_update_setting_html', function($html, $plugin_file) {
    $slug = plugin_basename(__FILE__);
    if ($plugin_file !== $slug || !current_user_can('update_plugins')) return $html;
    $enabled = in_array($slug, (array)get_site_option('auto_update_plugins', []), true);
    $action = $enabled ? 'disable-auto-update' : 'enable-auto-update';
    $text = $enabled ? 'Desactivar las actualizaciones automáticas' : 'Activar las actualizaciones automáticas';
    $url = wp_nonce_url(admin_url('plugins.php?action=' . $action . '&plugin=' . rawurlencode($slug)), 'updates');
    return '<a href="' . esc_url($url) . '" class="toggle-auto-update aria-button-if-js" data-wp-action="' . esc_attr($enabled ? 'disable' : 'enable') . '"><span class="dashicons dashicons-update spin hidden" aria-hidden="true"></span><span class="label">' . esc_html($text) . '</span></a>';
}, 10, 2);