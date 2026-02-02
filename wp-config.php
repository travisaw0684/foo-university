<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '=v;w)e&p.!q)pec@Le!^ST>>w-BF?~(>NaX4HnBcdjmxVM+Wb.ZD7@/iB{/YWTJX' );
define( 'SECURE_AUTH_KEY',   'NDh9p_R0WvZ.^vrkN&}Nmto~GYDjV$3vLcOtgc:QIDdjzCM&g.q7iJ>ytkpd67rX' );
define( 'LOGGED_IN_KEY',     '=$n&5(b]-39.OtrXe(PZ&?&X[6*>9#C05oCVC8B>1jL6:9&1,m-aYj-*^eIL<Uo,' );
define( 'NONCE_KEY',         'kP%$hG}{Y]CPK?1LevTS6X*^3W=ua2&yjgtCaOdz:1PBARRaV.Q5D#p6*P}HR?[s' );
define( 'AUTH_SALT',         'uBl[!q$/vpzi/d6u}yAhQ0.-S,{3+x(Z!(q<TO UEz|:O`@%0|/7`n%fv0j/fBiV' );
define( 'SECURE_AUTH_SALT',  '|Ku1.xy@7&W7k@*PN={;a};9C&JF>n8q10`/Nz2!Yj)LWla3Zpqk6?c[VLxCzh|?' );
define( 'LOGGED_IN_SALT',    ')pIL{LH]$j3KIk0QN<yFwS<W?o/F#?K!f|!D*(+m{ch7Y*1l+3;/>Ww>|SEThX9}' );
define( 'NONCE_SALT',        'M|%W#1^?N)yYO:oBDt|&PqDsBW%WB|L*AdBF{gB#A^JV#A,ms;y^q9/F${Vb=5FD' );
define( 'WP_CACHE_KEY_SALT', '8UgE_@&S#;]plJdS={[;fEl_?IQ.|i>Y<M 3tgKBMjrcZT0!yjIE|GF&P@$jxCfy' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
