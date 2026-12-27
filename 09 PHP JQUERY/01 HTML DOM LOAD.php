<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <script>
        document.addEventListener("DOMContentLoaded",function(){
            const h1 = document.querySelector("h1");
            console.log(h1);
        })
    </script> -->
    <script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
    <script>
        // $(function(){
        //     console.log($('h1').text())
        // })
        $(document).ready(function(){
            console.log($('h1')[0])
        })
    </script>
</head>
<body>
    <h1>Hello</h1>
</body>
</html>