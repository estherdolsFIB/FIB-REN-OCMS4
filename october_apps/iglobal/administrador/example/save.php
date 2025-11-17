<?php
//Get the base-64 string from data
$filteredData=substr($_POST['img_val'], strpos($_POST['img_val'], ",")+1);

//Decode the string
$unencodedData=base64_decode($filteredData);

//Save the image
file_put_contents('captures/img.png', $unencodedData);
?>
            
<?php
//Show the image
echo '<center><img src="'.$_POST['img_val'].'" /></center>';
?>

<center><p><a class="btn" href="#" onclick="close_window();return false;">Tancar finestra</a></p></center>

<script type="text/javascript">
function close_window() {
  if (confirm("Segur que vols tancar la finestra?")) {
    close();
  }
}
</script>
<style type="text/css">
  .btn {
  background: #ffa101;
  background-image: -webkit-linear-gradient(top, #ffa101, #ffa101);
  background-image: -moz-linear-gradient(top, #ffa101, #ffa101);
  background-image: -ms-linear-gradient(top, #ffa101, #ffa101);
  background-image: -o-linear-gradient(top, #ffa101, #ffa101);
  background-image: linear-gradient(to bottom, #ffa101, #ffa101);
  -webkit-border-radius: 5;
  -moz-border-radius: 5;
  border-radius: 5px;
  font-family: Arial;
  color: #ffffff;
  font-size: 12px;
  padding: 10px 20px 10px 20px;
  text-decoration: none;

}

.btn:hover {
  background: #444444;
  background-image: -webkit-linear-gradient(top, #444444, #444444);
  background-image: -moz-linear-gradient(top, #444444, #444444);
  background-image: -ms-linear-gradient(top, #444444, #444444);
  background-image: -o-linear-gradient(top, #444444, #444444);
  background-image: linear-gradient(to bottom, #444444, #444444);
  text-decoration: none;
}
</style>