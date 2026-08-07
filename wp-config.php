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
define( 'DB_NAME', 'thedogplace' );

/** Database username */
define( 'DB_USER', 'armelworpress' );

/** Database password */
define( 'DB_PASSWORD', 'azertyuioP@123' );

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
define( 'AUTH_KEY',         '*0j3u+7|_ r%=XlWww;~-hA/^8:@xfK:<G1P%paD7n7=%^{sl yi:$zW!-o1g1q9' );
define( 'SECURE_AUTH_KEY',  'BDflYQ+!;G8U0EOwJPBMxmDWYK8nGwV4Cx^[@ )oXp.d9#}5?(YpAXnQbG%q0qvC' );
define( 'LOGGED_IN_KEY',    'XT3Ni[QU?540`4*x@bh*xn#)Q]XqWr6C*XUEx=5kDa*Jd#f$ImrPZPxJ_3^mJmH>' );
define( 'NONCE_KEY',        ';aGE&ha(V$rEihIh<Q>0-;Fdx:e^q7(>:1Ev[3`Ag3LC!mi?KHCJ3ZiyjGy5R7^A' );
define( 'AUTH_SALT',        '90R}`s(vMRN*-47i9789Cl?!*x4i@{VU+,YacWi!{yWr#!8`dt9Z]vjeSj)@q/mk' );
define( 'SECURE_AUTH_SALT', '= ccUapUoii+.Y?Hy&oJi@<-]ZRAI1edq?1>9!2y($H!=4CqL%NB. <vE)q7[ffg' );
define( 'LOGGED_IN_SALT',   ')%l]>spZW0?cVb:^%D&qTKtZR$1E(7NF+$(&J!fzfcQw(8Znun{GcR1`6;v`)^0N' );
define( 'NONCE_SALT',       '3i3_NcHp`hWffiQ(@oMBbH>n7Y:=8^qml[o*MNONUg/76yt;Hz#AIjRid2KA$[aF' );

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
