<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'H~`O5AlZlGa&n;0xD(nAk@Q>Ezq%m>bXsCw*WHk_$wS0N[zTHKp/2kmaZvf Zsdd' );
define( 'SECURE_AUTH_KEY',  'g*XNPeusM9#%e5y@crs3ZqCy#tat0{bNH 7RNe-OQ(t=dd4Zu912f)SMcUX;fzfk' );
define( 'LOGGED_IN_KEY',    '.h=-ozG,OH2AQ2G9X!F,rojL,Vd[@jw ,`?7*0G?-YMA0492G?j_$g{PU+e$;rYW' );
define( 'NONCE_KEY',        'KJs:B@>>M$]vc}O2rK,22I({vR(GFY30L/W;E7IyrUR_<V^d7rhST<oYn]`z<_?&' );
define( 'AUTH_SALT',        ',#&vZ_x|}7OlK+.d%WF-6<EeEE[uvp@n{vFvYMIX*oT&y9-7u4!v}F6, h(n{4h(' );
define( 'SECURE_AUTH_SALT', '~^j{Zm3]k6A=S/,ftn~9j^?0n,yMh2`%:.3tF{AvP =4uAwtBKpS]QW/%EyJRP*[' );
define( 'LOGGED_IN_SALT',   '<}s=hmcMEaY-iN+U*gjx_%bi2Dc,t2J5c@%J5,ki1wOEc)+01{*ZiG5cR@/rVy=,' );
define( 'NONCE_SALT',       '[D#16C;]5X!jGbteKxO,Rn6`k<gBT~A{ K9{|Hexz/`s2VjJ4L6eyyai@i#dsBk2' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
