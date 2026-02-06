<?php
include 'db.php';
session_start();
$email=$_SESSION['email'];
?>
<!DOCTYPE html>
<html>

<head>
  <?php include 'head.php'; ?>
    <style>
        /* CSS starts here */
        body {
            /* Ensures the background of the entire screen is white */
            background-color: #FFFFFF; 
            /* Removes default browser margins for a true full-screen effect */
            margin: 0;
            padding: 0;
        }

        table {
            /* Sets the table background to white */
            background-color: #FFFFFF; 
            /* Optional: styles the table to span the full width of the screen */
            width: 100%;
            /* Optional: styles the table to span the full height of the screen */
           
            border-collapse: collapse; /* Removes space between table borders */
            text-align: center; /* Centers text within cells */
        }

        th, td {
            border: 1px solid #ddd; /* Adds light borders to cells */
          
        }
        /* CSS ends here */
    </style>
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
        <img src="images/contact-bg.jpg" alt="">
      </div>
    </div>
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
         Complaint DETAILS
        </h2>
      </div>
      <div class="">
        <div class="row">
          <div class="col-md-12 mx-auto">
            <form action="#" method="POST">
              
			  
			
			   <table id="datatable-buttons" border="" class="table table-striped table-bordered">
					
                      <thead>
                        <tr>
						
                         
                          <th align="center">COMPLAINER NAME</th>
                          <th align="center">TYPE</th>
                          <th align="center">COMPLAINT</th>
						  <th align="center">Status</th>
                       </tr>
                      </thead>


                      <tbody>
                         <?php 
						
	 $sql = "select *from complaint where user='$email'";
	$r=mysqli_query($conn, $sql);  

											
		while($row = mysqli_fetch_array($r))
		{      
$id=$row[4];	

?>			
			<tr>
			<td align=left><?php echo $row[3] ?></td>
			<td align=center><?php echo $row[0] ?></td>
			<td align=center><?php echo $row[1] ?></td>
			<td align=center>
			<?php
			$sq="select *from status where id='$id'";
			$r1=mysqli_query($conn,$sq);
			while($ro=mysqli_fetch_array($r1))
			{
$st=$ro['1'];
$tim=$ro['2'];		
echo $st. '  -  '.$tim.'<br>';
			}
			?>
			
			</td>
			</tr>

<?php			
		}
	
	?>
						 
                      </tbody>
			
                    </table>
           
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