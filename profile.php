<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
       
 <form id="contactForm" class="row g-3" method="POST">

  <div  data-aos="fade-up-righ" class="col-md-6">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" placeholder="Enter your Email" class="form-control" id="inputEmail4"  name="email">
  </div>
  <div  data-aos="fade-up-righ" class="col-md-6">
    <label for="inputPassword4" class="form-label">Password</label>
    <input type="password" placeholder="Create your own password" class="form-control" id="inputPassword4" name="pass">
  </div>
  <div data-aos="fade-up-righ" class="col-12">
    <label for="inputAddress" class="form-label">Address</label>
    <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="addresses">
  </div>
  <div data-aos="fade-up-righ" class="col-md-6">
    <label for="inputCity" class="form-label">City</label>
    <input type="text" class="form-control" id="inputCity" name="city">
  </div>
  <div data-aos="zoom-in-right" class="col-md-4">
    <label for="inputState" class="form-label">State</label>
    <select id="inputState" class="form-select" name="states">
      <option selected>Choose...</option>
      <option>Punjab</option>
      <option>Sindh</option>
      <option>Khyber Pakhtunkhwa</option>
      <option>Balochistan</option>
    </select>
  </div>
  <div data-aos="fade-up-righ" class="col-md-2">
    <label for="inputZip" class="form-label">Zip</label>
    <input type="text" class="form-control" id="inputZip" name="zip">
  </div>
  <div data-aos="fade-up-right" class="col-12">
  <label for="inputMessage" class="form-label">Message</label>
  <textarea class="form-control" id="inputMessage" rows="3" placeholder="Write your message here..." name="comment"></textarea>
</div>
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="gridCheck">
      <label class="form-check-label" for="gridCheck">
        Check me out
      </label>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary" name="sb">Sign in</button>
  </div>
</form>
<?php

$conn = mysqli_connect("127.0.0.1", "root", "", "bussinessdb", 3307);

if(isset($_POST['sb']))
{
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $addresses = $_POST['addresses'];
    $states = $_POST['states'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];
    $comment = $_POST['comment'];

    $query = "INSERT INTO client_record 
    (email, pass, addresses, states, city, zip, comment) 
    VALUES 
    ('$email','$pass','$addresses','$states','$city','$zip','$comment')";

    $execute = mysqli_query($conn, $query);

    if($execute){
        echo "Data inserted successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
</body>
</html>