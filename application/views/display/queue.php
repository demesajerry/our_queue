<style>
  .content-wrapper{
      margin: 1% 1% 1% 1.2% !important;
  }
table#document_list_table.dataTable tbody tr:hover {
  background-color: #ffffe0;
}
 
table#document_list_table.dataTable tbody tr:hover > .sorting_1 {
  background-color: #ffffe0;
}
#videoPlayer{
  width: 100% !important;
  height: 100% !important;
}
.display-1{
  font-size: 5em;
  font-weight: 1000;
  line-height: 1.2;
  padding: 0 0 0 0 !important;
}
.display-2{
  font-size: 4em;
  font-weight: 800;
  line-height: 1.2;
}
#priority_div {
    width: 100%;
    height: 100%;
    overflow: hidden; /* Ensure the text doesn't overflow its container */
    margin: 0; /* Remove default margins */
    padding: 0; /* Remove default padding */
    display: flex; /* Use flexbox for centering vertically */
    align-items: center; /* Center vertically */
    justify-content: center; /* Center horizontally */
    text-align: center; /* Center text horizontally */
}
#queue_table h1{
  margin-bottom: 0px !important;
}

.red{
  background-color: #8A1538;
  color: white;
}

.red1{
  background-color: #74122f;
  color: white;
}
.row1{
  color:#FFB81C;
}
.connectedSortable {
  padding-left: 0px !important;
  padding-right: 0px !important;
}
.table td{
  padding: 0 0 0 0;
}
#vid{
  background-color: #8A1538;
}
/*.bg-image{
    background: url('<?php echo base_url('assets/images/oble.png'); ?>') no-repeat !important;
    width:100% !important;
    background-size: 100% 100% !important;
    position: absolute !important;
    z-index: -1 !important;
    top: 90px !important;
    bottom: 0 !important;
    left: 30px !important;
    right: 0 !important;
    opacity: .2 !important;
}
*/.main_div{
          position: relative;
    z-index: 1;
    background-color: transparent;
}
.header {
    display: flex;
    align-items: center;
}
.logo {
    height: 5em; /* Adjust the height of the image based on font size */
    width: auto; /* Maintain aspect ratio */
    margin-right: 10px; /* Optional: Add some space between the image and text */
}
.glow{
  color: #FFB81C;
  text-shadow:
  0 0 3px #fff,
  0 0 3px #fff,
  0 0 3px #fff,
  0 0 42px #0fa,
  0 0 82px #00573F,
  0 0 92px #00573F,
  0 0 102px #00573F,
  0 0 151px #00573F;
  font-size: 80px;
  text-align: center;
}

@keyframes pulsate {
  0% {
    text-shadow: 0 0 10px #FFB81C;
    opacity: 0.5;
  }
  50% {
    text-shadow: 0 0 20px #FFB81C;
    opacity: 1;
  }
  100% {
    text-shadow: 0 0 10px #FFB81C;
    opacity: 0.5;
  }
}

.pulsating {
  animation: pulsate 4s; /* Adjust the animation duration as needed */
}
.carousel-inner{
  min-height: 70vh !important;
}
.carousel-item {
  transition: opacity 0.5s ease-in-out; /* Smooth transition effect */
}
.modal-backdrop {
   background-color: #00573F;
   opacity: 1 !important;
}
.uplb-btn-yellow {
  color: #fff;
  background-color: #FFB81C !important;
  border-color: #FFB81C;
  box-shadow: none;
  transition: background-color 0.3s ease;
}    
.uplb-btn-yellow:hover {
  background-color: #8A1538; /* Change background color on hover */
  border-color: #8A1538; /* Change border color on hover (optional) */
  color: #8A1538;
}

</style>
<div class="content-wrapper" style="min-height: 414px;">
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <section class="col-lg-8 connectedSortable ui-sortable">
          <div class="uplb-bg-green header">
            <img src="<?= base_url() ?>assets/images/logo.png" class="logo" style="opacity: .8" height="70" width="70">
            <span class="display-2 uplb-yellow">Office of the University Registrar</span>
          </div>
          <div id="vid" >
            <!-- Carousel -->
            <div id="carouselExampleControls" data-interval="false" class="slide carousel-fade" >
              <div class="carousel-inner">
                <?php 
                foreach($media_list as $key=>$val){ 
                  if($val->file_ext == ".mp4"){
                  ?>

                  <div class="carousel-item <?php echo $key === 0 ? 'active' : '' ?>">
                    <video class="img-fluid" autoplay muted>
                      <source src="<?= base_url().'/assets/media/'.$val->file_name; ?>" type="video/mp4">
                      Your browser does not support the video tag.
                    </video>
                  </div>
                <?php }else{ ?>
                   <div class="carousel-item <?php echo $key === 0 ? 'active' : '' ?>">
                      <img src="<?= base_url().'/assets/media/'.$val->file_name; ?>" class="d-block  mx-auto" alt="Image"  style="max-height:74vh !important; width: auto !important; height: auto !important;">
                    </div>
                <?php 
                  }
                } ?>

              </div>
              <!-- Controls -->
              <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
              </a>
              <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
              </a>
            </div>
            <!-- End Carousel -->
          <div class="red1">
            <h1 id="priority_box"><center>Queue # with&nbsp;<strong class="uplb-yellow">P</strong>  &nbsp;indicates  <b class="uplb-yellow"> &nbsp;PRIORITY</b> (elderly, pregnant, or PWD)</center></h1>
          </div>
          <div class="red">
            <h1 id="message_box">&nbsp;</h1>
          </div>

          </div>
        </section>   
        <section class="col-lg-4 connectedSortable ui-sortable">
        <div class="main_div">
        <div class="bg-image"></div>
          <table width="100%" class="table table-striped table-bordered" id="queue_table"  style="max-height: 74vh !important;">
            <thead class="red">
              <tr align="center">
                <td><h1 class="display-2">Window</h1></td>
                <td><h1 class="display-2">Queue</h1></td>
              </tr>
            </thead>
            <tbody>
              <?php foreach($windows as $key=>$val){ ?>
                <tr align="center" class="row1">
                  <td><h1 class="display-1 "><?= $val->description ?></h1></td>
                  <td><h1 class="display-1 serving<?= $val->id ?> glow ticket_number_display"></h1></td>
                </tr>
              <?php } ?>
            </tbody>
          </table> 
          </div>  
        </section>  
      </div>
    </div>
  </section>
</div>
<?php  $this->load->view('display/queue_modal'); ?>
<?php  $this->load->view('display/queue_js'); ?>
