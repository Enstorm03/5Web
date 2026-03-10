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
define( 'DB_NAME', 'web3' );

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
define( 'AUTH_KEY',         'f^p{R^T_RS;T^p]}<yHn!c<P!~`)S(qkP=Gih&D|D9pS/[2.$j7M/chqnX(iv_{m' );
define( 'SECURE_AUTH_KEY',  '-Znw[:@E44y2MUaT7EvP@;OC:JiUY).u9IOB} Kx3lw55xF@=Y0] {R-jj=bgR`E' );
define( 'LOGGED_IN_KEY',    'Ww @GQU4v.P0@|K|!%hsA0)Z2|`3Mx@u:QVbe. j+.FivAHDXvluI!CYZEj24{:+' );
define( 'NONCE_KEY',        '9_!fK7b![QPF]{0.akkX?$m74`o[l-,+xd~sj2TraJzx&UYRjGJ+*Y ~J1}wg.*S' );
define( 'AUTH_SALT',        '7AhKu9)|$p@[Xy/l_]JYI(oR])dvw5t`V;{[Jg,V%[#TSp2;LD%{~Eo&/[<Z;mp/' );
define( 'SECURE_AUTH_SALT', 'A#YWf@,PLj3L^IV!JZA3Y<xx@4g4zGro A;HZm?i8VYub1g6rmm.gex{7R? prhB' );
define( 'LOGGED_IN_SALT',   '`TKUm-G2vuCQeV8/fn[3}iT hLl^/rJ&/;?<m6p#jh2bFt&gBM^;^W)^n3:gERMH' );
define( 'NONCE_SALT',       'dchX -?%^RFJNBoYqgMsl=kwKWioyd<V7=Hx*B]csg;GsHGYjCH1Od$[x*rA7ut<' );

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
