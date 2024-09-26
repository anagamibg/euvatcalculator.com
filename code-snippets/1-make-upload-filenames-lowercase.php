<?php
/**
 * Snippet: Make upload filenames lowercase
 * Scope: global
 * Active: 0
 */
add_filter( 'sanitize_file_name', 'mb_strtolower' );
