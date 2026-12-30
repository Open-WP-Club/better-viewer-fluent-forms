<?php
/**
 * Plugin Name: Client Fluent Submissions
 * Tested up to: 7.1.4
 * Description: A focused, client-friendly Fluent Forms submissions viewer.
 * Author: OpenWPClub.com
 * Author URI: https://openwpclub.com
 * Plugin URI: https://openwpclub.com/plugins/client-fluent-submissions/
 * Version: 1.2.0
 * Requires PHP: 8.2
 * Text Domain: client-fluent-submissions
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.8
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'CFS_VERSION', '1.2.0' );
define( 'CFS_FILE', __FILE__ );
define( 'CFS_DIR', plugin_dir_path( __FILE__ ) );
define( 'CFS_URL', plugin_dir_url( __FILE__ ) );

require_once CFS_DIR . 'includes/config.php';
require_once CFS_DIR . 'includes/submissions.php';
require_once CFS_DIR . 'includes/admin-page.php';

register_activation_hook( __FILE__, array( 'CFS_Admin_Page', 'activate' ) );

add_action(
	'plugins_loaded',
	static function () {
		load_plugin_textdomain( 'client-fluent-submissions', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
		CFS_Admin_Page::init();
	}
);
