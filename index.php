<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Country</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    



<?php
function getDiscount($country){
    $country = strtolower(trim($country));

  if ($country == 'canada' || $country == 'ksa')  {
    return 34;
  } elseif (
    $country == 'canada' ||
    $country == 'ksa' ||
    $country == 'maser' 
  ){
    return 44;
  } elseif (
    $country == 'qatar' ||
    $country == 'franca' ||
    $country == 'USA'
  ){
    return 33;
  } else {
    return 4;
  }
}


$country = "Canada";

$discount = getDiscount($country);

echo "<h2>Country: $country</h2>";
echo "<h3>Discount: $discount EGP</h3>";


?>

</body>
</html>