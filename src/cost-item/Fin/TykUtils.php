<?php 
include_once($_SERVER['DOCUMENT_ROOT'] . '/pctCommon/logger.php');
include_once('RestRequest4.class.php');
require_once __DIR__.'/../vendor/autoload.php';

global $logger;

Predis\Autoloader::register();

$redisConnOptions = array(
    "scheme" => "tcp",
    "host"   => "$REDIS_IP",
    "port"   => $REDIS_PORT,
    'database' => $REDIS_DB_NUMBER
);

if (!empty($REDIS_PASSWORD)) {
    $redisConnOptions['password'] = $REDIS_PASSWORD;
}

try {
    $redis = new Predis\Client($redisConnOptions);
    //$redis->connect(); // optional: forces immediate connection
} catch (Exception $e) {
    // Optional: log the error
    if (isset($logger)) {
        $logger->error("Redis client initialisation failed: " . $e->getMessage());
    }
    // Redis connection failed but script continues
    $redis = null;
}

function saveJsonToRedis($key, $jsonData, $expiresIn=null) {
    global $logger;
    global $redis;

    global $TYK_RESP_CACHE_EXPIRES_IN;
    if (isset($redis)) {
      if (!isset($expiresIn)) $expiresIn = $TYK_RESP_CACHE_EXPIRES_IN;
      try {
        $redis->setEx($key, $expiresIn, $jsonData);
        $logger->debug("saved key $key to redis, expires in: $expiresIn seconds");
      } catch (Exception $e) {
        $logger->error("Redis connection failed: " . $e->getMessage());
      }
    }
}

function retrieveCacheJsonFromRedis($key) {
    global $redis;
    global $logger;

    if (isset($redis)) {
      try {
        $cacheJson = $redis->get($key);
        if (!empty($cacheJson)) {
            $logger->debug("radis cache value: " . $cacheJson);
            return $cacheJson;
        }
      } catch (Exception $e) {
        $logger->error("Redis connection failed: " . $e->getMessage());
      }  
    }

    return false;
}

$REDIS_KEY_TYK_ACCESS_TOKEN = "php-ci-tyk-access-token";

function getTykAccessToken() {
    global $redis;
    global $logger;
    global $REDIS_KEY_TYK_ACCESS_TOKEN;
    global $TYK_ACCESS_TOKEN_EXPIRES_GRACE_PERIOD;
    global $TYK_ACCESS_TOKEN_EXPIRES_IN_DEFAULT;
    global $tyk_uri;

    //$token = $redis->get("$REDIS_KEY_TYK_ACCESS_TOKEN");
    $tokenJson = retrieveCacheJsonFromRedis("$REDIS_KEY_TYK_ACCESS_TOKEN");
    if ($tokenJson != false) $tokenJson = json_decode($tokenJson, true);
    if (false === $tokenJson || !isset($tokenJson["access_token"]) || empty($tokenJson["access_token"])) {
        $logger->debug("No valid access token, trying to get one from auth0::" . $tyk_uri);
        $tokenJson = requestAuth0AccessToken();
        if (false === $tokenJson) {
            $logger->error("Failed to get access token from auth0");
            return false;
        } else {
            $token = $tokenJson['access_token'];
            $expiresIn = $tokenJson['expires_in'];
            if (!is_numeric($expiresIn.".0")) {
                $expiresIn = $TYK_ACCESS_TOKEN_EXPIRES_IN_DEFAULT;
            }
            $logger->debug("Got access token from auth0, token: ".$token.", expirs in ".$expiresIn."s");

            if ($expiresIn > $TYK_ACCESS_TOKEN_EXPIRES_GRACE_PERIOD) {
                $expiresIn = $expiresIn - $TYK_ACCESS_TOKEN_EXPIRES_GRACE_PERIOD;
            }
            saveJsonToRedis("$REDIS_KEY_TYK_ACCESS_TOKEN",  json_encode($tokenJson), $expiresIn);
            $logger->debug("Saved access token with ttl ".$expiresIn."s to redis");
        }
    } else {
        $logger->debug("Got access token from redis::" . $tokenJson["access_token"]);
        return $tokenJson["access_token"];
    }

    return $token;
}

function requestAuth0AccessToken() {
    global $logger;
    
    global $tyk_uri;
    global $tyk_client_id;
    global $tyk_client_secret;
    global $tyk_audience;
    global $tyk_epicor_ap_uri;
    global $oauth_uri;

    $headers = [];
    $headers['client_id'] = $tyk_client_id;
    $headers['client_secret'] = $tyk_client_secret;
    $headers['grant_type'] = 'client_credentials';
    $headers['audience'] = $tyk_audience;

    //$logger->info("Auth0 token URL: ".$oauth_uri);
    //$logger->info("Client ID : " . $tyk_client_id);
    //$logger->info("Client Secret : " . $tyk_client_secret);
    $response = postRestRequest($oauth_uri, $headers);

    $response_body = $response['Body'];
    $response_info = $response['Info'];
    
    //$logger->info("POST Response Body ". $response['Body']);
    
    if ($response_info['http_code'] == 200) {
        $response_body_arr = json_decode($response_body, true);
        if ($response_body_arr['access_token']) {
            $logger->debug("Got new access token from auth0 : " . $response_body_arr['access_token']);
            //return $response_body_arr['access_token'];
            return $response_body_arr;
        }

        $logger->error("Unexpected result from auth0");
    }
    $logger->error("No access token from auth0, http code: ".$response_info['http_code']);

    return false;
}

function updateTykAccessToken($token, $expiresIn = 3600) {
    global $redis;
    global $logger;
    global $REDIS_KEY_TYK_ACCESS_TOKEN;
    global $TYK_ACCESS_TOKEN_EXPIRES_GRACE_PERIOD;

    if (empty($token) || !is_numeric($expiresIn)) {
        die("invalid request");
    }

    $expiresIn = $expiresIn - $TYK_ACCESS_TOKEN_EXPIRES_GRACE_PERIOD;
    $redis->setEx("$REDIS_KEY_TYK_ACCESS_TOKEN", $expiresIn, "$token");
    $logger->debug("Updated tyk token in redis, will expire in $expiresIn seconds");
}

function getTykRes($inEndpoint, $inParamAssocArray = array()) {
    global $logger;
    global $tyk_uri;

    $token = getTykAccessToken();
    //$token = requestAuth0AccessToken();

    if (false === $token || empty($token)) {
        $logger->warn("Access token in invalid, skip sending request");
        return false;
    }

    $url = "$tyk_uri$inEndpoint";
    if (is_array($inParamAssocArray) && count($inParamAssocArray) > 0) {
        $url = "$url?".http_build_query($inParamAssocArray);
    }
    $logger->debug("TYK url: ". $url );
    $headers = array(
        'Authorization: Bearer ' . $token
    );

    $response = getRestRequestWithAuth($url, $headers, $inParamAssocArray);
    // keys in response
    // 'Body'
    // 'Info'
    $logger->debug("response : ". print_r($response, true));

    return $response;
}

function putTykRes($inEndpoint, $inParamAssocArray = array()) {
    global $logger;
    global $tyk_uri;

    $token = getTykAccessToken();

    if (false === $token || empty($token)) {
        $logger->warn("Access token in invalid, skip sending request");
        return false;
    }

    $url = "$tyk_uri$inEndpoint";
    $data = json_encode($inParamAssocArray);
    $headers = array(
        'Authorization: Bearer ' . $token
    );

    $response = putRestRequestWithAuth($url, $headers, $data);
    // keys in response
    // 'Body'
    // 'Info'

    return $response;
}

function postTykRes($inEndpoint, $inParamAssocArray = array()) {
    global $logger;
    global $tyk_uri;

    $token = getTykAccessToken();

    if (false === $token || empty($token)) {
        $logger->warn("Access token in invalid, skip sending request");
        return false;
    }

    $url = "$tyk_uri$inEndpoint";
    $data = json_encode($inParamAssocArray);
    $headers = array(
        'Authorization: Bearer ' . $token
    );

    $response = postRestRequestWithAuth($url, $headers, $data);
    // keys in response
    // 'Body'
    // 'Info'
    $logger->debug("response : ". print_r($response, true));

    return $response;
}