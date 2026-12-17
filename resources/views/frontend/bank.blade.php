<?php
$dateTime = date("Y:m:d-H:i:s");
function getDateTime() {
global $dateTime;
return $dateTime;
}
function createHash($chargetotal, $currency) {
$storename = "10123456789";
$sharedSecret = "sharedsecret";
$stringToHash = $storename . getDateTime() . $chargetotal . 
$currency . $sharedSecret;
$ascii = bin2hex($stringToHash);
return sha1($ascii);
}
?>
<html>
<head><title>IPG Connect Sample for PHP</title></head>
<body>
<p><h1>Order Form</h1>
<form method="post" action="https://test.ipg-online.com/connect/gateway/processing">
<input type="hidden" name="txntype" value="sale">
<input type="hidden" name="timezone" value="GMT"/>
<input type="hidden" name="txndatetime" value="<?php echo 
getDateTime() ?>"/>
<input type="hidden" name="hash" value="<?php echo createHash("22123456789","<?php echo getDateTime() ?>","13.00","978" ) ?>"/>
<input type="hidden" name="storename" value="22123456789"/>
<input type="hidden" name="mode" value="fullpay"/>
<input type="text" name="chargetotal" value="13.00"/>
<input type="hidden" name="currency" value="826"/>
<input type="submit" value="Submit">
</form>
</body>
</html>