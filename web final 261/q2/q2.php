<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="" method="post">
    credit earn per course:  <input type="text" name="credit"> <br>
    number of course completed: <input type="text" name="num"> <br>
    target gra credit: <input type="text" name="ter"> <br>
    <button name ="submit">submit</button>

    </form>
    
    <?php
    if(isset($_POST["submit"])){
        $per=$_POST["credit"];
        $number=$_POST["num"];
         $terget=$_POST["ter"];

         $total=$per*$number;

         $result=($terget-$total);

         echo "total credit:  $total <br> ";
         if($total>=120){
            echo "Excellent <br>";
         }
         else if ($total>=90 && $total<120){
            echo "good <br>";
         }
          else if ($total>=60 && $total<90){
            echo "Average <br>";

          }
          else if ($total<60){
            echo "poor <br>";
          }

          $result=($terget-$total);
        if($result<0){
            echo "avove $result";
        }
        else if ($result>0){
            echo "below by $result";
        }
        else {
            echo "terget met exactly $result <br>";
        }



    }

    ?>




   
</body>
</html>

