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
define( 'DB_NAME', 'zarvan' );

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
define( 'AUTH_KEY',         '@xcS`~YSUu[>.!C,PFD2bh?G).j:5aMP$ztaLG5QPe,`.=RcFE-7=fKN3x ?2D2d' );
define( 'SECURE_AUTH_KEY',  '6ap?t[r4&kQK|bB5/>za#ODD[tj:7&Fd{&KpRjwc4y[GW7BjSEZ[I_Vx;jr Vm N' );
define( 'LOGGED_IN_KEY',    '/Wl|~/}dy$:Z].G=lj-7BtJa!+t.OgOdC jpy8*H}V.I]ISj:u=3zFD9:*9ZnGf@' );
define( 'NONCE_KEY',        'K$*$t%$<S;T=L^ *]a81#SKdRchpLe>l! VmJu$z WNS@2?A}D@TulXe;hhnGiTm' );
define( 'AUTH_SALT',        'sxg<g(^+.w}tcMj[C.K$hKz)s=fK4`{&pM&rhNnPr)r5jG@:G]g_wG&;^r@>et9[' );
define( 'SECURE_AUTH_SALT', '(ziZ%G0bEM$}1[$z;#=x;VorK]W#rc3}<,UN&1qMB%VmU*v@fQnAfo.Z>QW+0w[c' );
define( 'LOGGED_IN_SALT',   'o(~j_-r-_9fs ViFAj>KKvnG^jZ1NX$iQ ={8 aS&#[w@Wa%Evl<lT$>it}u#<x(' );
define( 'NONCE_SALT',       '[bw)(~8,fsWMnR{a+BrN:TgBmsP*YQ(z#2&h%]G1is5FVyKVPB2~aKVRT=}u^_b!' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

define('FS_METHOD', 'direct');