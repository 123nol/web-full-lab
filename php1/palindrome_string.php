<?php
function isPalindrome($str) {
    $str = strtolower(str_replace(" ", "", $str));
    return $str == strrev($str);
}

$text = "madam";

if (isPalindrome($text)) {
    echo $text . " is a palindrome.";
} else {
    echo $text . " is not a palindrome.";
}
?>