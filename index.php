 <!DOCTYPE html>
 <html lang="en">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>php</title>
     <style>

      h3{
         color:darkcyan;
         text-align: center;
      }
      form{
         background-color: darkcyan;
         width: 100%;
         color: white;
      }
      .wrapper-div{
         width: 40%;
         margin: auto;
         border: 2px solid cyan;
      }
      b</style>
     </style>
 </head>
 <body>
     
     <div class="wrapper-div">
       <h3>Registration Form</h3>
      <form action="index.php" method="post">
         <div>
         <br>
         <label for="name">Name: </label>
         <input type="text" name="name" id="name" placeholder="your name here...">
         </div>
         <br>
         <div>
          <label for="gender">Gender: </label>
          <input type="radio" name="gender" value="male">Male
          <input type="radio" name="gender" value="female">Female
         </div>
         <br>
         <div>
         <label for="Age">Age: </label>
         <input type="number" name="age">
         </div>
         <br>
         <div>
            <label for="dob">Date of Birth: </label>
            <input type="date" name="date">
         </div>
         <br>
         <div>
          <label for="tel">Mobile No: </label>
          <input type="tel" name="tel">
         </div>
         <br>
         <div>
            <label for="email">Email: </label>
            <input type="email" name="email">
         </div>
         <br>
         <div>
          <label for="password">Password: </label>
          <input type="password" name="password">
         </div>
         <br>
         <input type="submit" name="submit" value="Submit" style="background-color:cyan; border: 2px solid white; color:coral;"><br>
         <br>
     </form>
     </div>
      
 </body>
 </html>
 <?php
 if(isset($_POST["submit"])){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $Mobile_No = $_POST["tel"];
    $password = $_POST["password"];
    $date = $_POST["date"];
    $email = $_POST["email"];
    echo"Name: {$name}<br>";
    echo"Age: {$age}<br>";
    echo"Gender: {$gender}<br>";
    echo"Mobile No: {$Mobile_No}<br>";
    echo"Password: {$password}<br>";
    echo"Date of Birth: {$date}<br>";
    echo"Email: {$email}";
 }
?>