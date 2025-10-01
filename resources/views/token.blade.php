<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>

    <body>
        <header>
            <title>Token Generator</title>
           <style type="text/css">
           /* @media print {
            #increment-button {
                display: none;
                
            }
            #print-button {
                display: none;
                
            }
        } */
           #current-number {
            text-align: center;
            margin: 700px 0px  0px  400px;
            margin-top: 500px;
            font-size: 150px;
            font-weight: bold;
        }
        </style>
        </header>
        <main>

            
           



        </script> 
        <button id="increment-button">Token</button>
             <div id="results-container">
                <!-- Results will be displayed here -->
            </div>
            <div>
                <div style="width: 100%; display: flex; flex-direction: row">
                    <div style="width: 25%">
                      <img
                        src="https://app.drsnshettihospital.com/img/logo.jpeg"
                        alt=""
                        style="width: 80%; margin-top: 25px"/>
                     <p style="margin-top: 2px;" class="bold">KMC Reg. No. 21465</p>
                    </div>
                    <div style="width: 75%">
                      <div style="margin-left: 10px">
                        <p class="bold title">ASHWINI HOSPITAL</p>
                        <hr style="border-bottom: 1px solid #000000; margin-top: -20px" />
                        <p
                          style="
                            margin-top: -5px;
                            letter-spacing: 0.1em;
                            line-height: 1.5em;
                          "
                        >
                          1264, Shivsagar Arcade, Ground Floor, Ramling Khind, <br />
                          BELAGAVI - 590 001 Ph: 0831 2429214, 2408357
                        </p>
                        
                      </div>
                    </div>
                  </div>

                <span id="current-number">0</span>
            </div>
            {{-- <button id="increment-button">Increment Number</button>
            <button id="print-button">Print</button> --}}
        
            <script type="text/javascript">
                $(document).ready(function() {
                    // Fetch results when the page loads
                    $.ajax({
                        url: '/results',
                        method: 'GET',
                        success: function(data) {
                            // Iterate over the results and append them to the container
                            data.forEach(function(result) {
                                $('#results-container').append('<p>' + result.name + ': ' + result.score + '</p>');
                            });
                        },
                        error: function(error) {
                            console.log("Error fetching results:", error);
                        }
                    });
        
                    // Initialize the counter
                    let counter = 0;
        
                    // Function to increment the counter and update the display
                    function incrementCounter() {
                        counter++;
                        $('#current-number').text(counter);
                        
                    }
        
                    // Increment the counter when the increment button is clicked
                    $('#increment-button').on('click', function() {
                        incrementCounter();
                        window.print();
                    });
        
                     // Print the page when the print button is clicked
                     $('#print-button').on('click', function() {
                        window.print();
                     });
                });
            </script>
          


            {{-- <button id="increment-button">token</button>
    <p id="number-display">0</p>

    <script>
        $(document).ready(function() {
            var number = 0;
    
            $('#increment-button').click(function() {
                number++;
                $('#number-display').text(number);
            });
        }); --}}
    </script>

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
