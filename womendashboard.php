<?php
include 'db.php';
session_start();
$email=$_SESSION['email'];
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

<?php include 'womenhead.php'; ?>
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
         Complaint FORM
        </h2>
      </div>
      <div class="">
        <div class="row">
          <div class="col-md-7 mx-auto">
            <form action="womencomplaint_act.php" method="POST">
              <div class="contact_form-container">
                <div>
                  <div>
				  <select class="form-control" name="type" >
				  <option value="DOMENTIC VIOLENCE">DOMENTIC VIOLENCE</option>
				  <option value="COercive control">COercive control</option>
				  <option value="SEXUAL VIOLENCE(haressment, FGM,rape)">SEXUAL VIOLENCE(haressment, FGM,rape)</option>
				  <option value="Stalking">Stalking</option>
				  <option value="Forced Marriage">Forced Marriage</option>
				  <option value="Honor killing">Honor killing</option>
				  </select>

                  </div>
				  <br>
                  <div>
                   
					<textarea rows="10" cols="20" class="form-control" name="complaint" >
					</textarea>
                  </div>
                <input type="hidden" value="<?php echo $email; ?>" name="user">
                  <div class="btn-box ">
                    <button type="submit">
                      Complaint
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