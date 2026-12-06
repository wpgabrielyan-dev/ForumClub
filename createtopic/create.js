const createTopicForm = document.querySelector("#createTopicForm");

createTopicForm.addEventListener("submit", (event) => {
  const topicTitle = document.querySelector("#topicTitle");
  const topicBody = document.querySelector("#topicBody");

  if (topicTitle.value.trim() === "" || topicBody.value.trim() === "") {
    event.preventDefault();
    alert("Please fill in all fields!");
  }
});
