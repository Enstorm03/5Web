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
define( 'DB_NAME', 'web5' );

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
define( 'AUTH_KEY',         '5-g|3%Cs32wfpz7OT?u2jsLA+i@G;CU~=ASn4;+*YgUoIv!;:pO4S7tPvb2T~%k0' );
define( 'SECURE_AUTH_KEY',  '=-up`;W;m*#}F9|s>Hk5#xCN_?cVdREDeuB*E|LG4Q9zfqkf-}`eeOxt8Idl%m{J' );
define( 'LOGGED_IN_KEY',    'AX`tNV-uu]Xk;Xs ysgK;R*sW?^VXP<T[HF~@${shZt_qs>?jT?V+O[!@U!]0cjj' );
define( 'NONCE_KEY',        '}_s1`*&:_#zT~M9+>hd59&x?0Tml)W8%?h4;H 5;m+/#QIlF1MBm2O*f~:+PPM$P' );
define( 'AUTH_SALT',        's78d@L@~V5hwM4IhUL}V/oijFug>,Wb2j|cX5@UK@|#w3K/o1RXR0Shqk(8F*YY=' );
define( 'SECURE_AUTH_SALT', 'TBxHI#J>(zN{8Q|xdUpE`<.:MEXH,jmyulSn1.GqnB/}luQx,S4JBGNg@|TJ!td|' );
define( 'LOGGED_IN_SALT',   'J^7q{x^<Wz b8|}DuPz<U8sO_)7il@c]<`7RmaTUjGJ&8Es0A]hRB0!5dnz8|inh' );
define( 'NONCE_SALT',       'ag8>bQ#tg^9j}H?*,{Go4qIVd3)#}h*gtY(@1(b{%`w!x%+8:f2z91tat+BD3^xT' );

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
