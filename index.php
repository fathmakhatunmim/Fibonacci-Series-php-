<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="post">
  Enter a number: <input type="number" name="limit">
  <input type="submit" value="Submit">
</form>

    <?php 


//user input
if(isset($_POST['limit'])){
    $limit = $_POST['limit']; // user input
    $n1 = 0;
    $n2 = 1;

    echo "$n1<br/>$n2<br/>";

    for($i = 2; $i < $limit; $i++) {
        $x = $n1 + $n2;
        echo "$x<br/>";
        $n1 = $n2;
        $n2 = $x;
    }
}

//normal
//            $limit=5; //fixed number



//      $n1 = 0; //start series
//      $n2 =1;
//      $x=0; //store sum


//      echo "$n1<br/>";

//      for($i=0; $i<=$limit; $i++)
// {
//       $n1 = $n1 +$n2;
//       echo "$x<br/>";
//       $n2 =$x;
//       $x = $n1;
   
// }


    
    ?>
</body>
</html>