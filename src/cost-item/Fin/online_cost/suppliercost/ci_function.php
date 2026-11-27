<?php

include_once('DBFunction.php');

function getGenBRMap() {
    $map = array();
    $sql = "SELECT CodeValue, Description from tblGenericCode where CodeType = 'CIRenew' and CodeCat = 'GenBR' and ActiveFlag  = '1'";
    $result = mysqli_prepared_query_auto_param($sql);
    if ($result) {
        while ($row = mysqli_fetch_array($result)) {
            $map[$row['CodeValue']] []= $row['Description'];
        }
    }
    return $map;
}

function getDayAdvMap() {
    $map = array();
    $sql = "SELECT CodeValue, Description from tblGenericCode where CodeType = 'CIRenew' and CodeCat = 'DayAdv' and ActiveFlag  = '1'";
    $result = mysqli_prepared_query_auto_param($sql);
    if ($result) {
        while ($row = mysqli_fetch_array($result)) {
            $map[$row['CodeValue']] []= $row['Description'];
        }
    }
    return $map;
}

function getSaleStatusMap() {
    $map = array();
    $sql = "select ID, StatusName from tblSaleStatus";
    $result = mysqli_prepared_query_auto_param($sql);
    if ($result) {
        while ($row = mysqli_fetch_array($result)) {
            $map[$row['ID']] []= $row['StatusName'];
        }
    }
    return $map;
}