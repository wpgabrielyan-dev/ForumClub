<?php

session_start();

require_once "db.php";

$isLoggedIn = isset($_SESSION["user_id"]);
$username = $_SESSION["username"] ?? "";

// Ստանում ենք բոլոր Topic-ները և դրանց հեղինակների անունները
$sql = "
    SELECT
        topics.id,
        topics.category,
        topics.post_type,
        topics.title,
        topics.body,
        topics.created_at,
        users.username,
        COUNT(comments.id) AS comments_count
    FROM topics
    INNER JOIN users ON topics.user_id = users.id
    LEFT JOIN comments ON topics.id = comments.topic_id
    GROUP BY topics.id
    ORDER BY topics.created_at DESC
";

$stmt = $pdo->query($sql);

$topics = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <link rel="stylesheet" href="./css/tailwind.css" />
    <title>ForumClub</title>
  </head>
  <body class="min-h-screen bg-[#1D1F2C] font-nunito">
    <div
      class="mx-auto min-h-screen w-full max-w-7xl px-4 py-2 sm:px-6 md:px-8 lg:px-10"
    >
      <header class="w-full bg-[#1D1F2C] border-b border-white/10">
        <nav
          class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative"
        >
          <h2 class="text-text-color font-nunito text-[1.5rem] font-bold">
            Forum<span class="text-accent-purple">Club</span>
          </h2>

            <!-- Desktop Menu -->
            <div class="hidden min-[426px]:flex items-center gap-6">

                <a href="./index.php" class="nav-link">Home</a>

                <?php if ($isLoggedIn): ?>

                    <span class="nav-link">
                        👤 <?= htmlspecialchars($username) ?>
                    </span>

                    <a href="./logout.php" class="nav-link">
                        Logout
                    </a>

                <?php else: ?>

                    <a href="./logIn/index.php" class="nav-link">
                        LogIn
                    </a>

                    <a href="./register/index.php" class="nav-link">
                        Register
                    </a>

                <?php endif; ?>

            </div>

          <!-- Mobile Menu Button -->
          <button
            id="menuToggle"
            type="button"
            class="min-[426px]:hidden text-text-color text-3xl"
            aria-label="Open menu"
            aria-expanded="false"
          >
            &#9776;
          </button>

          <!-- Mobile Menu -->
          <div id="mobileMenu"
              class="hidden min-[426px]:hidden absolute top-full right-0 w-48 bg-[#2A2D40] rounded-lg shadow-lg p-4 flex-col gap-4 z-50">

              <a href="./index.php" class="nav-link">Home</a>

              <?php if ($isLoggedIn): ?>

                  <span class="nav-link">
                      👤 <?= htmlspecialchars($username) ?>
                  </span>

                  <a href="./logout.php" class="nav-link">
                      Logout
                  </a>

              <?php else: ?>

                  <a href="./logIn/index.php" class="nav-link">LogIn</a>

                  <a href="./register/index.php" class="nav-link">Register</a>

              <?php endif; ?>

          </div>
        </nav>
      </header>

      <main>
        <section class="py-12 sm:py-16 text-center">
          <span
            class="inline-block text-accent-purple text-sm font-bold tracking-[0.2em] uppercase mb-4"
          >
            Welcome to ForumClub
          </span>

          <h1
            class="text-text-color font-nunito text-3xl sm:text-5xl font-black"
          >
            Welcome to our
            <span class="text-accent-purple">Forum</span>
          </h1>

          <p class="text-gray-300 font-nunito text-base sm:text-xl mt-5">
            Share ideas. Ask questions. Learn together.
          </p>

          <div
            class="bg-accent-purple h-1 w-16 rounded-full mx-auto mt-6"
          ></div>
        </section>
        <div
          class="flex flex-wrap justify-between items-center gap-4 mt-10 mb-6"
        >
          <div>
            <span
              class="text-accent-purple text-xs sm:text-sm font-bold uppercase tracking-[0.15em]"
            >
              Explore the community
            </span>

            <h2
              class="text-text-color font-nunito text-2xl sm:text-3xl font-bold mt-1"
            >
              Latest Discussions
            </h2>
          </div>

          <div class="createLink">
            <button
                id="openModal"
                data-logged-in="<?= $isLoggedIn ? 'true' : 'false' ?>"
                class="create-topic-btn transition-transform duration-400 whitespace-nowrap"
            >
                + Create Topic
            </button>
          </div>
        </div>

        <div
    id="topicCardsContainer"
    class="flex flex-col items-center px-4 gap-5"
>
    <?php if (count($topics) > 0): ?>

        <?php foreach ($topics as $topic): ?>

            <div
                class="topic-cards w-full max-w-4xl bg-[#2A2D40] p-6 md:p-8 rounded-xl transition-all duration-300 hover:-translate-y-1"
                data-topic-id="<?= (int)$topic['id'] ?>"
            >

               <div class="flex flex-wrap items-center gap-5">
                <h2 class="text-text-color text-lg sm:text-xl font-bold font-nunito">
                  <?= htmlspecialchars($topic['title']) ?>
                </h2>
                <span class="text-sm font-bold rounded-xl py-1.5 px-4 bg-accent-purple/10 text-accent-purple">
                    <?= htmlspecialchars($topic['post_type']) ?>
                </span>
               </div>

                <div class="flex flex-wrap justify-between items-center gap-3 mt-5">

                    <span class="text-gray-400 text-sm sm:text-base">
                        <?= htmlspecialchars($topic['category']) ?>
                        - by
                        <?= htmlspecialchars($topic['username']) ?>
                    </span>

                    <span
                        id="comments-count-<?= (int)$topic['id'] ?>"
                        class="text-accent-purple text-sm font-bold"
                    >
                        <?= (int)$topic['comments_count'] ?>
                        Comments
                    </span>


                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p class="text-gray-400 text-lg mt-6">
            No topics yet. Be the first to create one!
        </p>

    <?php endif; ?>
</div>
      </main>
      <div class="modal" id="createModal">
        <div class="modalContent">
          <button type="button" class="closeModal" id="closeModal">
            &times;
          </button>
          <iframe id="createTopicFrame" 
                  title="Create Topic Form" 
                  ></iframe>
        </div>
      </div>
    </div>

    <script src="topic.js"></script>
  </body>
</html>
