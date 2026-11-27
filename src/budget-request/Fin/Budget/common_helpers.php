<?php

    include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");

    // 2020 added by Carlos

    function avoid_empty_arr($items){
        if($items) {
            return $items;
        }
        return array();
    }

    function console_log( $data ) {
        echo '<script>';
        echo 'console.log('. json_encode( $data ) .')';
        echo '</script>';
    }

    function handle_value($value){
        global $insightDBLink;
        $value = mysqli_real_escape_string($insightDBLink, $value);
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        return $value;
    }

    function _get_function($para_name, $default_value = '') {
        $value = isset($_GET[$para_name]) ? $_GET[$para_name] : $default_value;
        $value = handle_value($value);
        return $value;
    }

    function _post_function($para_name, $default_value = '') {
        $value = isset($_POST[$para_name]) ? $_POST[$para_name] : $default_value;
        $value = handle_value($value);
        return $value;
    }

    function _request_function($para_name, $default_value = '') {
        $value = isset($_REQUEST[$para_name]) ? $_REQUEST[$para_name] : $default_value;
        $value = handle_value($value);
        return $value;
    }

    function _get_if_not_set($para, $para_name, $default_value = ''){
        if($para) {
            return $para;
        }
        return _get_function($para_name, $default_value);
    }

    function _request_if_not_set($para, $para_name, $default_value = ''){
        if($para) {
            return $para;
        }
        return _request_function($para_name, $default_value);
    }

?>