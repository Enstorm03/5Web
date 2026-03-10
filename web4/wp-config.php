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
define( 'DB_NAME', 'web4' );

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
define( 'AUTH_KEY',         'tN$(_-#G>MeV[1#_k![.J{I;F,GMWEqk[:nFXgvzSJ L.&T~]4c&H)hA|,lvrHnS' );
define( 'SECURE_AUTH_KEY',  'uin9YaP ->+o/Q?`Jy2+[6O-}[~tciyORzvP5W>P22_CrIY/BNud!KFd}&21[ Hr' );
define( 'LOGGED_IN_KEY',    '7eU:%20njifT22[:=q6H1_ 8 -!N_12AP!exSQDYglDZ;G|S-do|8K@aOa;/Hqya' );
define( 'NONCE_KEY',        '>wH#8;%laEJ5[rKGq|(mp#B&iDY/7%<mw C}LS#yn%z/&=&-vMJDZ_i4!Ub_+6,|' );
define( 'AUTH_SALT',        ':ORrYv>{+{(2S_L0T7ZVpg,3;J5SZ3PMvJ_k?A|+~j&vRbxIl};,Eu+yVg-]#1zc' );
define( 'SECURE_AUTH_SALT', 'l_zOBS<vu]<c,!DW_*e/vIlrE!h_3Rf|MoEtLXk epj[9Hb;[xW![xv:=XzH*3A.' );
define( 'LOGGED_IN_SALT',   '#V1Vf3nDpVe1(r`5R.5#(FS-nx+9]i9 Vl}rNLC#9mmDcWm[mOv[-gD,{/oLIR^7' );
define( 'NONCE_SALT',       'R5/ zxz>_U@rh*_=UxjA,?OF*&s5$@4ekbRCLo^B>{W9>02gt{~kGz_<~8J]OP8S' );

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
