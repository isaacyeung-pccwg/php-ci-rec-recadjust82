<?php
function log_sql($sql) {
    global $logger;
    $logger->debug("sql: ".str_replace("\n", "", $sql));
}