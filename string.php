<?php
$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

if(!empty($strings)){
    foreach($strings as $index=>$string){
        $vowels = ['a','e','i','o','u'];
        $strUPPER = strtoupper($string);
        $new_str = strtolower($string);
        $consonantCount = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/i', $string);
        echo "Original String: {$string}, Consonant Count : {$consonantCount}, Uppercase String: {$strUPPER}  \n";
    }
}


