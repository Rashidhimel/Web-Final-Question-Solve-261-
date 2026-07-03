<?php
$conn =new mysqli("127.0.0.1","root","","tourism",3306);

$sql1="SELECT spotname,region,rating
FROM tourist_spot
where rating>4.5 OR spotname LIKE '%beach'
ORDER BY rating DESC;";

$result = $conn->query($sql1);

while($row = $result->fetch_assoc()){
    echo $row['spotname'] ."-- ".$row['region']." --".$row['rating']."<br>";
}

//sql2

$sql2="UPDATE tourist_spot
SET rating=rating+0.2 , entryfee=entryfee+entryfee*0.1
WHERE rating BETWEEN 4.0 AND 4.5 AND entryfee>0;";


$result = $conn->query($sql2);

//sql3


$sql3="SELECT  category,COUNT(spotname)as number_of_sport , AVG(rating) as avge , sum(visitorsperyear) as visitor
FROM tourist_spot
GROUP BY category
HAVING AVG(rating)>4.4
ORDER BY AVG(rating) DESC;";

$result = $conn->query($sql3);

while($row = $result->fetch_assoc()){
    echo $row['number_of_sport'] ."-- ".$row['number_of_sport']." --".$row['avge']."--".$row['visitor']."<br>";
}




//sql4
echo "<br>";
$sql4="SELECT  region, sum(visitorsperyear*entryfee) as total_revenue
FROM tourist_spot
WHERE visitorsperyear*entryfee >1000000
ORDER BY total_revenue DESC;";

$result = $conn->query($sql4);

while($row = $result->fetch_assoc()){
    echo $row['region'] ."-- ".$row['total_revenue']."<br>";
}




?>