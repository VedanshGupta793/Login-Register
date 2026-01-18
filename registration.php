<?php
session_start();

if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />

</head>

<body class="bg-gradient-to-br from-slate-50 via-gray-100 to-slate-200">
    <div>

        <?php

        $email = "";
        $fullName = "";
        if (isset($_POST["submit"])) {

            $fullName = trim($_POST["fullname"]);
            $email = trim($_POST["email"]);
            $password = $_POST["password"];
            $passwordRepeat = $_POST["repeat_password"];

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $errors = [];

            if (empty($fullName) || empty($email) || empty($password) || empty($passwordRepeat)) {
                $errors[] = "All fields are required";
            }
            if (strlen($fullName) < 3) {
                $errors[] = "Full Name must be at least 3 characters long";
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email is not valid";
            }

            if (strlen($password) < 8) {
                $errors[] = "Password must be at least 8 characters long";
            }
            if (strlen($passwordRepeat) < 8) {
                $errors[] = "Repeat Password must be at least 8 characters long";
            }

            if ($password !== $passwordRepeat) {
                $errors[] = "Passwords do not match";
            }

            require_once "database.php";

            $checkSql = "SELECT id FROM users WHERE email = ?";
            $stmt = mysqli_prepare($conn, $checkSql);
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $errors[] = "Email already exists!";
            }

            if (!empty($errors)) {
                foreach ($errors as $error) {
                    echo "
<div class='flex items-start gap-3 p-4 mb-4
            text-red-800
            border border-red-300
            rounded-lg
            bg-red-50
            shadow-sm'
     role='alert'>

    <svg class='w-5 h-5 mt-0.5 text-red-700'
         fill='currentColor' viewBox='0 0 20 20'>
        <path fill-rule='evenodd'
              d='M10 18a8 8 0 100-16 8 8 0 000 16zM9 7a1 1 0 112 0v4a1 1 0 11-2 0V7zm1 6a1.25 1.25 0 100-2.5 1.25 1.25 0 000 2.5z'
              clip-rule='evenodd'/>
    </svg>

    <div class='text-sm sm:text-base font-medium'>
        $error
    </div>
</div>
";
                }
            } else {

                $sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sss", $fullName, $email, $passwordHash);
                    mysqli_stmt_execute($stmt);
                    $fullName = "";
                    $email = "";


                    echo "
<div class='flex items-start gap-3 p-4 mb-4
            text-green-800
            border border-green-300
            rounded-lg
            bg-green-50
            shadow-sm'
     role='alert'>

    <svg class='w-5 h-5 mt-0.5 text-green-700'
         fill='currentColor' viewBox='0 0 20 20'>
        <path fill-rule='evenodd'
              d='M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z'
              clip-rule='evenodd'/>
    </svg>

    <div class='text-sm sm:text-base font-medium'>
        You are registered successfully. Redirecting to login…
    </div>
</div>
";

                    echo "<script>
            setTimeout(function() {
                window.location.href = 'login.php';
            }, 2000);
          </script>";

                } else {
                    echo "
<div class='flex items-start gap-3 p-4 mb-4
            text-red-800
            border border-red-300
            rounded-lg
            bg-red-50
            shadow-sm'
     role='alert'>

    <svg class='w-5 h-5 mt-0.5 text-red-700'
         fill='currentColor' viewBox='0 0 20 20'>
        <path fill-rule='evenodd'
              d='M10 18a8 8 0 100-16 8 8 0 000 16zM9 7a1 1 0 112 0v4a1 1 0 11-2 0V7zm1 6a1.25 1.25 0 100-2.5 1.25 1.25 0 000 2.5z'
              clip-rule='evenodd'/>
    </svg>

    <div class='text-sm sm:text-base font-medium'>
        Something went wrong. Please try again later.
    </div>
</div>
";
                }
            }
        }
        ?>

        <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">


            <div class="w-full max-w-sm sm:max-w-md md:max-w-lg 
                bg-white rounded-2xl shadow-2xl
                p-6 sm:p-8">


                <h2 class="text-2xl sm:text-3xl font-extrabold 
                   text-center text-gray-800 mb-6">
                    Create Your Account
                </h2>


                <form action="registration.php" method="post" class="space-y-4">


                    <div>
                        <label class="block mb-1 text-sm sm:text-base 
                              font-medium text-gray-700">
                            Full Name
                        </label>
                        <input type="text" name="fullname" required value="<?php echo htmlspecialchars($fullName); ?>"
                            placeholder="John Doe" class="bg-gray-50 border border-gray-300 text-gray-900 
                           rounded-lg focus:ring-blue-500 focus:border-blue-500 
                           block w-full p-2.5 sm:p-3">
                    </div>


                    <div>
                        <label class="block mb-1 text-sm sm:text-base 
                              font-medium text-gray-700">
                            Email Address
                        </label>
                        <input type="email" name="email" required value="<?php echo htmlspecialchars($email); ?>"
                            placeholder="name@example.com" class="bg-gray-50 border border-gray-300 text-gray-900 
                           rounded-lg focus:ring-blue-500 focus:border-blue-500 
                           block w-full p-2.5 sm:p-3">
                    </div>


                    <div>
                        <label class="block mb-1 text-sm sm:text-base 
                              font-medium text-gray-700">
                            Password
                        </label>
                        <input type="password" name="password" required placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 
                           rounded-lg focus:ring-blue-500 focus:border-blue-500 
                           block w-full p-2.5 sm:p-3">
                    </div>


                    <div>
                        <label class="block mb-1 text-sm sm:text-base 
                              font-medium text-gray-700">
                            Confirm Password
                        </label>
                        <input type="password" name="repeat_password" required placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 
                           rounded-lg focus:ring-blue-500 focus:border-blue-500 
                           block w-full p-2.5 sm:p-3">
                    </div>


                    <button type="submit" name="submit" class="w-full text-white 
                       bg-gradient-to-r from-blue-600 to-indigo-600
                       hover:from-blue-700 hover:to-indigo-700
                       focus:ring-4 focus:ring-blue-300
                       font-semibold rounded-lg
                       text-sm sm:text-base
                       px-5 py-3
                       transition-all duration-200">
                        Register
                    </button>

                </form>


                <p class="text-sm sm:text-base text-center text-gray-600 mt-6">
                    Already Registered?
                    <a href="login.php" class="text-blue-600 hover:underline font-semibold">
                        Login Here
                    </a>
                </p>

            </div>
        </div>


    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
</body>

</html>