  <?php
    $insert = false;
  if(isset($_POST['firstName'])){
    $server="localhost";
    $username="id19303450_appointment_123";
    $password="Mian.Hammad12354";

    $con = mysqli_connect($server,$username,$password);

    if(!$con){
        die("Connection failed due to" . mysqli_connect_error());
    }
    else{
       //echo "Connection successful!...";
    }
    
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $number = $_POST['number'];
    $date = $_POST['date'];
    $doc = $_POST['doc'];
    $time = $_POST['time'];

    $sql = "INSERT INTO `id19303450_appointment`.`appointment` (`firstName`, `lastName`, `gender`, `email`, `city`, `number`, `date`, `time`, `doc`) 
    VALUES ('$firstName', '$lastName', '$gender', '$email', '$city', '$number', '$date', '$time', '$doc');";

    //echo $sql;

    if($con->query($sql) == true){
       //echo "Successfully inserted";

      // Flag for successful insertion
        $insert = true;
    }
    else{
      echo "ERROR: $sql <br> $con->error";
    }

      //Close the database connection
     $con->close();
}

    // // Database connection
    // $conn = new mysqli('localhost','root','','test');
    // if($conn->connect_error){
    //     echo "$conn->connect_error";
    //     die("Connection Failed : ". $conn->connect_error);
    // } else {
    //     $sql = ("INSERT INTO 'test'.'appointment' ('firstName', 'lastName', 'gender', 'email', 'city', 'number', 'date', 'doc') 
    //     values('$firstName', '$lastName', '$gender', '$email', '$city', '$number', '$date', '$doc')");
    //     // $stmt->bind_param("sssssiis", $firstName, $lastName, $gender, $email, $city, $number, $date, $doc);
    //     // $execval = $stmt->execute();
    //     //echo $execval;
    //     echo $sql;
    //     echo "Registration successfully...";
    //     //$stmt->close();
    //     $conn->close();
    //}
?> 

<!DOCTYPE html>
<html>
  <head>
    <title>Registration Page</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body>
    <header class="text-gray-600 bg-blue-100 body-font">
      <div class="container mx-auto flex flex-wrap flex-col md:flex-row items-center">
          <div class="logo"><img src="images/CARE-STAR.png"></div>
          <a class="flex title-font font-medium items-center text-gray-900 mb-4 md:mb-0">
              <a href="index.html"><span class="ml-3 text-blue-600 text-xl">Care Star</span></a>
          </a>
        <nav class="md:mr-auto md:ml-4 md:py-1 md:pl-4 md:border-l md:border-gray-400	flex flex-wrap items-center text-base justify-center">
          <a class="mr-5 hover:text-blue-400 text-blue-500" href="connect.php">APPOINTMENTS</a>
          <a class="mr-5 hover:text-blue-400" href="#doc">DOCTORS</a>
          <a class="mr-5 hover:text-blue-400">DEPARTMENTS</a>
          <a class="mr-5 hover:text-blue-400" href="#con">CONTACT US</a>
          <a class="mr-5 hover:text-blue-400" href="#pri">PRIVACY & POLICY</a>
        </nav>
        <a href="signup.php"><button class="inline-flex items-center bg-gray-100 border-0 py-1 px-3 focus:outline-none hover:bg-blue-200 rounded text-base mt-4 md:mt-0">Sign up</a>
          <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-1" viewBox="0 0 24 24">
            <path d="M5 12h14M12 5l7 7-7 7"></path>
          </svg>
        </button>
      </div>
    </header>

  <section class="text-gray-600 body-font relative">
   <div class="container px-5 py-20 mx-auto">
    <div class="flex flex-col text-center w-full mb-12">
      <a id="con"><h1 class="text-4xl title-font mb-4 text-blue-500">REQUEST AN APPOINTMENT</h1></a>
      <p class="lg:w-2/3 mx-auto leading-relaxed text-base text-blue-400">We are always here to make sure your healthcare. Submit the form for appointment.</p>
    <?php
            if($insert == true){
            echo "<p class='lg:w-2/3 mx-auto leading-relaxed text-lg text-base text-green-500'>Thanks for Resgitration. Now you can login to your account.</p>";
            }
    ?>
    </div>
    <div class="lg:w-1/2 md:w-2/3 mx-auto">
      <div class="flex flex-wrap -m-2">
        <div class="p-2 w-1/2">
        <form action="connect.php" method="post">
          <div class="relative">  
            <label for="firstName" class="leading-7 text-lg text-gray-600">First Name</label>
            <input type="text" id="firstName" name="firstName" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="lastName" class="leading-7 text-lg text-gray-600">Last Name</label>
            <input type="text" id="lastName" name="lastName" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="gender" class="leading-7 text-lg text-gray-600">Gender</label>
          <div class="w-full">
            <label for="Male" class="leading-7 p-4 text-sm text-gray-600">
              <input type="radio" value="male" id="gender" name="gender" class="inline-flex">
              Male</label>
            <label for="Male" class="leading-7 p-4 text-sm text-gray-600">
              <input type="radio" value="female" id="gender" name="gender" class="">
              Female
            </label>
              <label for="Male" class="leading-7 p-4 text-sm text-gray-600">
                <input type="radio" value="other" id="gender" name="gender" class="">
                Other
              </label>  
            </div>
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="email" class="leading-7 text-lg text-gray-600">Email</label>
            <input type="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" placeholder="example@example.com" placeholder name="email" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="number" class="leading-7 text-lg text-gray-600">Phone Number</label>
            <input type="text" id="number" pattern="[0-9]{11}" placeholder="03XX-XXXXXXX" name="number" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="city" class="leading-7 text-lg text-gray-600">City</label>
            <input type="text" id="city" name="city" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="date" class="leading-7 text-lg text-gray-600">Date</label>
            <input type="date" id="date" name="date" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="time" class="leading-7 text-lg text-gray-600">Time</label>
            <input type="time" value="00:00" id="time" min="09:00" max="18:00" name="time" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
          </div>
        </div>
        <div class="p-2 w-1/2">
          <div class="relative">
            <label for="doc" class="leading-7 text-lg text-gray-600">Doctor</label>
                <Select id="doc" name="doc" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                <option value=" " selected=""> </option>
                <option value="Amanda Smith">Amanda Smith</option>
                <option value="Alper Kamu">Alper Kamu</option>
                <option value="Atticus Finch">Atticus Finch</option>
                <option value="Henry Letham">Henry Letham</option>
                </Select>
          </div>
        </div>
        <div class="p-2 w-full py-6">
          <button class="flex mx-auto text-white bg-blue-400 border-0 py-2 px-6 focus:outline-none hover:bg-gray-400 rounded text-lg">SUBMIT REQUEST</button>
        </div>
        <div class="p-2 w-full pt-8 mt-8 border-t border-gray-200 text-center">
          <a class="text-blue-400">care.star@gmail.com</a>
          <p class="leading-normal my-5">Township
            <br>Lahore,Pakistan
          </p>
          <span class="inline-flex">
            <a class="text-gray-500">
              <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>
              </svg>
            </a>
            <a class="ml-4 text-gray-500">
              <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
                <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"></path>
              </svg>
            </a>
            <a class="ml-4 text-gray-500">
              <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01"></path>
              </svg>
            </a>
            <a class="ml-4 text-gray-500">
              <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"></path>
              </svg>
            </a>
          </span>
        </div>
      </div>
    </form>
    </div>
  </div>
</section>

<footer class="text-gray-600 bg-blue-200 body-font">
  <div class="container mx-auto flex items-center sm:flex-row flex-col">
    <div class="logo"><img src="images/CARE-STAR.png"></div>
  <a id="pri" class="flex title-font font-medium items-center md:justify-start justify-center text-gray-900">
    <span class="ml-3 text-xl">CARE STAR</span>
  </a>
  <p class="text-sm text-gray-500 sm:ml-4 sm:pl-4 sm:border-l-2 sm:border-gray-200 sm:py-2 sm:mt-0 mt-4">© 2022 CARESTAR —
    <a href="https://twitter.com/knyttneve" class="text-gray-600 ml-1" rel="noopener noreferrer" target="_blank">@care_star</a>
  </p>
  <span class="inline-flex sm:ml-auto sm:mt-0 mt-4 justify-center sm:justify-start">
    <a class="text-gray-500">
      <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
        <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>
      </svg>
    </a>
    <a class="ml-3 text-gray-500">
      <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
        <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"></path>
      </svg>
    </a>
    <a class="ml-3 text-gray-500">
      <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-5 h-5" viewBox="0 0 24 24">
        <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
        <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01"></path>
      </svg>
    </a>
    <a class="ml-3 text-gray-500">
      <svg fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="0" class="w-5 h-5" viewBox="0 0 24 24">
        <path stroke="none" d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"></path>
        <circle cx="4" cy="4" r="2" stroke="none"></circle>
      </svg>
    </a>
  </span>
</div>
</footer>

  </body>
</html>