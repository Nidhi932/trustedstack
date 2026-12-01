<?php 

//Theme Constants
if( !defined( 'THEME_ROOT' ) ){ define( 'THEME_ROOT', get_template_directory_uri() ); }
if( !defined( 'THEME_DIR' ) ){ define( 'THEME_DIR', get_template_directory() ); }
if( !defined( 'SITE_URL' ) ){ define( 'SITE_URL', get_site_url() ); }
if( !defined( 'HOME_URL' ) ){ define( 'HOME_URL', home_url() ); }
if( !defined( 'SITE_VERSION' ) ){ define( 'SITE_VERSION', date("dmis") ); }

?>