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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'e-commerce' );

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
define( 'AUTH_KEY',         ',B&|7j)rG],**yy)dAs]GA*MRc,x/iff^E>UcW.v1dAD~`(O1)]a&%doGO&@L,k{' );
define( 'SECURE_AUTH_KEY',  'wtSbBEu I$tonENcqT9B.qspo><raABkftH_yaID2uzIpo!SKhpmD+KI?;ZUp<M/' );
define( 'LOGGED_IN_KEY',    '>?B)gU4|4Et.Wzx7vV1|)T9o;mTa(/,Ww,*y$3m<vyUV 81eBJyV#Lxj83k~gBOW' );
define( 'NONCE_KEY',        '2laNs-jbzj)?$<$`Ej4oV=x7DN?Opu{;@q!!-6CmYXLiW? 5E+$}M0H+t5N0a*zr' );
define( 'AUTH_SALT',        '`LvU~nBWM]sskNl-9rS~fGH^,u{nEcIWh~`!1M EYG>P&bx{1>b,I9fpfCUCqJye' );
define( 'SECURE_AUTH_SALT', 'd(,#k4gJ!|fDYy-a9].t{:=c[{GjxMRKZH`{Z=r)h;I`mz.=fuM&M(_4M~B^MH1?' );
define( 'LOGGED_IN_SALT',   'iN((z}|l^OI=y<Y/iu@Z&2+-a:mCw%NoE1<k{o!hBf-^+2YMH~I<pWk;SoT!8*[c' );
define( 'NONCE_SALT',       'H3DLR<-Fz$;&sz2b`3g?J:wc&{}>hCZkaXqX|G5A5<)a6N<$m)>LsiL+G(64&,ol' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
