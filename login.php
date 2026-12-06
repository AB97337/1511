<!DOCTYPE html>
<html><head>
    <title>成功登录</title>
</head><body>
    <?php
    $name = $_POST['name'];
    $pass = $_POST['pass'];
    echo $name . "，欢迎您！<br>";
    echo "您的密码是：" , $pass;
    ?>
</body></html>