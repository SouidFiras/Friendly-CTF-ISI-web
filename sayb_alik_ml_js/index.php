<?php
$flag = "Securinets{n4kr4h_j4v4scr1pt}";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h1>Flag: $flag</h1>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Running Button Challenge</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #1a1a1a;
            color: #fff;
            font-family: Arial, sans-serif;
	    background: url('https://clevelandculturalgardens.org/wp-content/uploads/2024/04/greek-two.jpg') no-repeat center;
	    background-size: cover;
        }
        #btn {
    position: absolute;
    cursor: pointer;
    transition: all 0.1s;
    width: 80px;   /* smaller width */
    height: auto;  /* maintain aspect ratio */
}

    </style>
</head>
<body>
    <form method="POST" onkeydown="return false;">
        <input id="btn" type="image" src="https://i.redd.it/85xdxzdayxl71.jpg" Click me!" tabindex="-1">
    </form>

    <script>
        const btn = document.getElementById("btn");

        document.addEventListener("mousemove", (e) => {
            const rect = btn.getBoundingClientRect();
            const distance = Math.sqrt(
                Math.pow(e.clientX - (rect.left + rect.width/2), 2) +
                Math.pow(e.clientY - (rect.top + rect.height/2), 2)
            );

            if (distance < 200) {
                btn.style.top = Math.random() * (window.innerHeight - rect.height) + "px";
                btn.style.left = Math.random() * (window.innerWidth - rect.width) + "px";
            }
        });
    </script>
</body>
</html>
