<<<<<<< HEAD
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
define( 'DB_NAME', 'bytebytego' );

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
define( 'AUTH_KEY',         ']d[`>tT1Cd,_|8Q}it+=l9n;3Jly|%3Kp#tq|K_a@&U*U1;soF{Y/owNJAqErV;.' );
define( 'SECURE_AUTH_KEY',  'P_JMWJYv9D<,woS2cS*pq=`p?^0fYhL!$%e]ER&_Tj<.p/zjwjv>:m/.XGx-#1%J' );
define( 'LOGGED_IN_KEY',    '_O2=sr9oA&xHKBj@J*720b(~T@KR{xfZX:R@nKm},bEFE:5npj9:J9L-<I:$|@I!' );
define( 'NONCE_KEY',        '{n.yk~<)46NP;MZnTe:wp@$h>Mn~}|=x2H]o=;=$WPNF:a)G+ u- UOUap$pO#4X' );
define( 'AUTH_SALT',        'ty2D[pw8t]P%gF9Cpy)feJT6`5KrF&vJ@G_J72iZlw YdX6QwL=3hVKd:T,va9(<' );
define( 'SECURE_AUTH_SALT', ')5I4`cepsf%{S5=#=hoc*#HF.Xy33`E/*B?zIKw^{1,*vH9pmcM%SuzD,I>1/:ZV' );
define( 'LOGGED_IN_SALT',   'jC[_ZHCFAoSYA%^MPRUfw%d#5N0GLa^uob!X+HdUpX50-H{,7@&sz|[7Sfr2^W75' );
define( 'NONCE_SALT',       'CjDhcI>?_cGLB1RQ=[f>8}ph(r;zEd#$QWj2oni6FGU&HS=8|p$.LLz3R;~jIfId' );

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

define('FS_METHOD', 'direct');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
=======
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
define( 'DB_NAME', 'bytebytego' );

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
define( 'AUTH_KEY',         ']d[`>tT1Cd,_|8Q}it+=l9n;3Jly|%3Kp#tq|K_a@&U*U1;soF{Y/owNJAqErV;.' );
define( 'SECURE_AUTH_KEY',  'P_JMWJYv9D<,woS2cS*pq=`p?^0fYhL!$%e]ER&_Tj<.p/zjwjv>:m/.XGx-#1%J' );
define( 'LOGGED_IN_KEY',    '_O2=sr9oA&xHKBj@J*720b(~T@KR{xfZX:R@nKm},bEFE:5npj9:J9L-<I:$|@I!' );
define( 'NONCE_KEY',        '{n.yk~<)46NP;MZnTe:wp@$h>Mn~}|=x2H]o=;=$WPNF:a)G+ u- UOUap$pO#4X' );
define( 'AUTH_SALT',        'ty2D[pw8t]P%gF9Cpy)feJT6`5KrF&vJ@G_J72iZlw YdX6QwL=3hVKd:T,va9(<' );
define( 'SECURE_AUTH_SALT', ')5I4`cepsf%{S5=#=hoc*#HF.Xy33`E/*B?zIKw^{1,*vH9pmcM%SuzD,I>1/:ZV' );
define( 'LOGGED_IN_SALT',   'jC[_ZHCFAoSYA%^MPRUfw%d#5N0GLa^uob!X+HdUpX50-H{,7@&sz|[7Sfr2^W75' );
define( 'NONCE_SALT',       'CjDhcI>?_cGLB1RQ=[f>8}ph(r;zEd#$QWj2oni6FGU&HS=8|p$.LLz3R;~jIfId' );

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
>>>>>>> e8c01142d95838e6f2ff93b7968e0e8f52c71dc4
