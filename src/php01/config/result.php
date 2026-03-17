<?php
$name = htmlentities($_POST["name"], ENT_QUOTES);
$item = htmlentities($_POST["item"], ENT_QUOTES);
$number = htmlentities($_POST["number"], ENT_QUOTES);

print "お名前は". $name. "<br/>";
print "商品は". $item. "<br/>";
print "数量は". $number. "<br/>";