<p class="text">0001</p>
<p class="text">0002</p>
<p class="text">0003</p>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    const texts = $('.text');

    texts.each(function(index,element){
        console.log(index)
        console.log(element)
        console.log($(this).text())
        $(this).css("color","red");
    })
</script>