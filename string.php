<?php
$strings = ["Hello", "World", "PHP", "Programming"];

foreach($strings as $string){
    $vowelCount=0;
    $vowel=['a','e','i','o','u'];

    for($i=0;$i<strlen($string);$i++){
        $char=strtolower($string[$i]);
        if(in_array($char,$vowel)){
            $vowelCount++;
        }
    }
    $revesed=strrev($string);

echo "Original string:$string,Vowel Count:$vowelCount,Reversed String:$revesed \n\n";
}





?>