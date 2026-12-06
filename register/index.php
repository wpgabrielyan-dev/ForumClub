
<?php

session_start();

require_once "../db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $email === "" || $password === "") {

        $message = "All fields are required.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters long.";
        $messageType = "error";

    } elseif (strlen($password) > 72) {

        $message = "Password must not exceed 72 bytes.";

        $messageType = "error";

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password)
                VALUES (:username, :email, :password)";

        try {

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":username" => $username,
                ":email" => $email,
                ":password" => $hashedPassword
            ]);

            session_regenerate_id(true);

            $_SESSION["user_id"] = $pdo->lastInsertId();
            $_SESSION["username"] = $username;

            header("Location: ../index.php");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $message = "Username or email already exists.";
            } else {
                $message = "Registration failed.";
            }

            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/tailwind.css">
    <title>Create Account</title>
</head>
<body class="min-h-screen flex justify-center items-center bg-white p-5">
    
    <div class="flex flex-col md:flex-row items-stretch text-center w-full max-w-6xl m-auto">
        <div class="bg-[linear-gradient(135deg,#212332_0%,#2c2f44_100%)] min-h-125 sm:min-h-162.5 h-auto flex flex-col flex-1 
                    justify-center items-center text-center px-5 sm:px-12 w-full md:flex-1">
            <h2 class="text-bg-light text-3xl sm:text-4xl font-bold font-nunito">Welcome Back!</h2>
            <p class="text-bg-light text-base font-nunito font-semibold mt-2.5">
                To keep connected with us 
                please login with </br> your personal info
            </p>
            <a href="../logIn/index.php" class="bg-transparent border-2 border-accent-purple rounded-full px-6 
                    sm:px-17.5 py-5 mt-10 text-bg-light no-underline font-nunito font-semibold text-base 
                    transition-all duration-300 hover:bg-accent-hover">
                Sign In
            </a>
        </div>
        <div class="w-full md:flex-2  bg-bg-light min-w-0">
            <form action="index.php" method="post" id="registerForm" class="w-full max-w-none min-h-125 sm:min-h-162.5 flex flex-col justify-center items-center text-center">
                <h2 class="text-bg-dark font-nunito font-bold text-3xl sm:text-4xl md:text-5xl m-0">Create Account</h2>
                <p class="text-bg-dark font-nunito font-semibold text-base mt-2.5 mb-1.5">Join our community</p>
                <input type="text" 
                       name="username"
                       placeholder="Username"
                       class="
                       w-full max-w-87.5 bg-[#f1f3f5] border border-[#dcdce5] px-3.5 py-3.5 my-2.5
                        placeholder:text-bg-dark placeholder:font-nunito placeholder:font-semibold placeholder:text-base
                       " required>
                <input type="email" 
                       name="email"
                       placeholder="Email"
                       class="
                       w-full max-w-87.5 bg-[#f1f3f5] border border-[#dcdce5] px-3.5 py-3.5 my-2.5
                        placeholder:text-bg-dark placeholder:font-nunito placeholder:font-semibold placeholder:text-base
                       " required>
                <div class="relative w-full max-w-87.5">
                    <input 
                    type="password"
                    name="password"
                    placeholder="Password"
                    id="password"
                    minlength="8"
                    maxlength="72"
                    class="pr-12 w-full bg-[#f1f3f5] border border-[#dcdce5] px-3.5 py-3.5 my-2.5
                        placeholder:text-bg-dark placeholder:font-nunito placeholder:font-semibold placeholder:text-base
                    " required>
                    <button type="button"
                            id="togglePassword"
                            class="absolute right-2 top-1/2 -translate-y-1/2 border-0 cursor-pointer"
                            >
                        <img src="./image/eye.svg" id="eyeIcon" alt="Show Passvord" class="w-5.5 h-5.5 block">
                    </button>
                </div>
                <?php if ($message !== ""): ?>

                    <div class="<?= $messageType === 'success'
                        ? 'bg-green-100 text-green-700 border border-green-300'
                        : 'bg-red-100 text-red-700 border border-red-300' ?>
                        px-4 py-3 rounded-lg my-4 w-full max-w-87.5 font-semibold">

                        <?= $messageType === 'success' ? '✓ ' : '⚠ ' ?>
                        <?= htmlspecialchars($message) ?>

                    </div>

                <?php endif; ?>
                <button 
                        type="submit"
                        class="bg-accent-purple border-0 rounded-full px-6 sm:px-17.5 py-5 text-bg-light 
                            no-underline mt-5 font-nunito font-semibold text-base cursor-pointer transition-colors
                            duration-300 hover:bg-accent-hover                      
                        ">
                    Register
                </button>
            </form>
        </div>
    </div>


    <script src="register.js"></script>
</body>
</html>