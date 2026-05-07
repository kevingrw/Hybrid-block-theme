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
define( 'AUTH_KEY',          'Q{gi*;wnJEPQZoVp8C]2$5~.knU#J_TR.qtG#@^/Sy7k3(kbv7rycy_kK?09Nu9v' );
define( 'SECURE_AUTH_KEY',   ')x8mZg9>IW&=ov:0(sRUSqYJtF-A4+E`}rJLwvU?dY.;[e1#I <]G?.p~xy#)~R/' );
define( 'LOGGED_IN_KEY',     'Q88Q<7UroKaAi>FdWaKtjL0.4)}d gTo:vM4e>e[)F9owhu#j)*1TkqqeTp<71y-' );
define( 'NONCE_KEY',         'tNSAXzMQtN[uc%#WJ?wHE~zRq&`j7.hM4N1KfK(nbfYA5*h96Wytr!)(h1uAH68j' );
define( 'AUTH_SALT',         '9p<28<>un?q>0>8n<urZiRvek$|V?2b;gZ9ho3~vIg$m[Ot2YM~4c6aS@|OEMZ9P' );
define( 'SECURE_AUTH_SALT',  'fs$De@J0Ag`>F79<`-/T<-#a,j5A5| -x:]p{X_]]%UE$h4[0gpF D!KFXcs4f3&' );
define( 'LOGGED_IN_SALT',    'gi0|Mp[53zB.PK,Wz|`9vZ%AC4pwNRJyuFMR|b<l>1;smDYqAMl1z=B`<8I4hij0' );
define( 'NONCE_SALT',        '!u;>3fK+KVl1iN]IrR3m 0EFIwz)zN!NWyrxp__gz7Iq@N< z1.Pl8ycIkuFmF7V' );
define( 'WP_CACHE_KEY_SALT', '.FZgn1ti?g]N.kY`(_4rtg?8AnM%5$Y*4R`%S q|{_-w8wVQa]kBT$7SD~!dd;Ep' );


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
