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
define( 'AUTH_KEY',          'do_=MvbT!GQ&$M-$BuuEo |Wt:qV0eRpw7JLLws>h@T+m0L~[Ddk|3Fq1,d~hBY>' );
define( 'SECURE_AUTH_KEY',   '8{OK{bxBB|2NbTDBAKsI.WDtKMa_:WVQ!Pr5$#z}gm*_,oE:~6Hrgy7UXa4)B/*k' );
define( 'LOGGED_IN_KEY',     ':;/Z8iKV.5@{^,#wf^^X`z?V6mKb?mpytw!Roj~Td.;+cdYkUR*UOPT?P%aBFAZI' );
define( 'NONCE_KEY',         ']B/*C5^Z<s-FwgD5UHO}JQ$E;`iR(%:l?5X^3tga1!gdwF4!4X3-pS(nVlq3Bfai' );
define( 'AUTH_SALT',         ';bYi{z_(m(Imi#B? ^rSC{:#92)QNjy[[JgvB578,5#9m~e66T.3&juT;u&#?6gq' );
define( 'SECURE_AUTH_SALT',  'HkZY=~VGO2czsRxdyf(qz=Z<{$,;6K3kSeL]*6yfB/tq{.{|]CN(>TR*#GbQjqlG' );
define( 'LOGGED_IN_SALT',    'm<sy{oMi!2re u)~J4^1bs_Wk>JSAefWW6Uj7h25z8}*,|kPQwbzE&?$23URa-RX' );
define( 'NONCE_SALT',        '6|}}h_`na)Xot-^2wSn.vC=>SbZ}9>@G?ZaN#r7||R|*9%,v#:?ly,s*#cV9PH=H' );
define( 'WP_CACHE_KEY_SALT', 'Pznd!99-VcbKST}L<QM$]WjNv$;kHWfu]@5}qj|x]acDB?OVG3Ry39WUi?WRN_.>' );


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
