<style>
    div{
        width: 200px;
        height: 200px;
        background: gold;
    }
</style>

<div></div>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    console.log($('div').css('width'))
    console.log($('div').css('height'))
    console.log($('div').css('background-color'))

    $('div').css('border','10px solid black');

    $('div').css({
        background: 'red',
        margin: '10px',
        padding: '10px',
        boxSizing: 'border-box'
    });
</script>