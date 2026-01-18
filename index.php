<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit(); // 🔴 very important
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>


    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
</head>

<body class="bg-gradient-to-br from-slate-50 via-gray-100 to-slate-200">

    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">


        <div class="w-full max-w-md sm:max-w-lg 
                bg-white rounded-2xl shadow-2xl
                p-6 sm:p-8 text-center">


            <h1 class="text-2xl sm:text-3xl font-extrabold 
                   text-gray-800 mb-4">
                Welcome to Dashboard
            </h1>


            <p class="text-gray-600 mb-8 text-sm sm:text-base">
                You are successfully logged in.
            </p>


            <a href="logout.php" class="inline-flex items-center justify-center
                  text-white bg-gradient-to-r from-red-500 to-orange-500
                  hover:from-red-600 hover:to-orange-600
                  focus:ring-4 focus:ring-red-300
                  font-semibold rounded-lg
                  px-6 py-3
                  transition-all duration-200">
                Logout
            </a>

        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

</body>

</html>