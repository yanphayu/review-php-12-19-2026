<style>
    div {
        width: 200px;
        height: 200px;
        background: gold;
    }
</style>
<button id="hide">hide</button>
<button id="show">show</button>
<button id="toggle">toggle</button>
<button id="to">Fade To</button>
<div></div>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    // $('#hide').click(function(){
    //     $('div').hide(500);
    // })
    // $('#show').click(function(){
    //     $('div').show(500);
    // })
    // $('#toggle').click(function(){
    //     $('div').toggle(300);
    // })

    /*
    fadeTo() Syntax
    $(selector).fadeTo(duration, opacity);


    - duration – រយៈពេល Animation ជា milliseconds។
    - opacity – តម្លៃពី 0 ដល់ 1។
    - 0 = ថ្លាមើលមិនឃើញ។
    - 0.5 = ថ្លា 50%។
    - 1 = មិនថ្លា។
    */
    $('#hide').click(function() {
        $('div').fadeOut()
    })
    $('#show').click(function() {
        $('div').fadeIn()
    })
    $('#toggle').click(function(){
        $('div').fadeToggle(100);
    })
    $("#to").click(function () {
        $("div").fadeTo(1000, 0.5);
    });
</script>