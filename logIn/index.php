<?php
session_start();
require_once "../db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "All fields are required.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";
        $messageType = "error";

    } else {

        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":email" => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {

            if (password_verify($password, $user["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];

                header("Location: ../index.php");
                exit;

            } else {

                $message = "Incorrect password.";
                $messageType = "error";

            }

        } else {

            $message = "User not found.";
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
    <title>Log In to your Account</title>
</head>

<body class="min-h-screen flex justify-center items-center bg-white p-5">

    <div class="flex flex-col md:flex-row items-stretch justify-center text-center w-full max-w-275 m-auto">

        <div class="w-full md:flex-2 min-w-0">
            <form action="index.php" method="post"
                class="w-full min-h-125 sm:min-h-162.5 bg-bg-light flex flex-col justify-center items-center text-center px-4 sm:px-8">

                <h2 class="text-3xl sm:text-4xl font-nunito font-bold text-bg-dark">
                    Sign In
                </h2>

                <p class="text-[0.95rem] font-nunito font-normal text-bg-dark mt-3.5 mb-2.5">
                    and join our community
                </p>

                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    class="w-full max-w-87.5 bg-[#f1f3f5] border border-[#dcdce5] px-3.75 py-3.75 my-2.5 placeholder:text-bg-dark placeholder:font-nunito placeholder:font-semibold placeholder:text-base"
                    required
                    >

                <div class="relative w-full max-w-87.5">

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        id="password"
                        class="w-full bg-[#f1f3f5] border border-[#dcdce5] px-3.75 py-3.75 pr-12.5 my-2.5 placeholder:text-bg-dark placeholder:font-nunito placeholder:font-semibold placeholder:text-base"
                        required
                        >

                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute right-2 top-1/2 -translate-y-1/2 bg-transparent border-0 cursor-pointer"
                    >
                        <img
                            src="./image/eye.svg"
                            id="eyeIcon"
                            alt="Show password"
                            class="w-5.5 h-5.5 block"
                        >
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
                    class="bg-accent-purple border-2 border-transparent rounded-full px-6 sm:px-17.5 py-5 text-bg-light mt-4 font-nunito font-semibold text-base cursor-pointer transition-colors duration-300 hover:bg-accent-hover"
                >
                    Sign In
                </button>

            </form>
        </div>

        <div class="w-full md:flex-1 min-h-125 sm:min-h-162.5 bg-[linear-gradient(135deg,#212332_0%,#2c2f44_100%)] flex flex-col justify-center items-center text-center px-5 sm:px-12.5">

            <h2 class="text-3xl sm:text-4xl font-nunito font-bold text-bg-light">
                Hello!
            </h2>

            <p class="text-[0.95rem] font-nunito font-normal text-bg-light mt-3.5 mb-2.5">
                Enter your details and start your <br>
                journey with us
            </p>

            <a
                href="../register/index.php"
                class="bg-transparent border-2 border-accent-purple rounded-full px-6 sm:px-17.5 py-5 text-bg-light no-underline mt-10 font-nunito font-semibold text-base transition-all duration-300 hover:bg-accent-hover"
            >
                Register
            </a>

        </div>

    </div>

    <script src="logIn.js"></script>

</body>
</html>
