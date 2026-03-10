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
define( 'DB_NAME', 'abcc' );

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
define( 'AUTH_KEY',         'uhc?;]>T^9Eidv$tVib(E h>t/MBwi}(,6Deqn30/x<dT,dbP,TG#!bpD#uia_&J' );
define( 'SECURE_AUTH_KEY',  'rvFfHc=xNXau*LC.e5vl$d%&D(R&&E+tHQ*T/o<GZ L=B0b[IE+@G/*,suzC]TIh' );
define( 'LOGGED_IN_KEY',    'oe!B/DP&^tzqTL1_$L~E`a}8/DF Kq9Bu4:]vEwmBeWzZoa<0|oYhKjL$7Xd|pRI' );
define( 'NONCE_KEY',        'PiKIhbkVzg:g]F>d@B?RM GAqovMY8kXkE}<$T[aPWj#ka=R,H?n;nO49[?Yg/B*' );
define( 'AUTH_SALT',        'gNdEB5CP<JiST3QruFnj%=>N&i7pjNDj!6!M9ayIeRB][mrGPY*JxH@|Rgcy;`Ey' );
define( 'SECURE_AUTH_SALT', ':-D4c/-eoe%D< U`4IO=[.sC7mqn)v  Ew(2]5GR0ShggM`Y[{QE$r})P9s#J1Yk' );
define( 'LOGGED_IN_SALT',   'v2!Z;x<@FlXocw(JMVKZFj8;B#/6t2{:tr94~9N*rPcFOl.%QXLU3Z>QZio|K+]|' );
define( 'NONCE_SALT',       '7]tM?(T|0{$ZHt^s}JT:+Oi.3}nCA|kfyy{!x8D@>kMxE#`UYs?NBzJn00n;RWG~' );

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
