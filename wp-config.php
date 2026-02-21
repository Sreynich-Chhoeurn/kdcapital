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
define( 'DB_NAME', 'kdcapitalgrp_db' );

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
define( 'AUTH_KEY',         '{02Mmb/`<icht#=Jlwp!t,Kq7ytGYe)%+<W@jbHj0WCj[tx]m5x46X-zvM9fLH<_' );
define( 'SECURE_AUTH_KEY',  'RP7j(3/q42t[Hg<<Ze8BRP4r/=i|Zd=y;p{<E`4`#ZfInNPi(HAo0r><(iR(VKU+' );
define( 'LOGGED_IN_KEY',    '#ka?d&{E0l[B)o+9s,AZ~sWw#qd2svCRP1&U2ooK>Q35<L:d/{],=}uH6a-%=X=/' );
define( 'NONCE_KEY',        '&z$aofnC~2:9F{5R/txh5.6VEf1az LJFPl]>Mu^^y|a7#Wl([{AZ`d<uca742k#' );
define( 'AUTH_SALT',        '~9^@D|G+hWUMnrh7X(gu$MMaw;8y(/kdM15$X,~aU&{d.38hJ%H#d J4L/$CyGg&' );
define( 'SECURE_AUTH_SALT', '|g$gLrXU>M$=]JmH#|1G |BQZ;:UKUs>U+[zt]Vu+$,c.cmwd]>w_$B(7N~<0+O,' );
define( 'LOGGED_IN_SALT',   'f]&/ry,S]Zvy<nQDvE5OQ,~|]Az?Ub-BpHnDmOG_;s2P&>8&~0tXQIHE3|=5&@hc' );
define( 'NONCE_SALT',       '63-|tywk-<x*_kpaoLu)N[/IJ7rXoOJ{hy3Tcr(jY>D6<9=l_;PnYy;lJ56Hl(/E' );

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
