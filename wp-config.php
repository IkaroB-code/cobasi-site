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
define( 'DB_NAME', 'cobasi-site' );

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
define( 'AUTH_KEY',         'WG F~ro*D~nVG_Up[uh:9P=v9PIx,4A8A5dQ;0gIPK0bO0OR!1,m(>R@A$J8/ouZ' );
define( 'SECURE_AUTH_KEY',  '6#`m+X~Y?vYN9f8n?k S|d7w/;zki#-z1i ,p9a)3fhVZ*>/MU0UaKWmP!`9/Pz7' );
define( 'LOGGED_IN_KEY',    'L80^Bi3WJ`e#By6 bTa[a&.c;ryLABP}6-<-6wLiLr0m->N(f:3Pr~%8a*$C65_c' );
define( 'NONCE_KEY',        'Rf(q`?%$Gn*XY:adwLp0^B7bq*n}7WRo83FcB:WY*R0$pC sCgKC!6D1y/Sy+LG6' );
define( 'AUTH_SALT',        '&@`~j0.w|,h4^&Hgkvl89P/ajQUif<pUeP6[^#OaWzK^>j>wL.Fsk|8ZJSg[03?c' );
define( 'SECURE_AUTH_SALT', 'qd{CU^2$:jl/d H0oK@44[YL40x))-yy(S5Tv7O(joSnp_A0A>.lt9PlR!hOG1AH' );
define( 'LOGGED_IN_SALT',   'G<cKzXX:;6rw@0H5[`IRX-q5;sR0d4,Y%vBU.O]|}wfE3KTIC~h7twgaM(gXObb,' );
define( 'NONCE_SALT',       '&B`u6D[^*uo[6@X*v29/mND^N~Z*QD7l=q@(g&:QU-^0/HpIw}]k{)*=A`4x1bS3' );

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
