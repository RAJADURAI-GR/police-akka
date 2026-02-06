<?php
include 'db.php';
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
         REGISTRATION FORM
        </h2>
      </div>
      <div class="">
        <div class="row">
          <div class="col-md-7 mx-auto">
            <form action="womenregister_act.php" method="POST">
              <div class="contact_form-container">
                <div>
				<div>
                    <input type="text" name="name" placeholder="NAME" />
                  </div>
				  <div>
                    <input type="text" name="fname" placeholder="FATHER NAME" />
                  </div>
				  <div>
                    <input type="text" name="dob" placeholder="DOB" />
                  </div>
				  <div>
                    <input type="text" name="mobile" placeholder="MOBILE NUM" />
                  </div>
                  <div>
				  <div>
                    <input type="text" name="aadhar" placeholder="AADHAR NUM" />
                  </div>
				  <div>
                    <input type="text" name="address" placeholder="ADDRESS" />
                  </div>
                    <input type="email" name="email" placeholder="EMAIL" />
                  </div>
                  <div>
                    <input type="password" name="pass" placeholder="PASSWORD " />
                  </div>
                
                  <div class="btn-box ">
                    <button type="submit">
                      Login
                    </button>

                  </div>
                </div>
				if you have an account<a href="womenlogin.php" > Login here</a>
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