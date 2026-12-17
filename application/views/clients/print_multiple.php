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
  .page_ticket{
    font-family: Times New Roman;
    font-weight: bold;  
  }
  .title{ 
    font-size: 20px; 
    margin-bottom: -5px;
  }
  .ticket{ 
    font-size: 10pt;
    margin:0px;
    margin-bottom: -5px;
  }
  .ticketno{  
    font-size: 40pt; 
    margin-bottom: -21px; 
  }
  .comment{ 
    font-size: 10px;
    font-style: italic;
    margin:0px;
    padding: 10px 5px 5px 5px;
  } 
  .office{ 
    font-size: 18px;
    margin:0px; 
  } 
  .counter{ 
    font-size: 18px;
    margin:0px; 
  }
  .service{ 
    font-size: 9.8pt;
    padding-left: 16px;
    padding-right: 10px;
    margin:0px; 
  }
  .datetime{ 
    font-size: 8pt; 
    margin:0px;
  } 
  .note{ 
    font-size: 8pt; 
    margin:0px;
  } 
  .note2{ 
    font-size: 7pt; 
    margin:0px;
  } 
  .page_title {
      text-align: center;
      font-size: 11pt; 
  }
  .page_ticket {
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
  hr{
    margin-top: 15px !important;
    margin-bottom: 15px !important;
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
  <?php
  for($i=0;$i<=99;$i++){
    $ticket_number = $num-$i;
  ?> 
  <div class="row" style="text-align: center;">    
  <div class="page_ticket">
    <div class="page_title">
        UPLB OUR
    </div>

    <div class="ticket">  Ticket Number </div> 
    <div class="ticketno"><?= $ticket_number?></div>
    <div class="comment">Wait for your number to be called</div>
    <div class="service">Submission of Credentials</div>
    <div class="datetime"><?= date("M d, Y") ?></div>
  </div>  
  </div> 
  <hr>
  <?php
}
?>

<script type="text/javascript">
function autoPrint() {
    //window.print();
}
setTimeout(autoPrint, 500);

</script>
</body>
</html>
