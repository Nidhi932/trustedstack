<?php
/*
	Plugin name: JSON Files Editor
	Description: A Plugin to create and edit JSON files.
	Version: 1.1.0
*/
// require once the composer autoloads
if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) {
	require_once dirname( __FILE__ ) . '/vendor/autoload.php';
}

if(class_exists('\PE\FileEditor\Init') ) {
    $initObj = new \PE\FileEditor\Init();
} else {
    echo '<!--Error: JSON Files Editor not installed-->';
}