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
define( 'DB_NAME', 'root' );
/* define( 'DB_NAME', 'ebac' ); */

/** Database username */
define( 'DB_USER', 'root' );
/* define( 'DB_USER', 'ebac_user' ); */

/** Database password */
define( 'DB_PASSWORD', 'localhost' );
/* define( 'DB_PASSWORD', '@NVEk4FdOgE7]V0F' ); */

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
define( 'AUTH_KEY',          '4`}:jww~39t#C)IP=9`J!Y )|t>9in^_UAHGWZ<L0Vm0j-G=<,]X8Gey/dqqDH!@' );
define( 'SECURE_AUTH_KEY',   'U rbfx8RqE?G[]_*(x+f1U_.!NFGa7p2$L!7tmbh^V9,p+q|S1@&OM1-w01(t&5>' );
define( 'LOGGED_IN_KEY',     'DhvXzx12<cywg($ufV19?w%C@i+%V&P@,9m^DM)lLS]=zEaI{>nuzLbUu*LW]hL{' );
define( 'NONCE_KEY',         ')c2/9z?GDHpYQ r2a1uTDo7Umn>0,vlNgHVKm:FG|6S0h/O~< |El?U^mMyiP{Fr' );
define( 'AUTH_SALT',         '}tru]Iea>z6|xAf85+%V<!udrhCG}U^2 xGzA?jj_$;:4n=Ht+{7IB{@;V>n)xN4' );
define( 'SECURE_AUTH_SALT',  '%<p3y!:IZj_Fb$ o8f**gDm34o3//Fg$fTD7B5/M=Htf.-)4UA.%f-e8hB=auJl$' );
define( 'LOGGED_IN_SALT',    'O Q-#L,]ylH_zoKy)==3L!(f <pO)/JjITJaqIHvy]EWo4o:<l6g/agBKToip_`:' );
define( 'NONCE_SALT',        '9Kr2AbGgUsFqD20djd@oCuzL ,d+!Rl(o6qK@|9/r7=:yCuU }Ca8{d=nO}uP,@$' );
define( 'WP_CACHE_KEY_SALT', 'y$B$*]6bL=vTvB *P5D7J:]fGHf&O=Jzxog8dd^pL3b?YU:Q+aX eZUwL{*aZ}BS' );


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
