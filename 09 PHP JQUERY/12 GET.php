<input type="number" >
<ul></ul>
<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    $('input').on("change", function() {
        $.get(
            `https://jsonplaceholder.typicode.com/users/${$(this).val()}`,
            function(rs) {
                console.log(rs);

                $('ul').append(`<li>${rs.name}</li>`)
            }
        )
    })
</script>