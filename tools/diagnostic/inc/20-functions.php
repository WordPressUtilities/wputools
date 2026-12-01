<?php

/* ----------------------------------------------------------
  Test functions
---------------------------------------------------------- */

$functions = array('curl_init', 'mb_strtoupper');
foreach ($functions as $function) {
    if (!function_exists($function)) {
        $wputools_errors[] = sprintf('The function %s should be available !', $function);
    }
}

/* Shell functions should be disabled (CLI php.ini usually differs from the web one)
-------------------------- */

if (!$wputools_is_cli) {
    $functions = array('exec', 'shell_exec', 'system', 'passthru', 'popen', 'proc_open', 'pcntl_exec');
    foreach ($functions as $function) {
        if (function_exists($function)) {
            $wputools_errors[] = sprintf('The function %s should be disabled !', $function);
        }
    }
}
