
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <?php
   $colors = array("red", "green", "blue", "yellow");

   foreach($colors as $value){
       echo "<span style='color: $value;'>$value</span><br>";
   }

   $colors = array("red"=>"do", "green"=>"xanh", "Joe"=>"43");

   foreach($colors as $key => $value){
       echo "$key is $value" . "<br>";
   }
   ?>
 <?php
$course = array(
    'FRONTEND' => array(
        'title' => 'Khóa học lập trình Frontend Online',
        'fee' => 1200000
    ),
    'PHP-MYSQL' => array(
        'title' => 'Khóa học lập trình web PHP-MYSQL',
        'fee' => 1680000
    )
);

foreach($course as $k => $v){
    echo "{$k}<br/>";
    echo "--{$v['title']}<br/>";
    echo "--{$v['fee']}<br/>";
}
?>
</body>
</html>
