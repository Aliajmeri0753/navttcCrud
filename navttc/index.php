<?php
$result = 8;

// if ($result >= 90 && $result <= 100) {
//     echo "Grade: A+";
// } elseif ($result >= 85) {
//     echo "Grade: A";
// } elseif ($result >= 70) {
//     echo "Grade: B+";
// } elseif ($result >= 75) {
//     echo "Grade: B";
// } elseif ($result >= 70) {
//     echo "Grade: C";
// } elseif ($result >= 65) {
//     echo "Grade: C+";
// } elseif ($result >= 60) {
//     echo "Grade: D";
// } elseif ($result >= 50) {
//     echo "Grade: D+";
// } elseif ($result < 50) {
//     echo "Grade: F (Fail)";
// } else {
//     echo "Invalid Score";
// }

    for($a=1; $a<=9; $a++){
        if($a%2 ==1){
        for($i=1; $i<=$a; $i++){
            echo "*";
        }}
        echo "<br>";
    }
    for($a=9; $a>=1; $a--){
        if($a%2 ==1){
        for($i=1; $i<=$a; $i++){
            echo "*";
        }}
        echo "<br>";
    }
?>