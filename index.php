<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process form submission
    $name   = htmlspecialchars($_POST['name']);
    $USN    = htmlspecialchars($_POST['USN']);
    $email  = htmlspecialchars($_POST['email']);
    $phone  = htmlspecialchars($_POST['phone']);
    $dob    = htmlspecialchars($_POST['dob']);
    $gender = htmlspecialchars($_POST['gender']);
    $course = htmlspecialchars($_POST['course']);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>Registration Success</title>
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
      <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
          background: linear-gradient(135deg, #6e8efb, #a777e3);
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
        }
        .success-box {
          background: white;
          padding: 30px;
          border-radius: 15px;
          text-align: left;
          box-shadow: 0 0 15px rgba(0,0,0,0.1);
          width: 420px;
          animation: pop 0.6s ease;
        }
        @keyframes pop {
          from { transform: scale(0.5); opacity: 0; }
          to { transform: scale(1); opacity: 1; }
        }
        h2 { color: #333; margin-bottom: 10px; }
        p { color: #444; font-size: 15px; margin: 6px 0; }
        strong { color: #6e8efb; }
        button {
          margin-top: 15px;
          background: #6e8efb;
          color: white;
          padding: 10px 20px;
          border: none;
          border-radius: 8px;
          cursor: pointer;
          font-size: 15px;
          font-weight: 600;
          transition: 0.3s;
        }
        button:hover {
          background: #5a7cf7;
        }
      </style>
    </head>
    <body>
      <div class="success-box">
        <h2>🎉 Thank You for Registering!</h2>
        <p><strong>Name:</strong> <?php echo $name; ?></p>
        <p><strong>USN:</strong> <?php echo $USN; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Phone:</strong> <?php echo $phone; ?></p>
        <p><strong>Date of Birth:</strong> <?php echo $dob; ?></p>
        <p><strong>Gender:</strong> <?php echo $gender; ?></p>
        <p><strong>Course:</strong> <?php echo $course; ?></p>
        <hr>
        <p>We appreciate your registration. You will receive a confirmation email shortly.</p>

        <!-- ✅ Fresh reload button -->
        <button onclick="window.location.replace('<?php echo $_SERVER['PHP_SELF']; ?>')">
          Add Another Response
        </button>
      </div>

      <script>
        // Confetti celebration 🎉
        const duration = 3 * 1000;
        const end = Date.now() + duration;

        (function frame() {
          confetti({
            particleCount: 5,
            angle: 60,
            spread: 55,
            origin: { x: 0 }
          });
          confetti({
            particleCount: 5,
            angle: 120,
            spread: 55,
            origin: { x: 1 }
          });
          if (Date.now() < end) {
            requestAnimationFrame(frame);
          }
        }());
      </script>
    </body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Online Registration Form</title>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
      background: linear-gradient(135deg, #6e8efb, #a777e3);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: white;
      width: 420px;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
      transition: 0.3s ease;
    }

    .container:hover {
      transform: translateY(-5px);
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    button {
      width: 100%;
      background: #6e8efb;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
      transition: 0.3s;
    }

    button:hover {
      background: #5a7cf7;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Online Registration Form</h2>
    <form id="regForm" method="POST" action="">
      <input type="text" name="name" placeholder="Full Name" required />
      <input type="text" name="USN" placeholder="USN" required />
      <input type="email" name="email" placeholder="Email Address" required />
      <input type="tel" name="phone" placeholder="Phone Number" required />
      <input type="date" name="dob" required />

      <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
      </select>

      <select name="course" required>
        <option value="">Select Course</option>
        <option>B.Tech</option>
        <option>BCA</option>
        <option>MCA</option>
        <option>B.Sc</option>
      </select>

      <button type="submit">Register</button>
    </form>
  </div>
</body>
</html>
