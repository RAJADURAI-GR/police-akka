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

<?php include 'policehead.php'; ?>
    <!-- end header section -->
  </div>

  <!-- contact section -->

  <section class="contact_section layout_padding">
    <div class="contact_bg_box">
      <div class="img-box">
        <img src="images/contact-bg.jpg" alt="">
      </div>
    </div>
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
         POLICE LOGIN FORM
        </h2>
      </div>
      <div class="">
        <div class="row">
          <div class="col-md-7 mx-auto">
            <form action="policelogin_act.php" method="POST">
              <div class="contact_form-container">
                <div>
                  <div>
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
				if you have an account<a href="policeregister.php" > Register here</a>
              </div>
            </form>
								
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end contact section -->


  <!-- footer section -->

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/custom.js"></script>
</body>

</html>