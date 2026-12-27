<button>Click</button>
<input type="text">

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    $('button').click(function(){
        console.log('clicked')
    })
    $('button').mouseenter(function(){
        console.log('mouseentered')
    })
    $('button').mouseleave(function(){
        console.log('mouseleaved')
    })
    $('button').dblclick(function(){
        console.log('double clicked')
    })
    $(document).mousemove(function(e){
        console.log(e.clientX);
        console.log(e.clientY);
    })
    $('input').change(function(){
        console.log($(this).val())
    })
    // $('input').input(function(){
    //     console.log($(this).val())
    // })
    $('input').on("input",function(){
        console.log($(this).val())
    })
    $(document).off('mousemove');
</script>