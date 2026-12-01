<?php

namespace TeamPE\Argus\Models;

class WpOptionsModel
{
    /**
     * Retrieve a value from wp_options by key.
     * Returns the decoded value (array/scalar) or $default if not found.
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    public static function getOption(string $key, $default = null)
    {
        $value = get_option($key, $default);

        if (!is_string($value)) {
            return $value;
        }

        $decoded = json_decode($value, true);

        return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $value;
    }

    /**
     * Insert or update a value in wp_options.
     * The value is always stored as JSON.
     *
     * @param string $key
     * @param mixed  $value
     * @return bool
     */
    public static function updateOption(string $key, $value): bool
    {
        $serialized = wp_json_encode($value);
        $missing = new \stdClass();

        if (get_option($key, $missing) === $serialized) {
            return true;
        }

        if (update_option($key, $serialized, false)) {
            return true;
        }

        return get_option($key, $missing) === $serialized;
    }

    /**
     * Delete a row from wp_options by key.
     *
     * @param string $key
     * @return bool
     */
    public static function deleteOption(string $key): bool
    {
        $missing = new \stdClass();

        if (delete_option($key)) {
            return true;
        }

        return get_option($key, $missing) === $missing;
    }
}
