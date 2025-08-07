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
define( 'AUTH_KEY',          'AmAM{@xHP$#q=1`80MxSD^%`*~N)S7A.oJgwV-w2tOLcjA]|rqlt[_U%4!/jXZ$F' );
define( 'SECURE_AUTH_KEY',   'LnP]K,i<~bEXv~B%G4gc8 B- qrPuTQOb}._#;Pkm?lv+XA[t-6Ig]6E%f8m5$LQ' );
define( 'LOGGED_IN_KEY',     '@V6~r:A_x9)=>xpp}k}{S1*5~U6*il ewCEt*Bd-y]w|c$nVO#BwUfI!/)C}ig_j' );
define( 'NONCE_KEY',         'dF>%6)6 CH,2S(oOZIpKZ+96P}r%Dyp!2CNGYLf?jaR+O9f<b?Nx4,/H $OhTO6N' );
define( 'AUTH_SALT',         'SBJtWf,Cnp$1Wg$WM!zL?M?)o+#Lr<W %Ajo8$&F-S>xXf?L$Il=`{ygX98}z1X!' );
define( 'SECURE_AUTH_SALT',  'k~3q0d=LH^{1s^Vg<x}Q&f[tdU<e36D]=o-2Dj@L?wBpNT1Hnac;bO_4h~ iQR70' );
define( 'LOGGED_IN_SALT',    'R5mNpl=c.?sgeuQ9iQTlw|o=>BDdN27-CP_rU6Yrp7QY^M|0x?Nu*`UD+!i}Y}nd' );
define( 'NONCE_SALT',        '2] < 6-H*_M)@}q3iSm5(><!AYH!c%.W{7#GBORDIls]<%jx^IRE`<*G>gPL`TRt' );
define( 'WP_CACHE_KEY_SALT', '>BrVGst* T9~>i!jhn,-]#v!mX?=5}U8`bAS5}-.~6AK!g`I,@o]*Cv6KX}PRt7$' );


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
