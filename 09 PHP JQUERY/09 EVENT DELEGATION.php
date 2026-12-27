<div>
    <button>Click</button>
</div>

<button id="add">Add button</button>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    let btn = 0;

    // $(parent).on(event, childSelector, callback);
    $('div').on("click","button",function(){
        console.log($(this).text())
    })

    $('#add').on("click",function(){
        $('div').append(`<button>New Btn ${++btn}</button>`)
    })
</script>