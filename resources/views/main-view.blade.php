<!-- resources/views/main-view.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main View</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    {{-- <button id="print-button">Print</button> --}}
    <button id="increment-button">token</button>
    <p id="number-display">0</p>
    <script>
         $(document).ready(function() {
            var number = 0;
    
            $('#increment-button').click(function() {
                number++;
                $('#number-display').text(number);
              
        // $(document).ready(function() {
        //     $('#print-button').click(function() {
                // Open the print view in a new window and trigger the print dialog

                var printUrl = '{{ route('print.view') }}?result='+number;
               
                // printUrl = printUrl.replace(':number', number);
                
                var printWindow = window.open(printUrl, '_blank');
                printWindow.onload = function() {
                    printWindow.print();
                };
                
        //     });
        // });
    });
});
    </script>
</body>
</html>
