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
define( 'AUTH_KEY',          'lr_>f1UEuT@H-bk)Ox7GNG4c.-l_)z%fILNUbOm1jmY#FZ4ZI92v{KT{TxBi>k!P' );
define( 'SECURE_AUTH_KEY',   'K%^yAkqlu]6^S&uzdjMRNh@=d0Byw,zT&ok@gPnRVlb_]c.rV}H87/_A:G|Z|,c8' );
define( 'LOGGED_IN_KEY',     '_02aQ9/*)5cHP2ZQP?5A7+Cs)hy^r)^T^PDGO?8!OLg!8EMh+8^a]>Urk>0XIQ7k' );
define( 'NONCE_KEY',         '&i!7`ZH6c ]Y7@Yj%3AsTA&BAQ#lIz.;WW&.Qh{cGL4*wUA2B9bNg@(Y<m&~oag8' );
define( 'AUTH_SALT',         'J ANXz+>L^+xF#ya8H(J[ F #Ak{qLWoYaUGUH6jt2JeWT~G|PqF:?|BkG]*6?SN' );
define( 'SECURE_AUTH_SALT',  'K0.+/ nZ+Y?d=+%w}$*0CJC @$zA>p<eU4glJLV4H!jXJHIB|OYoLmIISbN5HD15' );
define( 'LOGGED_IN_SALT',    '/]9}_b2&x<QemBl4?RRW4rD|>o[l8E4&7Py? XJ^+to~*/%4>D<FTy~qsHur#*2q' );
define( 'NONCE_SALT',        'YX*pBcXnRh+}b$*I4fin]ZLe3,h{];nI_rc8RmlsUo&`q+WV(.*zl]%5J/d8ur50' );
define( 'WP_CACHE_KEY_SALT', 'OjNYzQ0xcf_svG?$&U,&fjx?,>nW^:Xs2d9lPFRYSY*%[#V,|<Xg;IEIy8;?M/r,' );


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
