<?php
include 'db.php';
session_start();
$email=$_SESSION['email'];
$id=$_GET['id'];
$sql="select *from Complaint where id='$id'";
$r=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($r))
{
	$type=$row['0'];
	$complaint=$row['1'];
	$status=$row['2'];
	$user=$row['user'];

}
?>
<!DOCTYPE html>
<html>

<head>
  <?php include 'head.php'; ?>
<body class="sub_page">
  <div class="hero_area">
    <!-- header section strats -->
    <div class="hero_bg_box">
      <div class="img-box">
         <img src="images/1.jpg" alt="">
      </div>
    </div>

<?php include 'policehead.php'; ?>
    <!-- end header section -->
  </div>

  <!-- contact section -->

  <section class="contact_section layout_padding">
    <div class="contact_bg_box">
      <div class="img-box">
        <img src="images/1.jpg" alt="">
      </div>
    </div>
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
         Complaint  Review FORM
        </h2>
      </div>
      <div class="">
        <div class="row">
          <div class="col-md-7 mx-auto">
            <form action="status_act.php" method="POST">
              <div class="contact_form-container">
                <div>
                  <div>
				  Complaint Type : <?php echo $type ?>
				
                  </div>
				  <br>
                  <div>
                   Complaint :<?php echo $complaint; ?>
                  </div>
				   <div>
                   <input type="text"  name="status" placeholder="Enter ur status">
                  </div>
                <input type="hidden" value="<?php echo $id; ?>" name="id" placeholder="">
                  <div class="btn-box ">
                    <button type="submit">
                      Update status
                    </button>

                  </div>
                </div>
				
              </div>
            </form>
								
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end contact section -->



  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/custom.js"></script>
</body>

</html>