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
define( 'DB_NAME', 'shengitech' );
/** Database username */
define( 'DB_USER', 'root' );
/** Database password */
define( 'DB_PASSWORD', 'Admin@123#@!' );
/** Database hostname */
define( 'DB_HOST', 'localhost' );
/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );
/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );
define('FS_METHOD', 'direct');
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
define( 'AUTH_KEY',          '8b3,wXPKk_hBSoCZ59D^{Zz9iH}0V =2ZCdQ)Kx$q+b1Kw2gb$s$?!TY]Kxj1ax+' );
define( 'SECURE_AUTH_KEY',   '}e{S,|7M98H;Vhm@l<<B$|BkG]TktH!8rJ8c`!e(TNbi|KD7K[Wc&3^aOMVM{[;T' );
define( 'LOGGED_IN_KEY',     'wl:Mrw~?};a2(Xoi+*]:sdCg|P;Ua^[.bnQ(qU^QiR$2x x=RX$GY|qk,u`04lOV' );
define( 'NONCE_KEY',         '2dWFNPQ`l%zmbuI/(&?)].WrgryP=65%$MI6N6bx!.Oz`k68uW(<(cav{`RxhF1m' );
define( 'AUTH_SALT',         ';6.XQS|)QQ^U|e8JYEa{SJM*nLj/vf7]N9;t5Y%;H@)7/BZ;RB<7&-f@LL9:d>cg' );
define( 'SECURE_AUTH_SALT',  '2yGf8z>fJr>>=aRNc)~vP<@>!->O8_]wPgxNo,G7tb@1,tG%%dRuu?R8/biM=FdW' );
define( 'LOGGED_IN_SALT',    'O%n9yslI]B6.m2+S;GsKg:7JR$_iWG|!>8?jRhl5f=i]vHRkaW.6}<bTOVZdlAm-' );
define( 'NONCE_SALT',        '5jGfaTUqw387DBF;(M9hF+O^S >vB/UIA*F#iby>{:M:4glJ`jN7uMQ4Q<4CnSqI' );
define( 'WP_CACHE_KEY_SALT', 'VAS`fXQA_.G7oN>FrDU]c<H]h<%7v1fdd+UU7iJ}4CT/lXPBwa(,{}1Oa6NpVfZ<' );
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
	define( 'WP_DEBUG', true );
}
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';