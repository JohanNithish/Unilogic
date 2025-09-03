<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->

        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Download</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">List Download</li>
              </ol>
            </nav>
          </div>
        <!--  <div class="ms-auto">
            <div class="col">
                
                    <a href="add-product.php" class="btn btn-primary">Add Product</a>
                  
                  </div>
          </div> -->
        </div>
        
        <h6 class="mb-0 text-uppercase">List Download</h6>
        <hr/>
        <?  $sel_values=mysqli_query($conn,"select * from broucher_registration where 1=1 $subqry order by id desc "); 

                        if(mysqli_num_rows($sel_values)>>0){ 

                         ?>
                         <? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                  <div class="d-flex align-items-center">
                    <div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
                    </div>
                    <div class="ms-3">
                      <h6 class="mb-0 text-white">Success Alerts</h6>
                      <div class="text-white"><?=$msg; ?></div>
                    </div>
                  </div>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div> <? } ?>
                <div id="output"></div>
                           <? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                           <div class="d-flex align-items-center">
                              <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                              </div>
                              <div class="ms-3">
                                 <h6 class="mb-0 text-white">Alerts</h6>
                                 <div class="text-white"><?=$alert_msg; ?></div>
                              </div>
                           </div>
                           <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div> <? } ?>
        <div class="card">

          <div class="card-body">

            <div class="table-responsive">
              <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                  <!-- <th>Date</th> -->
                  <th style="display: none;">Order No</th>
                           <th>Date & Time</th>
                           <th>Name</th>
                           <th>Phone Number</th>
                           <th>Email</th>
                            
                          
                  </tr>
                </thead>
                <tbody>
                      <?  $SNo = 0;
                     
                      while($rows_values=mysqli_fetch_array($sel_values))

                      { 
                      
                      $order_id=$rows_values['id'];
                      $name=$rows_values['name'];
                      $phone_number=$rows_values['phone_number'];                      
                      $email=$rows_values['email'];
                    
                      $created_datetime=$rows_values['created_datetime'];
                    

                      ?>
                      <tr><td style="display: none;"></td>
                     
                      <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>
                      
                      <td><?=$name; ?></td>
                      <td><?=$phone_number; ?></td>
                      <td><?=$email; ?></td>
                      
                      </tr>
                  <? } ?>
                  
                </tbody>
                
              </table>
            </div>
          </div>
        </div>
      <? } else { echo "No Records Found";  } ?>



<script>
function UpdateStatus(val,orderid){
$("#orderstatuslbl"+orderid).html(val);
  $.ajax({
       url: "ajax-updatestatus.php", 
       type: "POST",
     data: "Status="+val+"&OrderId="+orderid,
       success: function(result){

       $("#output").html(result);
  }}); 
}

</script>
<?php

}

include 'template.php';

?>