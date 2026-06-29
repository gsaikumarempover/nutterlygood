<?php
/**
 * WordPress configuration for local XAMPP development.
 */

define( 'DB_NAME', 'nutterlygood' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define('AUTH_KEY',         'c$-{,B>/@4 I+wk/< 67Q/,(_,[@wh:,IpbeF+YY$G>CkD0@Z|z^O_s7c<KCJX[Q');
define('SECURE_AUTH_KEY',  '8SgNG)Os,T e:VjfE=tKUtZoMHwhjYM#Fl ;6b)t=x=1Ee%tpk#LOFBnL6ln4JTg');
define('LOGGED_IN_KEY',    'i4f/C4ylL~.d~4a_Y/o,53YzC>LgL10:ch8fagkuZ]dZC}|U5YTgP+K`(5nyid35');
define('NONCE_KEY',        'U`<O8T({|-K8:s1->vl[(!8yLt-p>/sn:jho1y@Ehc)|L(_2h  EDf-%?iE:.Z!#');
define('AUTH_SALT',        'ffk,,]YgO(_z%5j@o8mYJRfx<}_8GBeOAR4Q,h9)v^DqQQJM3H`s2{h%6sfUdb31');
define('SECURE_AUTH_SALT', '+xzp4J02*+oO3]-Xgxhu$>0zPyB,k7k!iS-2<rZ/w,4rh4EL|1SH,DtU+)-He9a/');
define('LOGGED_IN_SALT',   'kHa46AX!pO.0y+%+$)|nk.&QzwPZ;D,]=H^1D/ZyYO9sK+IF;S&?XT|QOh*-4.jK');
define('NONCE_SALT',       'qAN0%^O*9y[pY[|Ij8#Vr8whV,+%hR#fZ$q=5?P`I1-wY4B(|VK:*nSJNIDZCOw~');

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', false );
define( 'CONCATENATE_SCRIPTS', true );
define( 'COMPRESS_SCRIPTS', true );
define( 'COMPRESS_CSS', true );
define( 'DISABLE_WP_CRON', true );
define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );
define( 'AUTOSAVE_INTERVAL', 300 );
define( 'EMPTY_TRASH_DAYS', 7 );
define( 'WP_POST_REVISIONS', 5 );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';