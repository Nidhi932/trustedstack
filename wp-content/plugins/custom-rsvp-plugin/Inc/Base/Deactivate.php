<?php

/**
 * 
 */
namespace IncRsvp\Base;

class Deactivate
{
	
	public static function Deactivate()
	{
		flush_rewrite_rules();
	}
}