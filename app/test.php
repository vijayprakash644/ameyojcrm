<?php
/*$curl = curl_init();
// Set some options - we are passing in a useragent too here
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => 1,
    CURLOPT_URL => 'https://c023.ameyoj.com:8443/ameyowebaccess/command/?command=manual-dial&data={"campaignId":"8","sessionId":"d101-5d49307d-ses-demo1-ca5UQoo7-81
8","command-request-id":"0","phone":"07038173460","additionalParams":{"caller_id":"0359312234"}}',
]);
// Send the request & save response to $resp
$resp = curl_exec($curl);
//print_r(curl_getinfo($curl));
// Close request to clear up some resources
curl_close($curl);
*/

/*
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://c023.ameyoj.com:8443/ameyowebaccess/command/?command=manual-dial&data={"campaignId":"8","sessionId":"d101-5d49307d-ses-demo1-ca5UQoo7-81
8","command-request-id":"0","phone":"07038173460","additionalParams":{"caller_id":"0359312234"}}');
$result = curl_exec($ch);
print_r(curl_getinfo($ch));

print_r($result);
curl_close($ch);

$html_brand = 'https://c023.ameyoj.com:8443/ameyowebaccess/command/?command=manual-dial&data={"campaignId":"8","sessionId":"d101-5d49307d-ses-demo1-ca5UQoo7-81
8","command-request-id":"0","phone":"07038173460","additionalParams":{"caller_id":"0359312234"}}';
$ch = curl_init();

$options = array(
    CURLOPT_URL            => $html_brand,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER         => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_ENCODING       => "",
    CURLOPT_AUTOREFERER    => true,
    CURLOPT_CONNECTTIMEOUT => 120,
    CURLOPT_TIMEOUT        => 120,
    CURLOPT_MAXREDIRS      => 10,
);
curl_setopt_array( $ch, $options );
$response = curl_exec($ch); 
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ( $httpCode != 200 ){
    echo "Return code is {$httpCode} \n"
        .curl_error($ch);
} else {
    echo "<pre>".htmlspecialchars($response)."</pre>";
}

curl_close($ch);
*/
$data='{"campaignId":"8","sessionId":"d101-5d49307d-ses-demo1-OBQUl551-820","command-request-id":"0","phone":"07038173460","additionalParams":{"caller_id":"0359312234"}}';
$data=urlencode($data);
//$url = 'https://c023.ameyoj.com:8443/ameyowebaccess/command/?command=manual-dial&data={"campaignId":"8","sessionId":"d101-5d49307d-ses-demo1-ca5UQoo7-818","command-request-id":"0","phone":"07038173460","additionalParams":{"caller_id":"0359312234"}}';
$url = 'https://c023.ameyoj.com:8443/ameyowebaccess/command/?command=manual-dial&data='.$data;
//$url = urlencode($url);
$ch = curl_init($url);
//curl_setopt($ch, CURLOPT_URL,$url);
/*curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);*/
$response = curl_exec($ch);
print_r($response);
print_r(curl_getinfo($ch));
curl_close($ch);


?>
