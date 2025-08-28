<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="click.css">
    <title>Document</title>
</head>

<body>
    <?php
        try{
            require_once 'db.php';
            $db = new connect();

            if(isset($_POST["score"])){
                $score = $_POST["score"];
                $sql = "INSERT INTO score (score) VALUES (".$score.")";
                $stmt = $db->insert($sql);
                $stmt->execute();
            } 
        }catch(Exception $e){
            if($e->getCode() != 23000){
                echo $e->getMessage(), "\n";
            }
        }

        try{
            $scoreList = array();
            $stmt = $db->sql_exe_list('select score from score ORDER BY score ASC, score LIMIT 10;');
            while ($result = $stmt->fetch()){
                $scoreList[] += $result["score"];
            }
        }catch(Exception $e){
            echo $e->getMessage(), "\n";
        }
    ?>
    <div class="container">
        <h1 style="text-align: center;">反射神経チェッカー</h1>
        <div id="score">
            <?php 
                for($i = 1; $i <= 5; $i++){
                    echo $i."回目：<span id=s". $i . ">　　　　　</span>";
                }
            ?>
        </div>
        <div id="circle">
        </div>
        <button id="start">スタート</button>
        <form method="POST" action="">
            <input type="submit" id="submit" value="アップロード">
            <input type="hidden" id="hidden" name="score">
        </form>
        <div>
            <table>
                <tr>
                    <th colspan="2">
                        順位表
                    </th>
                    <tr>
                        <?php
                            $rank = 0;
                            foreach($scoreList as $list){
                                echo "<td style=width:200px;>".++$rank."位</td><td>".$list."sec</td>";
                                if($rank == 5){
                                    echo "<tr></tr>";
                                }
                            }
                        ?>
                    </tr>
                </tr>
            </table>
        </div>
    </div>

    <script>
        $(function() {
            var target = false; //targetの表示状況
            var i = 0;
            var timeout;
            var score = 0;
            $("#start").on("click", function() { //スタートボタン押下
                $("#start").css({'display': 'none'}); //スタートボタン削除
                $("#submit").css({'display': 'none'}); //アップロードボタン削除
                $("#circle").css({'display': 'inline'});
                i = 0; //回数
                score = 0;
                var startTime = 0; // 開始時間
                var endTime = 0; // 終了時間
                $("span").html("　　　　　");
                game();
            });

            function game() { //ゲーム開始
                if (!target) {
                    var randomNum = Math.floor(Math.random() * ((3000 + 1) - 1000)) + 1000; //乱数作成 最大 最小 最小
                    var timeout = setTimeout(lateTarget, randomNum);
                } else if (i >= 5) {
                    exit;
                }
            };

            function lateTarget() {
                if (!target) {
                    if (i < 5) {
                        $("#circle").append("<img src=〇.png style=width:300px;height:300px;border-radius:50%>"); //ターゲット表示
                        startTime = performance.now(); // 開始時間
                        target = true;
                    }
                }
            };

            $("#circle").on("click", function() {
                i++;
                if (target) {
                    endTime = performance.now(); // 終了時間
                    var time = Math.round(((endTime - startTime) / 1000) * 1000) / 1000;
                    $("#circle").empty();
                    $("#s" + i).html(time.toFixed(3) + "sec "); // 何ミリ秒かかったかを表示する

                    if(score == 0 || time * 1000 < score * 1000 ){
                        score = time;
                    }
                    target = false;
                } else {
                    clearTimeout(timeout);
                    $("#s" + i).html("　　✕　　"); // 何ミリ秒かかったかを表示する
                }
                if (i >= 5) {
                    $("#start")
                    .css({'display': 'inline'})
                    .html("再測定");
                    $("#circle").css({'display': 'none'})
                    if(score != 0){
                        $("#submit").css({'display': 'inline'});
                        $("#hidden").val(score);
                    }
                    console.log(score);
                } else {
                    game();
                }
            });

        });
    </script>
</body>

</html>