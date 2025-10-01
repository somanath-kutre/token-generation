$(document).ready(function(){
    $('#generate-token-button').click(function(){
        $.ajax({
            url: "{{ route('generate.token') }}",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $('#token-display').text('New Token: ' + response.token);
            },
           
            error: function(xhr, status, error) {
                console.error("Error: " + error);
            }
            return view('token');
        });

        
    });
    
});