<?php

session_start();

require_once "../db.php";

// Ստանում ենք Թոփիք-ի ID-ն URL-ից
$topicId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Ստուգում ենք՝ արդյոք ID-ն վավեր է
if (!$topicId) {
    http_response_code(404);
    exit("Topic not found.");
}

// Ստանում ենք տվյալ Թոփիք-ը MySQL-ից
$sql = "
    SELECT
        topics.id,
        topics.user_id,
        topics.category,
        topics.post_type,
        topics.title,
        topics.body,
        topics.created_at,
        users.username
    FROM topics
    INNER JOIN users ON topics.user_id = users.id
    WHERE topics.id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $topicId
]);

$topic = $stmt->fetch(PDO::FETCH_ASSOC);

// Եթե նման ID-ով Թոփիք գոյություն չունի
if (!$topic) {
    http_response_code(404);
    exit("Topic not found.");
}

$isLoggedIn = isset($_SESSION["user_id"]);
$currentTopicId = $topic["id"];

// Ստանում ենք տվյալ Թոփիք-ի բոլոր մեկնաբանությունները
$commentsSql = "
    SELECT
        comments.id,
        comments.user_id,
        comments.parent_id,
        comments.content,
        comments.created_at,
        users.username
    FROM comments
    INNER JOIN users ON comments.user_id = users.id
    WHERE comments.topic_id = :topic_id
    ORDER BY comments.created_at DESC
";


$commentsStmt = $pdo->prepare($commentsSql);

$commentsStmt->execute([
  ":topic_id" => $topicId
  ]);
  
  $comments = $commentsStmt->fetchAll(PDO::FETCH_ASSOC);
  
  $commentsByParent = [];
  
  foreach ($comments as $comment) {
      $parentId = $comment["parent_id"] ?? 0;
      $commentsByParent[$parentId][] = $comment;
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

    <title>Topic Details</title>
  </head>

  <body class="min-h-screen bg-[#1D1F2C] font-nunito">
    <!-- Header -->
    <header class="w-full bg-[#1D1F2C] border-b border-white/10">
      <nav
        class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center relative"
      >
        <!-- Logo -->
        <a href="../index.php" class="text-2xl font-black text-bg-light">
          Forum<span class="text-accent-purple">Club</span>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden min-[426px]:flex items-center gap-6">
          <a
            href="../index.php"
            class="text-bg-light font-semibold hover:text-accent-purple transition-colors duration-300"
          >
            Topics
          </a>

          <a
            href="../createtopic/index.php"
            class="text-bg-light font-semibold hover:text-accent-purple transition-colors duration-300"
          >
            Create Topic
          </a>

          <?php if ($isLoggedIn): ?>
          
            <a href="../logout.php" class="nav-link bg-accent-purple text-bg-light px-5 py-2 rounded-full font-semibold hover:bg-accent-hover transition-all duration-300">
                Logout
            </a>
            
          <?php else: ?>
          
            <a href="../logIn/index.php" class="nav-link bg-accent-purple text-bg-light px-5 py-2 rounded-full font-semibold hover:bg-accent-hover transition-all duration-300">
                LogIn
            </a>
          <?php endif; ?>
          <!-- <a
            href="../logIn/index.php"
            class="bg-accent-purple text-bg-light px-5 py-2 rounded-full font-semibold hover:bg-accent-hover transition-all duration-300"
          >
            Login
          </a> -->
        </div>

        <!-- Hamburger Button -->
        <button
          id="menuToggle"
          type="button"
          class="min-[426px]:hidden text-bg-light text-3xl"
          aria-label="Open menu"
          aria-expanded="false"
        >
          &#9776;
        </button>

        <!-- Mobile Menu -->
        <div
          id="mobileMenu"
          class="hidden min-[426px]:hidden absolute top-full right-0 w-52 bg-[#2A2D40] rounded-lg shadow-lg p-5 flex-col gap-5 z-50"
        >
          <a
            href="../index.php"
            class="text-bg-light font-semibold hover:text-accent-purple transition-colors duration-300"
          >
            Topics
          </a>

          <a
            href="../createtopic/index.php"
            class="text-bg-light font-semibold hover:text-accent-purple transition-colors duration-300"
          >
            Create Topic
          </a>


          <?php if ($isLoggedIn): ?>
          
            <a href="../logout.php" class=" bg-accent-purple text-bg-light px-5 py-2 rounded-full font-semibold hover:bg-accent-hover transition-all duration-300">
                Logout
            </a>
            
          <?php else: ?>
          
            <a href="../logIn/index.php" class=" bg-accent-purple text-bg-light px-5 py-2 rounded-full font-semibold hover:bg-accent-hover transition-all duration-300">
                LogIn
            </a>
          <?php endif; ?>
          <!-- <a
            href="../logIn/index.php"
            class="bg-accent-purple text-bg-light px-5 py-2 rounded-full font-semibold text-center hover:bg-accent-hover transition-all duration-300"
          >
            Login
          </a> -->
        </div>
      </nav>
    </header>

    <!-- Topic Information -->
    <section class="max-w-6xl mx-auto px-4 py-10">
      <div class="bg-[#2A2D40] rounded-xl p-6 md:p-8">
        <div class="flex flex-wrap items-center gap-3 mb-5">

            <span class="bg-accent-purple/10 text-accent-purple px-4 py-1.5 rounded-full text-sm font-bold">
                <?= htmlspecialchars($topic['category']) ?>
            </span>

            <span class="bg-topic-btn/10 text-text-color px-4 py-1.5 rounded-full text-sm font-bold">
                <?= htmlspecialchars($topic['post_type']) ?>
            </span>

            <?php if ($isLoggedIn && $_SESSION["user_id"] == $topic["user_id"]): ?>

                <button
                    type="button"
                    id="deleteTopicBtn"
                    class="bg-red-500/10 text-red-400 px-4 py-1.5 rounded-full text-sm font-bold hover:bg-red-500/20 transition-colors cursor-pointer"
                >
                    Delete
                </button>

            <?php endif; ?>

        </div>

        <h1 class="text-2xl md:text-3xl font-black text-text-color mb-6">
            <?= htmlspecialchars($topic['title']) ?>
        </h1>

        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-full bg-accent-purple/20 flex items-center justify-center text-accent-purple font-black text-lg">
                <?= htmlspecialchars(strtoupper(substr($topic['username'], 0, 1))) ?>
            </div>

            <div>
                <p class="font-bold text-text-color">
                    <?= htmlspecialchars($topic['username']) ?>
                </p>

                <p class="text-sm text-gray-500">
                    <?= date("F d, Y", strtotime($topic['created_at'])) ?>
                </p>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-5">
            <p class="text-text-color leading-8 text-base whitespace-pre-wrap">
                <?= htmlspecialchars($topic['body']) ?>
            </p>
        </div>
      </div>
    </section>

    <!-- Comments and Add Comment -->
    <section class="max-w-6xl mx-auto px-4 pb-12">
      <div
        class="grid grid-cols-1 lg:grid-cols-[1.7fr_0.8fr] gap-6 items-start"
      >
        <!-- Comments Card -->
        <div class="bg-[#2A2D40] rounded-xl p-6 md:p-8">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-black text-text-color">Comments</h2>

            <span
                id="commentsCount"
                class="text-gray-400 text-sm font-semibold"
            >
                <?= count($comments) ?>
                <?= count($comments) === 1 ? "Comment" : "Comments" ?>
            </span>
          </div>

          <!-- All Comments -->
          
          <div id="commentsContainer">

              <?php if (!empty($commentsByParent[0])): ?>

                  <?php foreach ($commentsByParent[0] as $comment): ?>

                      <div class="comment-item border-b border-gray-200 pb-6 mb-6"
                            data-comment-id="<?= $comment["id"] ?>"
                      >

                          <div class="flex items-start gap-3">

                              <div class="w-11 h-11 shrink-0 rounded-full bg-accent-purple/20 flex items-center justify-center text-accent-purple font-black">
                                  <?= strtoupper(substr($comment["username"], 0, 1)) ?>
                              </div>

                              <div class="flex-1 min-w-0">

                                  <div class="flex flex-wrap items-center gap-2 mb-2">
                                      <span class="font-bold text-text-color">
                                          <?= htmlspecialchars($comment["username"], ENT_QUOTES, "UTF-8") ?>
                                      </span>

                                      <span class="text-gray-500 text-xs">
                                          <?= date("F d, Y", strtotime($comment["created_at"])) ?>
                                      </span>

                                      <?php if (
                                          $isLoggedIn &&
                                          $_SESSION["user_id"] == $comment["user_id"]
                                      ): ?>

                                          <button
                                              type="button"
                                              class="ml-auto font-bold bg-red-500/10 text-red-400 rounded-lg cursor-pointer px-4 py-1.5 text-sm hover:text-red-500 transition-colors delete-comment-btn"
                                              data-comment-id="<?= $comment["id"] ?>"
                                          >
                                              Delete
                                          </button>
                                          <?php endif; ?>
                                  </div>

                                  <p class="text-text-color leading-7 mb-3">
                                      <?= nl2br(htmlspecialchars($comment["content"], ENT_QUOTES, "UTF-8")) ?>
                                  </p>




                                  <?php if ($isLoggedIn): ?>

                                      <div class="flex items-center gap-4">

                                          <button
                                              type="button"
                                              class="text-accent-purple font-bold text-sm hover:text-accent-hover cursor-pointer transition-colors reply-btn"
                                          >
                                              Reply
                                          </button>

                                      </div>

                                  <?php else: ?>

                                      <a
                                          href="../logIn/index.php"
                                          class="text-accent-purple font-bold text-sm hover:text-accent-hover"
                                      >
                                          Login to reply
                                      </a>

                                  <?php endif; ?>

                                  <div class="reply-form hidden mt-4">

                                      <textarea
                                          placeholder="Write your reply..."
                                          class="w-full min-h-24 p-3 border border-gray-300 rounded-lg outline-none focus:border-accent-purple resize-y text-text-color placeholder:text-text-color"
                                      ></textarea>

                                      <div class="flex justify-end mt-3">
                                          <button
                                              type="button"
                                              class="send-reply-btn bg-accent-purple text-bg-light px-5 py-2 rounded-full font-semibold hover:bg-accent-hover transition-all duration-300"
                                          >
                                              Send
                                          </button>
                                      </div>

                                  </div>

                              </div>
                          </div>

                          <?php if (!empty($commentsByParent[$comment["id"]])): ?>

                              <?php foreach ($commentsByParent[$comment["id"]] as $reply): ?>

                                  <div class="ml-8 md:ml-14 mt-5 pl-4 border-l-2 border-accent-purple/30"
                                        data-comment-id="<?= $reply["id"] ?>"
                                  >

                                      <div class="flex items-start gap-3">

                                          <div class="w-11 h-11 shrink-0 rounded-full bg-accent-purple/20 flex items-center justify-center text-accent-purple font-black text-sm">
                                              <?= strtoupper(substr($reply["username"], 0, 1)) ?>
                                          </div>

                                          <div class="flex-1 min-w-0 w-full">

                                            <div class="flex items-center gap-2 mb-2 w-full">

                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-text-color">
                                                        <?= htmlspecialchars($reply["username"], ENT_QUOTES, "UTF-8") ?>
                                                    </span>

                                                    <span class="text-gray-500 text-xs">
                                                        <?= date("F d, Y", strtotime($reply["created_at"])) ?>
                                                    </span>
                                                </div>

                                                <?php if (
                                                    $isLoggedIn &&
                                                    $_SESSION["user_id"] == $reply["user_id"]
                                                ): ?>
                                                    <button
                                                        type="button"
                                                        class="ml-auto bg-red-500/10 text-red-400 rounded-lg cursor-pointer px-4 py-1.5 font-bold text-sm hover:text-red-500 transition-colors delete-comment-btn"
                                                        data-comment-id="<?= $reply["id"] ?>"
                                                    >
                                                        Delete
                                                    </button>
                                                <?php endif; ?>

                                            </div>

                                            <p class="text-text-color leading-7">
                                                <?= nl2br(htmlspecialchars($reply["content"], ENT_QUOTES, "UTF-8")) ?>
                                            </p>

                                        </div>
                                      </div>
                                  </div>

                              <?php endforeach; ?>

                          <?php endif; ?>

                      </div>

                  <?php endforeach; ?>

              <?php else: ?>

                  <p class="text-gray-400">No comments yet.</p>

              <?php endif; ?>

          </div>

        </div>

        <!-- Add a Comment Card -->
        <div class="bg-[#2A2D40] rounded-xl p-6 md:p-8 lg:sticky lg:top-6">
          <h2 class="text-2xl font-black text-text-color mb-2">
            Add a Comment
          </h2>

          <p class="text-gray-500 mb-6">
            Join the discussion and share your thoughts.
          </p>

          <!-- Login Required Message -->
          <?php if (!$isLoggedIn): ?>

              <!-- Login Required Message -->
              <div class="login-required bg-[#1D1F2C]/5 border border-[#1D1F2C]/10 rounded-lg p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                  <p class="text-text-color font-semibold">
                      Please log in to add a comment.
                  </p>

                  <a
                      href="../logIn/index.php"
                      class="inline-flex justify-center items-center bg-accent-purple text-bg-light px-6 py-2.5 rounded-full font-bold hover:bg-accent-hover transition-all duration-300"
                  >
                      Login
                  </a>

              </div>

          <?php else: ?>

            <!-- Comment Form -->
            <div class="comment-form mt-6">

                <textarea
                    id="commentInput"
                    placeholder="Write your comment..."
                    class="w-full min-h-32 p-4 border border-gray-300 rounded-lg outline-none text-text-color focus:border-accent-purple resize-y placeholder:text-text-color"
                ></textarea>

                <div class="flex justify-end mt-3">
                    <button
                        type="button"
                        id="postCommentBtn"
                        class="bg-accent-purple text-bg-light px-6 py-2.5 rounded-full font-bold hover:bg-accent-hover transition-all duration-300"
                    >
                        Post Comment
                    </button>
                </div>

            </div>

          <?php endif; ?>
        </div>
      </div>
    </section>

    <script>
        const currentTopicId = <?= json_encode($currentTopicId) ?>;
    </script>

    <script src="details.js"></script>
  </body>
</html>
