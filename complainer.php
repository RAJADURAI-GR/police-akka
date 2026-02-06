<?php
include 'db.php';
$email=$_GET['email'];
$sql="select *from women where email='$email'";
$r=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($r))
{
	$name=$row['name'];
	$fname=$row['fname'];
	$dob=$row['dob'];
	$mobile=$row['mobile'];
	$aadhar=$row['aadhar'];
	$address=$row['address'];
	$email=$row['email'];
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
        <img src="images/hero-bg.jpg" alt="">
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
         COMPLAINER DETAILS PAGE
        </h2>
      </div>
      <div class="">
        <div class="row">
          <div class="col-md-7 mx-auto">
            <form action="womenregister_act.php" method="POST">
              <div class="contact_form-container">
                <div>
				<div>
                    <input type="text" name="name" value="<?php echo $name ?>"  placeholder="NAME" disabled="disabled" />
                  </div>
				  <div>
                    <input type="text" name="fname" value="<?php echo $fname ?>" placeholder="FATHER NAME" disabled="disabled" />
                  </div>
				  <div>
                    <input type="text" name="dob" placeholder="DOB" value="<?php echo $dob ?>" disabled="disabled" />
                  </div>
				  <div>
                    <input type="text" name="mobile" placeholder="MOBILE NUM"  value="<?php echo $mobile ?>" disabled="disabled"/>
                  </div>
                  <div>
				  <div>
                    <input type="text" name="aadhar" placeholder="AADHAR NUM" value="<?php echo $aadhar ?>" disabled="disabled" />
                  </div>
				  <div>
                    <input type="text" name="address" placeholder="ADDRESS" value="<?php echo $address ?>" disabled="disabled" />
                  </div>
                    <input type="email" name="email" placeholder="EMAIL" value="<?php echo $email ?>" disabled="disabled" />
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

  <!-- info section -->
  <section class="info_section ">
    <div class="container">
      <div class="row">
        <div class="col-md-3">
          <div class="info_logo">
            <a class="navbar-brand" href="index.html">
              <span>
                Guarder
              </span>
            </a>
            <p>
              dolor sit amet, consectetur magna aliqua. Ut enim ad minim veniam, quisdotempor incididunt r
            </p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="info_links">
            <h5>
              Useful Link
            </h5>
            <ul>
              <li>
                <a href="">
                  dolor sit amet, consectetur
                </a>
              </li>
              <li>
                <a href="">
                  magna aliqua. Ut enim ad
                </a>
              </li>
              <li>
                <a href="">
                  minim veniam,
                </a>
              </li>
              <li>
                <a href="">
                  quisdotempor incididunt r
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-md-3">
          <div class="info_info">
            <h5>
              Contact Us
            </h5>
          </div>
          <div class="info_contact">
            <a href="" class="">
              <i class="fa fa-map-marker" aria-hidden="true"></i>
              <span>
                Lorem ipsum dolor sit amet,
              </span>
            </a>
            <a href="" class="">
              <i class="fa fa-phone" aria-hidden="true"></i>
              <span>
                Call : +01 1234567890
              </span>
            </a>
            <a href="" class="">
              <i class="fa fa-envelope" aria-hidden="true"></i>
              <span>
                demo@gmail.com
              </span>
            </a>
          </div>
        </div>
        <div class="col-md-3">
          <div class="info_form ">
            <h5>
              Newsletter
            </h5>
            <form action="#">
              <input type="email" placeholder="Enter your email">
              <button>
                Subscribe
              </button>
            </form>
            <div class="social_box">
              <a href="">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-youtube" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-instagram" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end info_section -->




  <!-- footer section -->

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/custom.js"></script>
</body>

</html>