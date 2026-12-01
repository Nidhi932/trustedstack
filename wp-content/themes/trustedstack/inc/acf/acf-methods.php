<?php
function getField($field, $postId = false, $formatValue = true)
{
    if (empty($field) || !function_exists('get_field')) {
        return null;
    }

    return get_field($field, $postId, $formatValue);
}

function theField($field, $postId = false, $formatValue = true)
{
    if (empty($field) || !function_exists('the_field')) {
        return null;
    }

    return the_field($field, $postId, $formatValue);
}

function getSubField($subField, $formatValue = true)
{
    $data = [];
    if (empty($subField) || !function_exists('get_sub_field')) {
        return null;
    }
    $data = get_sub_field($subField, $formatValue);
    return $data;
}

function haveRows($field, $postId = false)
{
    if (empty($field) || !function_exists('have_rows')) {
        return false;
    }

    return have_rows($field, $postId);
}
