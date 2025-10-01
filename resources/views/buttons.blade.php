<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Increment and Print</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        button{
            height: 60px;
            width: 150px;
            align-content: center;
            margin: 100px;
            margin: 300px 0 0 300px;
        }
        
       
    </style>
</head>
<body>
    <button id="increment-button">TOKEN</button>
    <button id="reset-button">RESET TOKEN</button>
    {{-- <button id="print-button">Print Number</button> --}}
    {{-- <div id="current-number"></div> --}}

    <script>
        $(document).ready(function() {
            $('#increment-button').on('click', function() {
                $.ajax({
                    url: '{{ route("increment") }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#current-number').text('Current Number: ' + data.number);
                        var url = '{{ route("print") }}';
                var printWindow = window.open(url, '_blank');
                printWindow.onload = function() {
                    printWindow.print();
                };
                    }
                });
            });

            $('#reset-button').on('click', function() {
                $.ajax({
                    url: '{{ route("reset") }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#current-number').text(data.message);
                    }
                });
            });

            // $('#print-button').on('click', function() {
            //     var url = '{{ route("print") }}';
            //     var printWindow = window.open(url, '_blank');
            //     printWindow.onload = function() {
            //         printWindow.print();
            //     };
            // });

            // Load current number on page load
            $.ajax({
                url: '{{ route("current.number") }}',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#current-number').text('Current Number: ' + data.number);
                }
            });
        });
    </script>
</body>
</html>
