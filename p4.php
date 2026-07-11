<html>
<body>
<?php
Function word_digit($word){
$W = explode(";",$word);
$result = "";
Foreach($W as $V){
switch(trim($V)){
case"Zero";
$result.='0';
break;
case"One";
$result.='1';
break;
case"Two";
$result.='2';
break;
case"Three";
$result.='3';
break;
case"Four";
$result.='4';
break;
case"Five";
$result.='5';
break;
case"Six";
$result.='6';
break;
case"Seven";
$result.='7';
break;
case"Eight";
$result.='8';
break;
case"Nine";
$result.='9';
break;
}
}
return $result;}
echo" The number written in words: nine; five; three; one; six; eight; <br>";
echo "The word to digit conversation :". Word_digit("nine; five; three; one; six; eigth")."<br>"
?>
</body>
</html>
