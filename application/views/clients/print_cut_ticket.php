 <!DOCTYPE html>
 <html lang="en">
<head>
 <style type="text/css">
  .full_name{
    margin: -180px 0 40px 50px;
  }
  hr.noborder{
    margin-top: 0px !important;
    margin-bottom: 0px !important;
    padding-right:0px !important;
    padding-left: .25rem !important;

  }
  .alert, #alert-exempted{
      padding: 5px !important;
  }
  .info-box{
    min-height: 20px;
  }
  #page_ticket{
    font-family: Times New Roman;
    font-weight: bold;  
  }
  #title{ 
    font-size: 20px; 
    margin-bottom: -5px;
  }
  #ticket{ 
    font-size: 10pt;
    margin:0px;
    margin-bottom: -5px;
  }
  #ticketno{  
    font-size: 40pt; 
    margin-bottom: -21px; 
  }
  #comment{ 
    font-size: 10px;
    font-style: italic;
    margin:0px;
    padding: 10px 5px 5px 5px;
  } 
  #office{ 
    font-size: 18px;
    margin:0px; 
  } 
  #counter{ 
    font-size: 18px;
    margin:0px; 
  }
  #service{ 
    font-size: 9.8pt;
    padding-left: 16px;
    padding-right: 10px;
    margin:0px; 
  }
  #datetime{ 
    font-size: 8pt; 
    margin:0px;
  } 
  #note{ 
    font-size: 8pt; 
    margin:0px;
  } 
  #note2{ 
    font-size: 7pt; 
    margin:0px;
  } 
  #page_title {
      text-align: center;
      font-size: 11pt; 
  }
  #page_ticket {
      width: 52mm; /* Set the width for the thermal paper */
      margin: auto; /* Center the receipt on the paper */
      margin-left: 10px;  Set margin-left to zero 
      margin-right: 5px;  Set margin-left to zero 
      padding: 10px;
      font-size: 6pt; /* Adjust font size for readability */
      background-color:white; /* Semi-transparent gray */
       font-family: Arial, Helvetica, sans-serif;
      font-weight: bold;
  }
  @media print { 
   html, body {
    height:100%;
    position:absolute;
     margin-left: -15px; 
     margin-bottom: 0px !important;
   }
  }
</style> 
</head>
<body>
  <div class="row" style="text-align: center;">     
  <?php  
      $prioritylane = ($data->priority==1)?'P':''; //1-P, 0-null 
  ?>
  <div id="page_ticket">
    <div id="page_title">
        UPLB OUR
    </div>

    <div id="ticket">  Ticket Number </div> 
    <div id="ticketno"><?=$prioritylane.$data->ticket_number?></div>
    <div id="comment">Wait for your number to be called</div>
    <div id="service"><?=$data->service?></div>
    <div id="datetime"><?=date("F d, Y", strtotime($data->date_created)).' '.$data->time_created?></div>
    <div id="note">Do not misplace this ticket.</div>
    <div id="note">If lost, get a new number.</div>
    <div id="note2">Valid only on the date indicated.</div>
  </div>  
  </div> 
       

<!-- Include QZ Tray -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qz-tray/2.1.0/qz-tray.js"></script>

<script type="text/javascript">
function printToThermal() {
  qz.websocket.connect().then(() => {
    return qz.printers.find("Vozy G80"); // Replace with your printer name if different
  }).then(printer => {
    const config = qz.configs.create(printer);

    let escposData = [];

    escposData.push({ type: 'raw', format: 'hex', data: 
        '0A0A0A' + // 3 line feeds
        '55504C42204F55520A' + // UPLB OUR + line feed
        '5469636B6574204E756D6265720A' + // Ticket Number + line feed
        '0A' +
        '<?= strToHex($prioritylane.$data->ticket_number) ?>' + '0A' + // Ticket Number + line feed
        '0A' +
        '5761697420666F7220796F7572206E756D62657220746F2062652063616C6C65640A' + // Wait msg + line feed
        '0A' +
        '<?= strToHex(strtoupper($data->service)) ?>' + '0A' + // Service + line feed
        '446174653A20<?= strToHex(date('F d, Y', strtotime($data->date_created))) ?>20<?= strToHex(trim($data->time_created)) ?>0A' + // Date and time + line feed
        '0A' +
        '446F206E6F74206D6973706C6163652074686973207469636B65742E0A' + // Notes...
        '4966206C6F73742C206765742061206E6577206E756D6265722E0A' +
        '56616C6964206F6E6C79206F6E20746865206461746520696E646963617465642E0A'
    });

    // Feed lines and cut
    escposData.push({ type: 'raw', format: 'hex', data: '1B6403' }); // Feed 3 lines
    escposData.push({ type: 'raw', format: 'hex', data: '1D5600' }); // Full cut

    return qz.print(config, escposData);
  }).then(() => {
    console.log("Printed successfully with auto-cut.");
    qz.websocket.disconnect();
  }).catch(err => {
    console.error("Printing failed:", err);
  });
}

// Trigger QZ printing shortly after page load
setTimeout(printToThermal, 800);
</script>
</body>
</html>
