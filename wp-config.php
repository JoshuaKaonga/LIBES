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
define( 'DB_NAME', 'LIBES' );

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
define( 'AUTH_KEY',         '&Aw:9g<82?+~B+/qpo0ld!5a_O/AhM=1^Qx}J]E3CJ%M:WE{JoQ(:1YTl{OLNWlP' );
define( 'SECURE_AUTH_KEY',  '^Q5nL;97KP-J5[K&u(&z#,P3PB%B`MG@j3ocDM3>VUb%wf;`Dkmk6k#!m%N 0?1Q' );
define( 'LOGGED_IN_KEY',    '2Bc4%E5^ChzY@(TrhXMGseN01QQ%[x<$]mSPMPO[O5=RC5-yYYjg<8gq{o]NZ8vM' );
define( 'NONCE_KEY',        'tvu`!o9e)5.}7mYcW1X?1nx=+,wB_jKSKW6>0G>[+Gq>L%^)a7bR|=b1Y{?-hcb}' );
define( 'AUTH_SALT',        'yw};W0l]GKztg$bPM))Y4N,BM[6[D0)-ZzkbNR#,U7=|h!z,*Zl5XR[7W!ZYEi&4' );
define( 'SECURE_AUTH_SALT', '<]nC+_5*q+H]ykaveYk7Y,b>Q[YN& YgmCP< `l+~@@4 }ju=q9K%1wzaZF#]Eq@' );
define( 'LOGGED_IN_SALT',   '{=TM-gu^jX`$dC&$I8_dXO9&7P uk#?|[fTO/SS?Zy>=ABb,f>8{WVW|m:.S;AKP' );
define( 'NONCE_SALT',       'fmYN1rc6mYFP>4DVT86Tr+4hg0C!,/ZKeAnY+{K&d69%g6,fz/|l,AAyA#r~g1~G' );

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

@ini_set('upload_max_size' , '512M');
@ini_set('post_max_size','512M');
@ini_set('memory_limit','512M');
@ini_set('max_execution_time','300');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
