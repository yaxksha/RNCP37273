export function setupEditModal() {
  const editModal = document.getElementById("editModal");
  if (!editModal) return;

  editModal.addEventListener("show.bs.modal", (event) => {
    const button = event.relatedTarget;
    const messageId = button.getAttribute("data-message-id");
    const messageContent = button.getAttribute("data-message-content");

    document.getElementById("modal-id-message").value = messageId;
    document.getElementById("modal-message-content").value = messageContent;
  });
}
