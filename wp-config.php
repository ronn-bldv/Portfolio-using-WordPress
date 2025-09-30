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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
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
define( 'AUTH_KEY',         'r?}S=D1jrr_zLOs>eyk82Gd%f:Y;Y4m]2SDXv{p~*~t#6uoe}Hn(*ZV`GoyNF`q!' );
define( 'SECURE_AUTH_KEY',  'RJnedn.Ma !keX]BzEPNaU[S,J0#UrBz*C?gnX!ewy|X(Q`Fz:;1Z&LL%w.3|N|h' );
define( 'LOGGED_IN_KEY',    '}d=3.~hcF.0Rbyh}m<&-7P712|`=t0?IYB>8eRa1B$(%QyKM!NE |,)xdrY59$iP' );
define( 'NONCE_KEY',        'xJ=d*&%r?8G9TU$2e2|N)k$OGECSe}MzY#$rOS.du rROAgX_#5G u,L>BKtnLw0' );
define( 'AUTH_SALT',        'lbaz4??klcNF-T/L,4Rs6C9,2CIN!f?k){AY8hf4/Uv8L87rW+%e aTd:%$jX-BA' );
define( 'SECURE_AUTH_SALT', 'FkCUjHes@eS#OyWx<H>2,u9exJb<Sy=|4?6cqO#f*.~RLBu#LIGxrO]r[5V;c4#e' );
define( 'LOGGED_IN_SALT',   'WVJN7X<`Z.G{]zJQK0=m(sNTjMt^vjm*6:dAG,Vx[0CS*2.b.lM3~v^)(&2>posA' );
define( 'NONCE_SALT',       'p}SxzhLmq}dn<#iWF#XZ&nP{f+-bgb*oB(^F>,AfwNNDo0]P|m6[gQ2Q`i s=,FP' );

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
