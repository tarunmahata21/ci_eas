       <!-- Begin Page Content -->
       <div class="container-fluid">

         <!-- Page Heading -->
         <div class="d-sm-flex align-items-center justify-content-between mb-4">
           <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
         </div>

         <!-- Content Row -->
         <div class="row">

           <div class="col">
             <div class="row">

               <!-- Area Chart -->
               <div class="col-xl-12 col-lg-7">
                 <div class="card shadow mb-4" style="min-height: 543px">
                   <!-- Card Header - Dropdown -->
                   <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                     <h6 class="m-0 font-weight-bold text-dark">Stamp your Attendance!</h6>
                   </div>
                   <!-- Card Body true -->

                   
                   <div class="card-body">
                     <?php if ($weekends == true) : ?>
                       <h1 class="text-center my-3">THANK YOU FOR THIS WEEK!</h1>
                       <h5 class="card-title text-center mb-4 px-4">Have a Good Rest this <b>WEEKEND</b></h5>
                       <b><p class="text-center text-dark pt-3">See You on Monday!</p></b>
                       <div class="row">
                         <button disabled class="btn btn-danger rounded-0 btn-sm text-xs mx-auto" style="font-size: 35px; width: 200px; height: 200px">
                           <i class="fas fa-fw fa-sign-out-alt fa-2x"></i>
                         </button>
                       </div>
                     <?php else : ?>
                       <?php if ($in == false) : ?>
                         <?= form_open_multipart('attendance') ?>
                         <div class="row mb-3">
                           <div class="col-lg-5">
                             <input type="hidden" name="work_shift" value="<?= $account['shift']; ?>">
                             <label for="work_shift" class="col-form-label">Work Shift</label>
                             <input class="form-control" type="text" placeholder="<?= date("h:i A", strtotime('2022-06-23 '.$startTime)); ?> - <?= date("h:i A", strtotime('2022-06-23 '.$endTime)); ?>" value="<?= date("h:i A", strtotime('2022-06-23 '.$startTime)); ?> - <?= date("h:i A", strtotime('2022-06-23 '.$endTime)); ?>"readonly>
                           </div>
                           <div class="col-lg-5 offset-lg-1">
                             <label for="location" class="col-form-label">Time In Location</label>
                             <select class="form-control" name="location" id="location">
                               <?php foreach ($location as $lct) : ?>
                                 <option value="<?= $lct['id'] ?>"><?= $lct['id']; ?> = <?= $lct['name'] ?></option>
                               <?php endforeach; ?>
                             </select>
                           </div>
                         </div>
                        
                        


                         <!-- <div class="row mb-3">
                           <div class="col-lg-5 text-center">
                             <div class="row col">
                               <label for="image" class="col-form-label float-left">Upload Your Image</label>
                             </div>
                             <img id="output" style="max-height: 252px;" class="img-thumbnail rounded mb-2" src="<?= base_url('images/attendance/default.png') ?>">
                             <input type="file" class="d-block" id=image name="image" accept="image/*" onchange="loadFile(event)">
                             <script>
                               var loadFile = function(event) {
                                 var output = document.getElementById('output');
                                 output.src = URL.createObjectURL(event.target.files[0]);
                                 output.onload = function() {
                                   URL.revokeObjectURL(output.src) // free memory
                                 }
                               };
                             </script>
                           </div> -->

       
                           
 
                           
                         <div class="row mb-3">
                           <div class="col-lg-5 text-center">
                             <div class="row col">
                               <label for="selfie" class="col-form-label float-left">Take Your Selfie</label>
                             </div>
                             <div class="camera-container mb-2">
                               <video id="video" class="img-thumbnail rounded" style="max-height: 252px; width: 100%;" autoplay></video>
                               <canvas id="canvas" style="display: none;"></canvas>
                             </div>
                             <div class="camera-buttons mb-2">
                               <button type="button" class="btn btn-primary btn-sm" id="startCamera">
                                 <i class="fas fa-camera"></i> Start Camera
                               </button>
                               <button type="button" class="btn btn-success btn-sm" id="capturePhoto">
                                 <i class="fas fa-camera-retro"></i> Capture
                               </button>
                             </div>
                             <img id="output" style="max-height: 252px; display: none;" class="img-thumbnail rounded mb-2">
                             <input type="hidden" name="selfie_image" id="selfie_image">
                             
                             <script>
                               const video = document.getElementById('video');
                               const canvas = document.getElementById('canvas');
                               const output = document.getElementById('output');
                               const startButton = document.getElementById('startCamera');
                               const captureButton = document.getElementById('capturePhoto');
                               const selfieInput = document.getElementById('selfie_image');
                               let stream = null;

                               startButton.addEventListener('click', async () => {
                                 try {
                                   stream = await navigator.mediaDevices.getUserMedia({ 
                                     video: { 
                                       facingMode: 'user',
                                       width: { ideal: 1280 },
                                       height: { ideal: 720 }
                                     } 
                                   });
                                   video.srcObject = stream;
                                   startButton.disabled = true;
                                   captureButton.disabled = false;
                                 } catch (err) {
                                   console.error('Error accessing camera:', err);
                                   alert('Error accessing camera. Please make sure you have granted camera permissions.');
                                 }
                               });

                               captureButton.addEventListener('click', () => {
                                 canvas.width = video.videoWidth;
                                 canvas.height = video.videoHeight;
                                 canvas.getContext('2d').drawImage(video, 0, 0);
                                 
                                 // Convert canvas to base64 image
                                 const imageData = canvas.toDataURL('image/jpeg');
                                 output.src = imageData;
                                 selfieInput.value = imageData;
                                 
                                 // Show the captured image
                                 output.style.display = 'block';
                                 video.style.display = 'none';
                                 
                                 // Stop the camera stream
                                 if (stream) {
                                   stream.getTracks().forEach(track => track.stop());
                                 }
                                 
                                 // Disable capture button and enable start button
                                 captureButton.disabled = true;
                                 startButton.disabled = false;
                                 startButton.textContent = 'Retake Photo';
                               });
                             </script>
                           </div>                        
                           






<!-- GPS Location Status  -->


<div class="col-lg-5 text-center">
  <label for="location_status" class="float-left">Location Status</label>
  <div id="location_status" class="alert mb-3">Checking location...</div>
  
  <input type="hidden" name="user_latitude" id="user_latitude">
  <input type="hidden" name="user_longitude" id="user_longitude">
  <input type="hidden" name="distance_from_office" id="distance_from_office">
  
  <script>
    // Office coordinates
    const OFFICE_LAT = 22.4589;
    const OFFICE_LNG = 88.1698;
    const MAX_DISTANCE = 30000; // meters

    // Calculate distance between two points using Haversine formula
    function calculateDistance(lat1, lon1, lat2, lon2) {
      const R = 6371e3; // Earth's radius in meters
      const φ1 = lat1 * Math.PI/180;
      const φ2 = lat2 * Math.PI/180;
      const Δφ = (lat2-lat1) * Math.PI/180;
      const Δλ = (lon2-lon1) * Math.PI/180;

      const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
                Math.cos(φ1) * Math.cos(φ2) *
                Math.sin(Δλ/2) * Math.sin(Δλ/2);
      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
      return R * c;
    }

    // Get current location and check distance
    function checkLocation() {
      const statusDiv = document.getElementById('location_status');
      const submitBtn = document.querySelector('button[type="submit"]');

      if (!navigator.geolocation) {
        statusDiv.className = 'alert alert-danger';
        statusDiv.textContent = 'Geolocation is not supported by your browser';
        submitBtn.disabled = true;
        return;
      }

      navigator.geolocation.getCurrentPosition(
        (position) => {
          const userLat = position.coords.latitude;
          const userLng = position.coords.longitude;
          const distance = calculateDistance(OFFICE_LAT, OFFICE_LNG, userLat, userLng);

          // Store values in hidden inputs
          document.getElementById('user_latitude').value = userLat;
          document.getElementById('user_longitude').value = userLng;
          document.getElementById('distance_from_office').value = distance;

          if (distance <= MAX_DISTANCE) {
            statusDiv.className = 'alert alert-success';
            statusDiv.textContent = 'You are within the office range';
            submitBtn.disabled = false;
          } else {
            statusDiv.className = 'alert alert-danger';
            statusDiv.textContent = `You are ${Math.round(distance)} meters away from office. Maximum allowed distance is ${MAX_DISTANCE} meters.`;
            submitBtn.disabled = true;
          }
        },
        (error) => {
          statusDiv.className = 'alert alert-danger';
          statusDiv.textContent = 'Unable to get your location: ' + error.message;
          submitBtn.disabled = true;
        }
      );
    }

    // Check location when page loads
    window.addEventListener('load', checkLocation);

    // Add refresh button
    const refreshBtn = document.createElement('button');
    refreshBtn.className = 'btn btn-secondary mt-2';
    refreshBtn.textContent = 'Refresh Location';
    refreshBtn.onclick = (e) => {
      e.preventDefault();
      checkLocation();
    };
    document.getElementById('location_status').after(refreshBtn);
  </script>
</div>










                           
                           <div class="col-lg-5 offset-lg-1 text-center">
                             <label for="notes" class="float-left">Notes</label>
                             <textarea maxlength="120" class="form-control mb-4" name="notes" id="notes" rows="3" style="resize: none;"></textarea>
                             <hr>
                             <button type="submit" class="btn btn-primary bg-gradient-primary px-5 btn-lg rounded-pill" >
                               <i class="fas fa-fw fa-sign-in-alt"></i> Time In
                             </button>
                             <hr>
                           </div>
                         </div>
                         <?= form_close() ?>
                       <?php else : ?>
                         <h3 class="text-center my-3">THANK YOU FOR TODAY</h3>
                         <h6 class="card-title text-center mb-4 px-4">The world of business survives less on leadership skills and more on the commitment and dedication of passionate employees like you.<br>Thank you for your hard work.</h6>
                         <?php if ($disable == false) : ?>
                           <div class="row">
                             <a href="<?= base_url('attendance/checkout') ?>" onclick="return confirm('Time Out now? Make sure you are done with you work!')" class="btn btn-danger bg-gradient-danger rounded-pill px-5 btn-lg mx-auto">
                               <i class="fas fa-fw fa-sign-out-alt"></i> <b>Time Out</b>
                             </a>
                           <?php else : ?>
                             <b><p class="text-center text-dark pt-3">See You Tomorrow!</p></b>
                               
                             <?php endif; ?>
                           <?php endif; ?>
                         <?php endif; ?>
                           </div>
                   </div>
                 </div>
               </div>
             </div>
           </div>
           <!-- End  -->
         </div>
         <!-- /.container-fluid -->

       </div>
       <!-- End of Main Content -->