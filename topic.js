const menuToggle = document.querySelector("#menuToggle");
const mobileMenu = document.querySelector("#mobileMenu");
const openModal = document.querySelector("#openModal");
const closeModal = document.querySelector("#closeModal");
const createModal = document.querySelector("#createModal");
const topicCardsContainer = document.querySelector("#topicCardsContainer");
const createTopicFrame = document.querySelector("#createTopicFrame");

menuToggle.addEventListener("click", () => {
  mobileMenu.classList.toggle("hidden");
  mobileMenu.classList.toggle("flex");

  const isOpen = !mobileMenu.classList.contains("hidden");

  menuToggle.setAttribute("aria-expanded", isOpen);
});

openModal.addEventListener("click", function () {
  const isLoggedIn = openModal.dataset.loggedIn === "true";

  if (!isLoggedIn) {
    window.location.href = "./logIn/index.php";
    return;
  }

  // createTopicFrame.onload = function () {
  //   console.log("Iframe loaded successfully!");
  // };

  createModal.style.display = "flex";
  document.body.style.overflow = "hidden";

  createTopicFrame.src = "./createtopic/index.php?v=2";

  // console.log("Iframe URL:", createTopicFrame.src);
});

closeModal.addEventListener("click", function () {
  createModal.style.display = "none";
  document.body.style.overflow = "auto";
});

createModal.addEventListener("click", function (event) {
  if (event.target === createModal) {
    createModal.style.display = "none";
    document.body.style.overflow = "auto";
  }
});

topicCardsContainer.addEventListener("click", (event) => {
  const card = event.target.closest(".topic-cards");

  if (!card) return;

  const topicId = card.dataset.topicId;

  window.location.href = `./topicDetails/index.php?id=${topicId}`;
});
