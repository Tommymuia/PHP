<?php

$score = 56;
echo "Your score is : " .$score . "<br>";

if ($score >=90){
    echo "Your score is grade A";
}elseif ($score>=80 && $score<90) {
    echo "Your score is A -";
}elseif($score >=70 && $score<80){
    echo "Your score is B";
}elseif($score >=60 && $score<70){
    echo "Your score is C";
}elseif($score >=50 &&  $score<60){
    echo "Your score is D";
}else {
    echo "Failure";
}
?>
