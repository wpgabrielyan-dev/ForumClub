<?php

session_start();

require_once "../db.php";

if (!isset($_SESSION["user_id"])) {
    echo '<script>
        window.top.location.href = "../logIn/index.php";
    </script>';

    exit;
}

if($_SERVER["REQUEST_METHOD"] === "POST"){
  $category = trim($_POST["category"] ?? "");
  $postType = trim($_POST["postType"] ?? "");
  $title = trim($_POST["title"] ?? "");
  $topicBody = trim($_POST["topicBody"] ?? "");
  
  if (
    $category === "" ||
    $postType === "" ||
    $title === "" ||
    $topicBody === ""
    ){
      die("Please fill in all fields.");
  }
  
  $sql = "INSERT INTO topics (user_id, category, post_type, title, body)
          VALUES (:user_id, :category, :post_type, :title, :body)";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([
    ":user_id" => $_SESSION["user_id"],
    ":category" => $category,
    ":post_type" => $postType,
    ":title" => $title,
    ":body" => $topicBody
    ]);
    
    echo '<script>
    window.top.location.href = "../index.php";
    </script>';
    
    exit;

}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="../css/tailwind.css" />
    <title>New Topic</title>
  </head>

  <body class="flex justify-center items-center min-h-screen p-3">
    <main class="w-full flex justify-center">
      <div
        class="w-full max-w-187 rounded-[10px] bg-bg-light p-3 min-[400px]:py-6.25 min-[400px]:px-6.25 min-[701px]:py-7 min-[701px]:px-12"
      >
        <form action="" method="post" id="createTopicForm">
          <h1
            class="text-bg-dark font-nunito font-black text-[2rem] mb-6.25 min-[701px]:text-4xl min-[701px]:mb-12"
          >
            Create Post
          </h1>

          <div
            class="flex flex-col items-stretch text-bg-dark min-[701px]:flex-row min-[701px]:justify-between min-[701px]:items-center"
          >
            <div class="min-w-0 min-[701px]:mr-5">
              <label
                class="block font-nunito font-semibold text-lg min-[701px]:text-xl"
              >
                Category
              </label>

              <select
                name="category"
                class="w-full min-[701px]:w-75 mt-2 mb-5 p-1.25 border border-[#ccc]"
                id="category"
                required
              >
                <option value="" disabled selected></option>
                <option
                  value="Programming"
                  class="text-black font-nunito font-normal text-[0.9rem]"
                >
                  Programming
                </option>
                <option
                  value="Technology"
                  class="text-black font-nunito font-normal text-[0.9rem]"
                >
                  Technology
                </option>
                <option
                  value="Education"
                  class="text-black font-nunito font-normal text-[0.9rem]"
                >
                  Education
                </option>
                <option
                  value="Design"
                  class="text-black font-nunito font-normal text-[0.9rem]"
                >
                  Design
                </option>
              </select>
            </div>

            <div class="types min-w-0">
              <label
                class="block font-nunito font-semibold text-lg min-[701px]:text-xl"
              >
                Post Type
              </label>

              <select
                name="postType"
                class="w-full min-[701px]:w-75 mt-2 mb-5 p-1.25 border border-[#ccc]"
                id="postType"
                required
              >
                <option value="" disabled selected></option>
                <option
                  value="Question"
                  class="text-black font-nunito font-normal text-[0.9rem]"
                >
                  Question
                </option>
                <option
                  value="Fact"
                  class="text-black font-nunito font-normal text-[0.9rem]"
                >
                  Fact
                </option>
              </select>
            </div>
          </div>

          <div class="question">
            <label
              class="block font-nunito font-semibold text-lg min-[701px]:text-xl"
            >
              Question Title
            </label>

            <input
              name="title"
              type="text"
              placeholder="Your Topic Name"
              class="w-full min-w-0 mt-2 p-1 mb-5 border border-solid border-[#ccc] placeholder:text-[#305b6a]"
              id="topicTitle"
              maxlength="100"
              required
            />
          </div>

          <div class="about">
            <label
              class="block font-nunito font-semibold text-lg min-[701px]:text-xl ml-1"
            >
              Body
            </label>

            <textarea
              name="topicBody"
              id="topicBody"
              maxlength="2000"
              required
              placeholder="Write your Topic"
              class="w-full min-w-0 min-h-37.5 p-3 min-[400px]:p-4 border border-solid border-[#ccc] rounded-xl font-nunito text-base resize-y outline-none mt-2"
            ></textarea>
          </div>

          <div class="flex justify-center items-center mt-4">
            <button
              type="submit"
              class="font-nunito font-semibold text-base text-bg-light bg-accent-purple border-0 py-2.5 px-5 rounded-3xl cursor-pointer transition-all duration-300 hover:bg-accent-hover hover:-translate-y-0.5"
            >
              Create
            </button>
          </div>
        </form>
      </div>
    </main>

    <script src="create.js?v=2"></script>
  </body>
</html>
