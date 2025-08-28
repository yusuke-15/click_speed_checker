<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <script>
        // W:87 A:65 S:83 D:68
        // ↑:38 ←:37 ↓:40 →:39
        var keyDownA = false;
        var keyDownS = false;
        var keyDownD = false;
        var keyArray = [];


        document.addEventListener('keypress', keyPress);
        document.addEventListener("keydown", KeyDown);
        document.addEventListener("keyup", KeyUp);

        function keyDown(e) {
            if (e.key === 'a' && !keyDownD) {
                if (keyDownS = true) {
                    keyArray.push(1);
                } else {
                    keyArray.push(4);
                }
            } else if (e.key === 's') {
                keyArray.push(2);
                // alert("s");
            } else if (e.key === 'd') {
                keyArray.push(6);
                // alert("d");
            } else {
                console.log(keyArray);
            }
            return false;
        }

        function keyUp(e) {
            if (e.key === 'a') {
                keyDownA = false;
            } else if (e.key === 's') {
                keyDownS = false;
            } else if (e.key === 'd') {
                keyDownD = false;
            }
            return false;
        }

        // function keyPress(e) {
        //     if (e.key === 'a' && !keyDownD) {
        //         if (keyDownS = true) {
        //             keyArray.push(1);
        //         } else {
        //             keyArray.push(4);
        //         }
        //     } else if (e.key === 's') {
        //         keyArray.push(2);
        //         // alert("s");
        //     } else if (e.key === 'd') {
        //         keyArray.push(6);
        //         // alert("d");
        //     } else {
        //         console.log(keyArray);
        //     }
        //     return false;
        // }
    </script>
</body>

</html>