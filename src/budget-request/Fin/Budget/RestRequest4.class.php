<?php
//file holder Kavis 2014-12-23 Done

// * modified by Bun on 5 Nov 2018, refer to global variable of "secret" directory name
//require('/var/www/WebHynet/phpInc/config.inc.php');
//require(getenv("INSIGHT_CONFIG"));
include_once($_SERVER['DOCUMENT_ROOT'] . '/pctCommon/logger.php');
include_once(getenv("INSIGHT_CONFIG"));
// * end modified

$acceptType = 'application/json';

function getRestRequest($url, $requestBody): array
{
  $ch = curl_init();

  $responseBody = buildPostBody($requestBody);

  return doExecute($ch, $url);
}

function postRestRequest($url, $requestBody): array
{
  global $logger;
  $ch = curl_init();
  global $MDMCertifaicatePath;

  //modified by karen 2014-02-18 #21088
  $requestBody = buildPostBody($requestBody);

  curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
  curl_setopt($ch, CURLOPT_POST, 1);
  // add by Kavis 2014-12-23
  if (isset($MDMCertifaicatePath)) { //added by dchan2 DC-1121
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_CAINFO, "$MDMCertifaicatePath");
  }
  // end by Kavis

  $responseBody = buildPostBody($requestBody);
  
  $logger->debug("POST Response Body ". $responseBody);

  return doExecute($ch, $url);
}

function putRestRequest($url, $requestBody): array
{
  $ch = curl_init();

  //modified by karen 2014-02-18 #21088
  $requestBody = buildPostBody($requestBody);

  $fh = fopen('php://memory', 'rw');
  fwrite($fh, (string)$requestBody);
  rewind($fh);

  curl_setopt($ch, CURLOPT_INFILE, $fh);
  curl_setopt($ch, CURLOPT_INFILESIZE, strlen((string)$requestBody));
  curl_setopt($ch, CURLOPT_PUT, true);

  $responseBody = buildPostBody($requestBody);
  fclose($fh);

  return doExecute($ch, $url);
}

function deleteRestRequest($url, $requestBody): array
{
  $ch = curl_init();

  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');

  $responseBody = buildPostBody($requestBody);

  return doExecute($ch, $url);
}

function doExecute(&$curlHandle, $url): array
{
  global $acceptType;
  curl_setopt($curlHandle, CURLOPT_TIMEOUT, 10);
  curl_setopt($curlHandle, CURLOPT_URL, $url);
  curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($curlHandle, CURLOPT_HTTPHEADER, ['Accept: ' . $acceptType]);

  $responseBody = curl_exec($curlHandle);
  $responseInfo = curl_getinfo($curlHandle);
  curl_close($curlHandle);

  //modified by karen 2014-02-18
  $response['Body'] = $responseBody;
  $response['Info'] = $responseInfo;

  return $response;
}

function buildPostBody($data): string
{
  return makeQueryString($data);
}

function makeQueryString($params, $prefix = '', $removeFinalAmp = true): string
{
  $queryString = '';
  if (is_array($params)) {
    foreach ($params as $key => $value) {
      $correctKey = ('' === $prefix ? $key : $prefix . "[" . $key . "]");

      $queryString .= (!is_array($value) ? urlencode($correctKey) . "=" . urlencode((string)$value) . "&" : makeQueryString($value, $correctKey, false));
    }
  }

  return ($removeFinalAmp === true) ? substr($queryString, 0, strlen($queryString) - 1) : $queryString;
}

// added by Jasmine 2018-09-13
/**
 * @Param $url       String    request URL
 * @Param $headers   Array     request header (including WSO2 Authorization token and userkey for authentication)
 */
function getRestRequestWithAuth($url, $headers): array
{
  global $logger;
  $ch = curl_init();

  // not validate server cert
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

  curl_setopt($ch, CURLOPT_TIMEOUT, 10);
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  // headers
  array_push($headers, 'Content-Type: application/json');
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

  $responseBody = curl_exec($ch);
  $responseInfo = curl_getinfo($ch);
  curl_close($ch);

  $response['Body'] = $responseBody;
  $response['Info'] = $responseInfo;
  
  //$logger->debug("GET Response Body ". $responseBody);

  return $response;
}

/**
 * @Param $url          String  request URL
 * @Param $headers      Array   request header (including WSO2 Authorization token and userkey for authentication)
 * @Param $request_body JSON    request body of the PUT request
 */
function putRestRequestWithAuth($url, $headers, $request_body): array
{
    global $logger;
  $ch = curl_init();

  // not validate server cert
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

  curl_setopt($ch, CURLOPT_TIMEOUT, 10);
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  // headers
  array_push($headers, 'Content-Type: application/json');
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

  // set PUT data
  curl_setopt($ch, CURLOPT_POSTFIELDS, $request_body);
  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");

  $responseBody = curl_exec($ch);
  $responseInfo = curl_getinfo($ch);
  curl_close($ch);

  $response['Body'] = $responseBody;
  $response['Info'] = $responseInfo;
  
  //$logger->debug("PUT Response Body ". $responseBody);

  return $response;
}

/**
 * @Param $url          String  request URL
 * @Param $headers      Array   request header (including WSO2 Authorization token and userkey for authentication)
 * @Param $request_body JSON    request body of the POST request
 */
function postRestRequestWithAuth($url, $headers, $request_body): array
{
    global $logger;
  $ch = curl_init();

  // not validate server cert
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

  curl_setopt($ch, CURLOPT_TIMEOUT, 10);
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  // headers
  array_push($headers, 'Content-Type: application/json');
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

  // set POST data
  curl_setopt($ch, CURLOPT_POSTFIELDS, $request_body);
  curl_setopt($ch, CURLOPT_POST, 1);

  $responseBody = curl_exec($ch);
  $responseInfo = curl_getinfo($ch);
  curl_close($ch);

  $response['Body'] = $responseBody;  
  $response['Info'] = $responseInfo;
  
  //$logger->debug("POST Response Body ". $responseBody);

  return $response;
}

// end - added by Jasmine 2018-09-13
