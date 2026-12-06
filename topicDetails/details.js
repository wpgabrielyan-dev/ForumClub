const menuToggle = document.querySelector("#menuToggle");
const mobileMenu = document.querySelector("#mobileMenu");

if (menuToggle && mobileMenu) {
  menuToggle.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
    mobileMenu.classList.toggle("flex");

    const isOpen = !mobileMenu.classList.contains("hidden");

    menuToggle.setAttribute("aria-expanded", isOpen);
  });
}

document.addEventListener("click", async (event) => {
  // Reply button
  const replyButton = event.target.closest(".reply-btn");

  if (replyButton) {
    const comment = replyButton.closest(".comment-item");
    const replyForm = comment.querySelector(".reply-form");

    replyForm.classList.toggle("hidden");

    if (!replyForm.classList.contains("hidden")) {
      replyForm.querySelector("textarea").focus();
    }
  }

  // Delete Comment or Reply
  const deleteButton = event.target.closest(".delete-comment-btn");

  if (deleteButton) {
    const confirmed = confirm("Are you sure you want to delete this comment?");

    if (!confirmed) return;

    const commentId = deleteButton.dataset.commentId;

    const formData = new FormData();
    formData.append("comment_id", commentId);

    try {
      const response = await fetch("./deleteComment.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (!response.ok) {
        alert(data.error || "Could not delete comment!");
        return;
      }

      // Գտնում ենք հենց ջնջվող մեկնաբանությունը կամ պատասխանը
      const commentsContainer = document.querySelector("#commentsContainer");

      const commentElement = Array.from(
        commentsContainer.querySelectorAll("[data-comment-id]"),
      ).find((element) => {
        return element.dataset.commentId === String(commentId);
      });

      if (commentElement) {
        commentElement.remove();
      }

      updateCommentsCount();

      // Եթե այլևս մեկնաբանություններ չկան, ցուցադրում ենք հաղորդագրությունը
      const remainingComments =
        commentsContainer.querySelectorAll(".comment-item");

      if (remainingComments.length === 0) {
        commentsContainer.innerHTML = `
          <p class="text-gray-400">No comments yet.</p>
        `;
      }
    } catch (error) {
      console.error(error);
      alert("Could not delete comment!");
    }
  }

  // Send Reply button
  const sendButton = event.target.closest(".send-reply-btn");

  if (sendButton) {
    const replyForm = sendButton.closest(".reply-form");
    const textarea = replyForm.querySelector("textarea");
    const replyText = textarea.value.trim();

    if (replyText === "") {
      alert("Please write your reply!");
      return;
    }

    const comment = sendButton.closest(".comment-item");
    const parentId = comment.dataset.commentId;

    if (!parentId) {
      alert("Comment ID not found!");
      return;
    }

    const formData = new FormData();

    formData.append("topic_id", currentTopicId);
    formData.append("parent_id", parentId);
    formData.append("content", replyText);

    try {
      const response = await fetch("./addComment.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (!response.ok) {
        alert(data.error || "Could not save reply!");
        return;
      }

      const reply = document.createElement("div");

      reply.className =
        "ml-8 md:ml-14 mt-5 pl-4 border-l-2 border-accent-purple/30";

      reply.dataset.commentId = data.id;

      reply.innerHTML = `
        <div class="flex items-start gap-3">

          <div class="w-11 h-11 shrink-0 rounded-full bg-accent-purple/20 flex items-center justify-center text-accent-purple font-black text-sm">
            ${data.username.charAt(0).toUpperCase()}
          </div>

          <div class="flex-1 min-w-0">

            <div class="flex flex-wrap items-center gap-2 mb-2">

              <span class="font-bold text-text-color"></span>

              <span class="text-gray-500 text-xs">
                ${data.created_at}
              </span>

              <button
                type="button"
                class="ml-auto font-bold bg-red-500/10 text-red-400 rounded-lg cursor-pointer px-4 py-1.5 text-sm hover:text-red-500 transition-colors delete-comment-btn"
                data-comment-id="${data.id}"
              >
                Delete
              </button>

            </div>

            <p class="text-text-color leading-7"></p>

          </div>
        </div>
      `;

      reply.querySelector(".font-bold").textContent = data.username;
      reply.querySelector("p").textContent = data.content;

      replyForm.closest(".comment-item").append(reply);

      textarea.value = "";
      replyForm.classList.add("hidden");

      updateCommentsCount();
    } catch (error) {
      console.error(error);
      alert("Could not save reply!");
    }
  }
});

// Login Message և Comment Form
const loginMessage = document.querySelector(".login-required");
const commentForm = document.querySelector(".comment-form");

// Add New Comment
const postCommentBtn = document.querySelector("#postCommentBtn");

if (postCommentBtn) {
  postCommentBtn.addEventListener("click", async () => {
    const commentInput = document.querySelector("#commentInput");
    const commentText = commentInput.value.trim();

    if (commentText === "") {
      alert("Please write a comment!");
      return;
    }

    const formData = new FormData();

    formData.append("topic_id", currentTopicId);
    formData.append("content", commentText);

    try {
      const response = await fetch("./addComment.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (!response.ok) {
        alert(data.error || "Something went wrong!");
        return;
      }

      const comment = document.createElement("div");

      comment.className = "comment-item border-b border-gray-200 pb-6 mb-6";

      comment.dataset.commentId = data.id;

      comment.innerHTML = `
        <div class="flex items-start gap-3">

          <div class="w-11 h-11 shrink-0 rounded-full bg-accent-purple/20 flex items-center justify-center text-accent-purple font-black">
            ${data.username.charAt(0).toUpperCase()}
          </div>

          <div class="flex-1 min-w-0">

            <div class="flex flex-wrap items-center gap-2 mb-2">

              <span class="font-bold text-text-color"></span>

              <span class="text-gray-500 text-xs">
                ${data.created_at}
              </span>

              <button
                type="button"
                class="ml-auto font-bold bg-red-500/10 text-red-400 rounded-lg cursor-pointer px-4 py-1.5  text-sm hover:text-red-500 transition-colors delete-comment-btn"
                data-comment-id="${data.id}"
              >
                Delete
              </button>

            </div>

            <p class="text-text-color leading-7 mb-3"></p>

            <button
              type="button"
              class="text-accent-purple font-bold text-sm hover:text-accent-hover cursor-pointer transition-colors reply-btn"
            >
              Reply
            </button>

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
      `;

      comment.querySelector(".font-bold").textContent = data.username;
      comment.querySelector("p").textContent = data.content;

      const commentsContainer = document.querySelector("#commentsContainer");

      const emptyMessage = commentsContainer.querySelector("p");

      if (
        emptyMessage &&
        emptyMessage.textContent.trim() === "No comments yet."
      ) {
        emptyMessage.remove();
      }

      commentsContainer.prepend(comment);

      commentInput.value = "";

      updateCommentsCount();
    } catch (error) {
      console.error(error);
      alert("Could not save the comment!");
    }
  });
}

// Update Comments Count
function updateCommentsCount() {
  const totalComments = document.querySelectorAll(
    "#commentsContainer .comment-item, #commentsContainer [data-comment-id]:not(.comment-item):not(.delete-comment-btn)",
  ).length;

  const commentsCount = document.querySelector("#commentsCount");

  if (commentsCount) {
    commentsCount.textContent = `${totalComments} ${totalComments === 1 ? "Comment" : "Comments"}`;
  }

  localStorage.setItem(`topic-comments-${currentTopicId}`, totalComments);
}

// Delete Topic
const deleteTopicBtn = document.querySelector("#deleteTopicBtn");

if (deleteTopicBtn) {
  deleteTopicBtn.addEventListener("click", async () => {
    const confirmed = confirm("Are you sure you want to delete this topic?");

    if (!confirmed) return;

    const formData = new FormData();

    formData.append("topic_id", currentTopicId);

    try {
      const response = await fetch("./deleteTopic.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (!response.ok) {
        alert(data.error || "Could not delete topic!");
        return;
      }

      window.location.href = "../index.php";
    } catch (error) {
      console.error(error);
      alert("Could not delete topic!");
    }
  });
}
