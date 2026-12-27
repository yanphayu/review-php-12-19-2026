<style>
    div{
        width: 200px;
        height: 200px;
    }
    .red{
        background: red;
    }
    .border{
        border: 5px solid black;
    }
</style>

<div></div>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    console.log($('div').hasClass('red'))

    $('div').toggleClass('red')
    console.log($('div').hasClass('red'))

    $('div').addClass('border');

    $('div').removeClass('red')
</script>