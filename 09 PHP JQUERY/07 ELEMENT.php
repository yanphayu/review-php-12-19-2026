<ul>
    <li>apple</li>
</ul>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    $('ul').append('<li>banana</li>')
    $('ul').prepend('<li>coconut</li>')
    $('ul').before('<h2>Fruits</h2>')
    $('ul').after('<h2>Animals</h2>')
    // $('ul').remove();
    // $('ul').empty();
</script>