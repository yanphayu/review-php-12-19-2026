<div id="result"></div>

<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script>
    // $.ajax({
    //     url: `https://jsonplaceholder.typicode.com/users`,
    //     method: `GET`,

    //     success: function(rs) {
    //         console.log(rs)

    //         $("#result").html(rs.map(user => `<p>${user.name}</p>`).join(""));
    //     },

    //     error: function(er) {
    //         console.log(er)
    //     }
    // })

    (
        async function() {
            try {
                const rs = await $.ajax('https://jsonplaceholder.typicode.com/users')

                console.log(rs);

                $('#result').html(
                    rs.map(user => `<p>${user.name}</p>`).join("")
                )
            } catch (error) {
                console.log(error)
            }
        }
    )();
</script>