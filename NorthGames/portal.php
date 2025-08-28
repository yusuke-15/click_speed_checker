<?php
//カウント数が記録してあるファイルを読み書きできるモードで開く
$fp = fopen('count.dat', 'r+b');

//ファイルを排他ロックする
flock($fp, LOCK_EX);

//ファイルからカウント数を取得する
$count = fgets($fp);

//カウント数を1増やす
$count++;
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="portal.css">
    <title>NorthGames</title>

</head>

<body>
    <div id="main" align="center" valign="middle">
        <div id="title">
            <a href="portal.php">北のミニゲームポータルサイト</a>
        </div>
        <span class="access-count"><?php echo $count; ?></span>
        <div>
            <td>
                <div>
                    ミニゲーム一覧
                </div>
                <div class="showGames">
                    <div class="gameTitle">
                        <a href="click.php">反射神経チェッカー</a>
                    </div>
                    <div class="gameTitle">
                        <a href="commandChecker.php">コマンドチェッカー</a>
                    </div>
                    <div class="gameTitle">
                        随時追加
                    </div>
                </div>
            </td>
        </div>
    </div>
</body>

</html>
<?php
//ポインターをファイルの先頭に戻す
rewind($fp);

//最新のアクセス数をファイルに書き込む
fwrite($fp, $count);

//ファイルのロックを解除する
flock($fp, LOCK_UN);

//ファイルを閉じる
fclose($fp);
?>