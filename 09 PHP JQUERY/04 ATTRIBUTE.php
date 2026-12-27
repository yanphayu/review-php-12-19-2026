<div>
    <h1 id="title">Welcome to Attribute</h1>
    <p class="text">This is set and get attribute</p>
    <img src="" alt="things">
</div>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    console.log($('#title').attr('id'))
    console.log($('img').attr('alt'))

    $('img').attr('src','https://i.pinimg.com/originals/f9/ac/71/f9ac71baaa8d0d294289e8491da0a3f7.gif')
    $('img').attr('width','200');

    $('img').removeAttr('alt')
    console.log($('img').attr('alt'))
</script>
