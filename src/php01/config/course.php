<?php
$name = htmlspecialchars($_POST["name"], ENT_QUOTES);
$goods = htmlspecialchars($_POST["goods"], ENT_QUOTES);
$number = htmlspecialchars($_POST["number"], ENT_QUOTES);

if ($name === ""){
    echo "名前を入力してください". "<br />";
    echo "<a href='course.html'>戻る</a>". "<br />";
}else{
    print "私の名前は". $name. "です". "<br />";
}

if ($goods === ""){
    echo "ご希望の商品をえらんでください". "<br />";
    echo "<a href = 'course.html'>戻る</a>". "<br />";    
}else{
    print "ご希望の商品は". $goods. "です". "<br />";
}

if ($number === ""){
    echo "注文数を選んでください". "<br />";
    echo "<a href = 'course.html'>戻る</a>". "<br />";
}else{
    print "注文数は". $number. "です";
}
